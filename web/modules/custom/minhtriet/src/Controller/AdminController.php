<?php

namespace Drupal\minhtriet\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Url;
use Drupal\minhtriet\Catalog;
use Drupal\minhtriet\ProductImporter;
use Drupal\views\Views;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Bảng điều khiển và các file xuất.
 */
class AdminController extends ControllerBase {

  /**
   * Trang Minh Triet Dashboard.
   */
  public function dashboard() {
    $db = \Drupal::database();
    $user = $this->currentUser();
    $tz = new \DateTimeZone('Asia/Ho_Chi_Minh');
    $page = fn($p, $q = []) => Url::fromUserInput('/admin/minhtriet/' . $p, ['query' => $q]);
    $cards = [];
    $links = [];
    $recent = [];
    if ($user->hasPermission('manage minhtriet orders')) {
      $count = fn($c) => (int) $db->query('SELECT COUNT(*) FROM {minhtriet_order} WHERE ' . $c[0], $c[1] ?? [])->fetchField();
      $today = (new \DateTime('today', $tz))->getTimestamp();
      $month = (new \DateTime('first day of this month midnight', $tz))->getTimestamp();
      $sum = (int) $db->query("SELECT SUM(total) FROM {minhtriet_order} WHERE created >= :t AND status <> 'huy'", [':t' => $month])->fetchField();
      $cards[] = ['Đơn mới chờ xử lý', $count(["status = 'moi'"]), $page('don-hang', ['trang_thai' => 'moi'])];
      $cards[] = ['Đơn hôm nay', $count(['created >= :t', [':t' => $today]]), $page('don-hang', ['tu_ngay' => date_create('today', $tz)->format('Y-m-d')])];
      $cards[] = ['Tiền hàng tháng này, trừ đơn huỷ', Catalog::vnd($sum), $page('don-hang', ['tu_ngay' => date_create('first day of this month', $tz)->format('Y-m-d')])];
      $cards[] = ['Lời nhắn chưa trả lời', (int) $db->query('SELECT COUNT(*) FROM {minhtriet_message} WHERE handled = 0')->fetchField(), $page('loi-nhan', ['da_tra_loi' => 0])];
      $cards[] = ['Yêu cầu báo giá sỉ chưa trả lời', (int) $db->query("SELECT COUNT(*) FROM {minhtriet_message} WHERE handled = 0 AND topic = 'Nhận báo giá sỉ'")->fetchField(), $page('loi-nhan', ['da_tra_loi' => 0, 'tim' => 'báo giá sỉ'])];
      $links[] = ['Đơn hàng', 'Tìm, lọc, đổi trạng thái nhiều đơn, xuất CSV', $page('don-hang')];
      $links[] = ['Liên hệ, báo giá sỉ', 'Tin gửi từ form Liên hệ và form Nhận báo giá sỉ', $page('loi-nhan')];
      foreach ($db->select('minhtriet_order', 'o')->fields('o')->orderBy('oid', 'DESC')->range(0, 6)->execute() as $o) {
        $recent[] = [['data' => ['#type' => 'link', '#title' => $o->code, '#url' => Url::fromRoute('minhtriet.admin_order', ['oid' => $o->oid])]], Catalog::date((int) $o->created), $o->name, $o->phone, Catalog::vnd((int) $o->total), Catalog::STATUS[$o->status] ?? $o->status];
      }
    }
    if ($user->hasPermission('manage minhtriet products')) {
      $n = fn($s) => (int) $this->entityTypeManager()->getStorage('node')->getQuery()->accessCheck(FALSE)->condition('type', 'san_pham')->condition('status', $s)->count()->execute();
      $cards[] = ['Sản phẩm đang bán', $n(1), $page('san-pham', ['hien_thi' => 1])];
      $cards[] = ['Sản phẩm đang ẩn', $n(0), $page('san-pham', ['hien_thi' => 0])];
      array_unshift($links,
        ['Sản phẩm', 'Tìm theo mã, tên; lọc theo danh mục, thương hiệu, giá', $page('san-pham')],
        ['Thêm sản phẩm', 'Nhập tay từng sản phẩm', Url::fromUserInput('/node/add/san_pham', ['query' => ['destination' => Url::fromUserInput('/admin/minhtriet/san-pham')->toString()]])],
        ['Danh mục', 'Danh mục, loại sản phẩm, thương hiệu', $page('danh-muc')],
        ['Cẩm nang', 'Viết, sửa, ẩn bài hướng dẫn', $page('cam-nang')],
        ['Nhập / Xuất sản phẩm', 'Thêm và sửa hàng loạt bằng file CSV', $page('nhap-xuat')],
      );
    }
    if ($user->hasPermission('administer minhtriet')) {
      $links[] = ['Thông tin cửa hàng', 'Điện thoại, Zalo, địa chỉ, email nhận đơn', Url::fromRoute('minhtriet.settings')];
    }
    $box = fn($c, $class, $title, $body) => ['#type' => 'link', '#url' => $c[2], '#title' => ['#type' => 'inline_template', '#template' => '<span class="mt-t">{{ t }}</span><span class="mt-b">{{ b }}</span>', '#context' => ['t' => $title, 'b' => $body]], '#attributes' => ['class' => [$class]]];
    $build = ['#attached' => ['library' => ['minhtriet/admin']], '#cache' => ['max-age' => 0]];
    $build['cards'] = ['#type' => 'container', '#attributes' => ['class' => ['mt-grid']]] + array_map(fn($c) => $box($c, 'mt-card', $c[0], $c[1]), $cards);
    $build['links'] = ['#type' => 'container', '#attributes' => ['class' => ['mt-grid', 'mt-links']]] + array_map(fn($c) => $box($c, 'mt-link', $c[0], $c[1]), $links);
    if ($user->hasPermission('manage minhtriet orders')) {
      $build['recent'] = ['#type' => 'table', '#caption' => 'Đơn hàng gần đây', '#header' => ['Mã đơn', 'Thời gian', 'Khách hàng', 'Điện thoại', 'Tổng tiền', 'Trạng thái'], '#rows' => $recent, '#empty' => 'Chưa có đơn hàng.'];
    }
    return $build;
  }

