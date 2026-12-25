<?php

namespace Drupal\minhtriet\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Database\IntegrityConstraintViolationException;
use Drupal\minhtriet\Catalog;
use Drupal\node\NodeInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Dữ liệu cho app.js và nơi nhận đơn hàng, lời nhắn.
 */
class ApiController extends ControllerBase {

  /**
   * Sản phẩm dạng JSON.
   */
  public function catalog(Request $request) {
    $feed = \Drupal::service('minhtriet.catalog')->feed();
    $gzip = str_contains((string) $request->headers->get('Accept-Encoding'), 'gzip');
    if ($gzip) {
      ini_set('zlib.output_compression', '0');
    }
    $response = new Response($gzip ? $feed['gz'] : gzdecode($feed['gz']), 200, ['Content-Type' => 'application/json', 'Vary' => 'Accept-Encoding', 'X-Robots-Tag' => 'noindex']);
    if ($gzip) {
      $response->headers->set('Content-Encoding', 'gzip');
    }
    // Đường dẫn có mã phiên bản nên trình duyệt được giữ lâu, sửa sản phẩm là mã đổi.
    $response->headers->set('Cache-Control', $request->query->getString('v') === $feed['v'] ? 'public, max-age=31536000, immutable' : 'private, no-cache');
    return $response;
  }

  /**
   * Nhận đơn hàng. Giá luôn tính lại từ cơ sở dữ liệu.
   */
  public function order(Request $request) {
    $d = $this->read($request, 'minhtriet.order', 10);
    if ($d instanceof JsonResponse) {
      return $d;
    }
    $catalog = \Drupal::service('minhtriet.catalog');
    $get = $this->reader($d);
    $errors = $this->person($get);
    $ship = $get('nhan', 10) !== 'store';
    if ($ship && ($get('diachi', 250) === '' || $get('xa', 100) === '' || $get('tinh', 60) === '')) {
      $errors[] = 'Vui lòng nhập đủ địa chỉ giao hàng.';
    }
    $items = [];
    $total = 0;
    foreach (array_slice(is_array($d['items'] ?? NULL) ? $d['items'] : [], 0, 100) as $row) {
      $id = is_array($row) && is_scalar($row['id'] ?? NULL) ? (int) $row['id'] : 0;
      $node = $id ? $this->entityTypeManager()->getStorage('node')->load($id) : NULL;
      if (!$node instanceof NodeInterface || $node->bundle() !== 'san_pham' || !$node->isPublished()) {
        $errors[] = 'Có sản phẩm không còn bán. Vui lòng xoá khỏi giỏ và thử lại.';
        break;
      }
      $p = $catalog->product($node);
      $size = is_scalar($row['size'] ?? NULL) ? (string) $row['size'] : '';
      $v = ['name' => '', 'price' => $p['price'], 'tiers' => $p['tiers']];
      if ($p['sizes']) {
        $found = array_values(array_filter($p['sizes'], fn($z) => $z['name'] === $size));
        if (!$found) {
          $errors[] = 'Size của "' . $p['name'] . '" không còn. Vui lòng chọn lại.';
          break;
        }
        $v = $found[0];
      }
      if ($v['price'] === NULL) {
        $errors[] = '"' . $p['name'] . '" cần báo giá, vui lòng nhắn Zalo.';
        break;
      }
      $q = max(1, min(Catalog::MAX_QTY, is_scalar($row['q'] ?? NULL) ? (int) $row['q'] : 1));
      $unit = Catalog::unitPrice($v['price'], $v['tiers'], $q);
      $items[] = ['nid' => $id, 'ma' => $p['ma'], 'name' => Catalog::lineName($p, $v['name']), 'q' => $q, 'unit' => $unit, 'sum' => $unit * $q] + ($unit < $v['price'] ? ['retail' => $v['price']] : []);
      $total += $unit * $q;
    }
    if (!$items && !$errors) {
      $errors[] = 'Giỏ hàng đang trống.';
    }
    $vat = '';
    if (!empty($d['vat'])) {
      if ($get('donvi', 200) === '' || $get('mst', 30) === '') {
        $errors[] = 'Vui lòng nhập tên đơn vị và mã số thuế để xuất hóa đơn.';
      }
      $vat = implode(', ', array_filter([$get('donvi', 200), 'MST ' . $get('mst', 30), $get('dchd', 250), $get('emailhd', 190)]));
    }
    if ($errors) {
      return new JsonResponse(['ok' => FALSE, 'errors' => array_values(array_unique($errors))], 422);
    }
    \Drupal::flood()->register('minhtriet.order', 3600);
    $row = [
      'uid' => (int) $this->currentUser()->id(),
      'created' => \Drupal::time()->getRequestTime(),
      'status' => 'moi',
      'name' => $get('ten', 120),
      'phone' => $this->phone($get('sdt', 30)),
      'email' => $get('email', 190),
      'receive' => $ship ? 'ship' : 'store',
      'address' => $ship ? implode(', ', [$get('diachi', 250), $get('xa', 100), $get('tinh', 60)]) : 'Nhận tại cửa hàng',
      'payment' => $get('tt', 60) === 'Chuyển khoản ngân hàng' ? 'Chuyển khoản ngân hàng' : 'Khi nhận hàng',
      'invoice' => $vat,
      'note' => $get('ghichu', 2000),
      'items' => json_encode($items, JSON_UNESCAPED_UNICODE),
      'total' => $total,
    ];
    $abc = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
    for ($try = 0; $try < 5; $try++) {
      $row['code'] = 'MT' . (new \DateTime('now', new \DateTimeZone('Asia/Ho_Chi_Minh')))->format('ymd') . '-';
      for ($i = 0; $i < 4; $i++) {
        $row['code'] .= $abc[random_int(0, strlen($abc) - 1)];
      }
      try {
        $oid = \Drupal::database()->insert('minhtriet_order')->fields($row)->execute();
        break;
      }
      catch (IntegrityConstraintViolationException $e) {
        if ($try === 4) {
          throw $e;
        }
      }
    }
    $lines = implode("\n", array_map(fn($i) => "- {$i['ma']} {$i['name']} x {$i['q']}: " . Catalog::vnd($i['sum']) . (isset($i['retail']) ? ' (giá sỉ ' . Catalog::vnd($i['unit']) . ')' : ''), $items));
    $this->notify("Đơn hàng mới {$row['code']}", "{$row['name']} - {$row['phone']}\n{$row['address']}\n$lines\nTổng tiền hàng: " . Catalog::vnd($total) . "\n" . \Drupal\Core\Url::fromRoute('minhtriet.admin_order', ['oid' => $oid], ['absolute' => TRUE])->toString(TRUE)->getGeneratedUrl());
    return new JsonResponse(['ok' => TRUE, 'order' => ['code' => $row['code'], 'items' => $items, 'total' => $total, 'diachi' => $row['address']]]);
  }