  /**
   * Địa chỉ cũ của trang đơn hàng.
   */
  public function oldOrders($oid = NULL) {
    return $oid ? $this->redirect('minhtriet.admin_order', ['oid' => $oid]) : $this->redirect('view.mt_don_hang.page_1');
  }

  /**
   * Xuất sản phẩm theo đúng bộ lọc đang chọn ở trang Sản phẩm.
   */
  public function exportProducts(Request $request) {
    $ids = $this->ids('mt_san_pham', 'nid', $request);
    return $this->csv('san-pham', array_keys(ProductImporter::COLUMNS), function () use ($ids) {
      $importer = \Drupal::service('minhtriet.importer');
      $storage = $this->entityTypeManager()->getStorage('node');
      foreach (array_chunk($ids, 50) as $chunk) {
        foreach ($storage->loadMultiple($chunk) as $n) {
          yield $importer->exportRow($n);
        }
        $storage->resetCache($chunk);
      }
    });
  }

  /**
   * File mẫu: vài sản phẩm đang có, không có thì một dòng ví dụ.
   */
  public function template() {
    $storage = $this->entityTypeManager()->getStorage('node');
    $ids = $storage->getQuery()->accessCheck(TRUE)->condition('type', 'san_pham')->sort('nid')->range(0, 3)->execute();
    return $this->csv('mau-nhap-san-pham', array_keys(ProductImporter::COLUMNS), function () use ($ids, $storage) {
      foreach ($storage->loadMultiple($ids) as $n) {
        yield \Drupal::service('minhtriet.importer')->exportRow($n);
      }
      $cat = \Drupal::service('minhtriet.catalog')->categories();
      yield ['ma_san_pham' => 'VIDU-001', 'ten' => 'Sản phẩm ví dụ (xoá dòng này)', 'danh_muc' => reset($cat)['name'] ?? '', 'thuong_hieu' => 'Khác', 'xuat_xu' => 'Việt Nam', 'gia' => 10000, 'gia_si' => '10 | 9000; 50 | 8500', 'mo_ta' => 'Mô tả ngắn', 'diem_noi_bat' => 'Ý thứ nhất; Ý thứ hai', 'thong_so' => 'Quy cách | Hộp 12 cái', 'ban_chay' => 0, 'hien_thi' => 0];
    });
  }

  /**
   * Xuất đơn hàng theo bộ lọc.
   */
  public function exportOrders(Request $request) {
    $ids = $this->ids('mt_don_hang', 'oid', $request);
    $head = ['Mã đơn', 'Thời gian', 'Trạng thái', 'Khách hàng', 'Điện thoại', 'Email', 'Cách nhận', 'Địa chỉ', 'Thanh toán', 'Sản phẩm', 'Tổng tiền', 'Hóa đơn', 'Ghi chú'];
    return $this->csv('don-hang', $head, function () use ($ids) {
      foreach (array_chunk($ids, 200) as $chunk) {
        foreach (\Drupal::database()->select('minhtriet_order', 'o')->fields('o')->condition('oid', $chunk, 'IN')->orderBy('oid', 'DESC')->execute() as $o) {
          $items = implode("\n", array_map(fn($i) => trim(($i['ma'] ?? '') . ' ' . $i['name']) . ' x ' . $i['q'] . ' = ' . $i['sum'], json_decode($o->items, TRUE) ?: []));
          yield [$o->code, Catalog::date((int) $o->created), Catalog::STATUS[$o->status] ?? $o->status, $o->name, $o->phone, $o->email, $o->receive === 'ship' ? 'Giao tận nơi' : 'Nhận tại cửa hàng', $o->address, $o->payment, $items, $o->total, $o->invoice, $o->note];
        }
      }
    });
  }

  /**
   * Chạy view với bộ lọc trên đường dẫn, lấy toàn bộ mã.
   */
  protected function ids(string $view_id, string $key, Request $request): array {
    $view = Views::getView($view_id);
    if (!$view || !$view->access('page_1')) {
      throw $this->createAccess();
    }
    $view->setDisplay('page_1');
    $view->setExposedInput(array_diff_key($request->query->all(), ['page' => 1]) ?: ['xuat' => 1]);
    $view->setItemsPerPage(0);
    $view->execute();
    return array_values(array_unique(array_map(fn($r) => (int) $r->$key, $view->result)));
  }

  /**
   * Lỗi khi không có quyền hoặc view bị xoá.
   */
  protected function createAccess(): \Exception {
    return new \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException();
  }

  /**
   * Trả file CSV UTF-8 mở được bằng Excel.
   */
  protected function csv(string $name, array $head, callable $rows): StreamedResponse {
    $response = new StreamedResponse(function () use ($head, $rows) {
      $h = fopen('php://output', 'w');
      fwrite($h, "\xEF\xBB\xBF");
      fputcsv($h, $head, ',', '"', '');
      foreach ($rows() as $row) {
        $line = array_is_list($row) ? $row : array_map(fn($k) => $row[$k] ?? '', $head);
        fputcsv($h, array_map([ProductImporter::class, 'cell'], $line), ',', '"', '');
      }
      fclose($h);
    });
    $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
    $response->headers->set('Content-Disposition', 'attachment; filename="' . $name . '-' . (new \DateTime('now', new \DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d') . '.csv"');
    $response->headers->set('Cache-Control', 'private, no-store');
    return $response;
  }

}