  /**
   * Nhận lời nhắn.
   */
  public function message(Request $request) {
    $d = $this->read($request, 'minhtriet.message', 8);
    if ($d instanceof JsonResponse) {
      return $d;
    }
    $get = $this->reader($d);
    $errors = $this->person($get);
    $quote = $get('loai', 20) === 'gia-si';
    $topic = $quote ? 'Nhận báo giá sỉ' : $get('can', 120);
    $text = $get('nd', 4000);
    if ($quote) {
      if ($get('sp', 2000) === '') {
        $errors[] = 'Vui lòng nhập sản phẩm cần báo giá.';
      }
      $lines = ['Sản phẩm' => $get('sp', 2000), 'Số lượng dự kiến' => $get('sl', 120), 'Đơn vị' => $get('dv', 190), 'Ghi chú' => $get('nd', 1500)];
      $lines = array_filter($lines, fn($v) => $v !== '');
      $text = implode("\n", array_map(fn($k, $v) => "$k: $v", array_keys($lines), $lines));
    }
    elseif ($text === '') {
      $errors[] = 'Vui lòng nhập nội dung.';
    }
    if ($errors) {
      return new JsonResponse(['ok' => FALSE, 'errors' => $errors], 422);
    }
    \Drupal::flood()->register('minhtriet.message', 3600);
    $row = ['created' => \Drupal::time()->getRequestTime(), 'handled' => 0, 'name' => $get('ten', 120), 'phone' => $this->phone($get('sdt', 30)), 'email' => $get('email', 190), 'topic' => $topic, 'body' => $text];
    \Drupal::database()->insert('minhtriet_message')->fields($row)->execute();
    $this->notify('Lời nhắn mới: ' . $row['topic'], "{$row['name']} - {$row['phone']} {$row['email']}\n\n{$row['body']}");
    return new JsonResponse(['ok' => TRUE]);
  }

  /**
   * Đọc JSON, chặn gửi dồn dập và robot.
   */
  protected function read(Request $request, string $event, int $limit) {
    $fail = fn($m, $c) => new JsonResponse(['ok' => FALSE, 'errors' => [$m]], $c);
    if (strlen($request->getContent()) > 60000) {
      return $fail('Nội dung quá dài.', 413);
    }
    if (!\Drupal::flood()->isAllowed($event, $limit, 3600)) {
      return $fail('Bạn đã gửi nhiều lần trong một giờ. Vui lòng gọi hoặc nhắn Zalo cho cửa hàng.', 429);
    }
    $d = json_decode($request->getContent(), TRUE);
    if (!is_array($d) || !empty($d['website'])) {
      return $fail('Dữ liệu không hợp lệ.', 400);
    }
    return $d;
  }

  /**
   * Hàm lấy chữ đã cắt gọn.
   */
  protected function reader(array $d): \Closure {
    return fn(string $k, int $max) => is_scalar($d[$k] ?? NULL) ? mb_substr(trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $d[$k])), 0, $max) : '';
  }

  /**
   * Kiểm tra họ tên, điện thoại, email.
   */
  protected function person(\Closure $get): array {
    $errors = [];
    if ($get('ten', 120) === '') {
      $errors[] = 'Vui lòng nhập họ và tên.';
    }
    if (!preg_match('/^0\d{9}$/', $this->phone($get('sdt', 30)))) {
      $errors[] = 'Số điện thoại gồm 10 chữ số, bắt đầu bằng 0.';
    }
    if ($get('email', 190) !== '' && !\Drupal::service('email.validator')->isValid($get('email', 190))) {
      $errors[] = 'Email chưa đúng.';
    }
    return $errors;
  }

  /**
   * Chuẩn hoá số điện thoại.
   */
  protected function phone(string $s): string {
    return preg_replace(['/[\s.\-]/', '/^\+84/'], ['', '0'], $s);
  }

  /**
   * Gửi email báo cho cửa hàng nếu đã điền email nhận.
   */
  protected function notify(string $subject, string $body): void {
    if ($to = $this->config('minhtriet.settings')->get('notify_email')) {
      \Drupal::service('plugin.manager.mail')->mail('minhtriet', 'notice', $to, 'vi', ['subject' => $subject, 'body' => $body]);
      // Lỗi gửi mail nằm trong nhật ký, không hiện cho khách.
      $this->messenger()->deleteByType('error');
    }
  }

}
