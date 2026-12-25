<?php

namespace Drupal\minhtriet\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\minhtriet\Catalog;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\minhtriet\Seo;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Các trang của cửa hàng.
 */
class ShopController extends ControllerBase {

  public function __construct(protected Catalog $catalog) {}

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static($container->get('minhtriet.catalog'));
  }

  /**
   * Khung dựng chung.
   */
  protected function page(string $name, array $data = [], array $cache = []): array {
    return [
      '#theme' => 'mt_' . $name,
      '#shop' => $this->catalog->shop(),
      '#assets' => base_path() . \Drupal::service('extension.list.theme')->getPath('minhtriet_theme') . '/img',
      '#data' => $data,
      '#cache' => $cache + ['tags' => array_merge(Catalog::TAGS, ['node_list:muc_noi_dung'])],
    ];
  }

  /**
   * Link dịch vụ in ấn: sản phẩm đầu tiên của danh mục in ấn.
   */
  protected function printing(array $products): string {
    foreach ($products as $p) {
      if ($p['cat'] === 'in-an-photocopy') {
        return $p['url'];
      }
    }
    return \Drupal\Core\Url::fromRoute('minhtriet.contact')->toString();
  }

  /**
   * Trang chủ.
   */
  public function home() {
    $all = $this->catalog->products();
    return $this->page('home', ['cats' => $this->catalog->categories(), 'hot' => array_slice(array_filter($all, fn($p) => $p['hot']), 0, 9), 'printing' => $this->printing($all), 'guides' => $this->catalog->guides(0, 0, 4)], ['tags' => array_merge(Catalog::TAGS, ['node_list:muc_noi_dung', 'node_list:bai_viet'])]);
  }

  /**
   * Sơ đồ trang cho Google, tự làm mới khi sản phẩm hoặc danh mục thay đổi.
   */
  public function sitemap(Request $request) {
    $cid = 'minhtriet:sitemap:' . $request->getSchemeAndHttpHost() . base_path();
    $xml = \Drupal::cache()->get($cid)->data ?? NULL;
    if ($xml === NULL) {
      $xml = \Drupal::service('minhtriet.seo')->sitemap();
      \Drupal::cache()->set($cid, $xml, \Drupal\Core\Cache\Cache::PERMANENT, array_merge(Catalog::TAGS, ['node_list:bai_viet']));
    }
    return new Response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8', 'X-Robots-Tag' => 'noindex']);
  }

  /**
   * Giới thiệu, khuyến mãi, chính sách.
   */
  public function about() {
    $all = $this->catalog->products();
    $sale = array_filter($all, fn($p) => $p['off']);
    usort($sale, fn($a, $b) => $b['off'] <=> $a['off']);
    return $this->page('about', [
      'sale' => array_slice($sale, 0, 8),
      'max' => $sale ? $sale[0]['off'] : 0,
      'printing' => $this->printing($all),
      'policies' => $this->catalog->sections('chinh_sach'),
      'faqs' => $this->catalog->sections('hoi_dap'),
      'intro' => $this->catalog->sections('gioi_thieu'),
    ]);
  }

  /**
   * Danh sách sản phẩm. Bộ lọc chạy bằng app.js, máy chủ dựng sẵn kết quả ban đầu.
   */
  public function list(Request $request) {
    $cat = $this->catalog->categories()[$request->query->getString('cat')] ?? NULL;
    $q = trim($request->query->getString('q'));
    $words = preg_split('/\s+/', Catalog::plain($q), -1, PREG_SPLIT_NO_EMPTY);
    $list = array_filter($this->catalog->products(), function ($p) use ($cat, $words) {
      $text = Catalog::plain(implode(' ', [$p['ma'], $p['name'], ...$p['type'], ...$p['sub'], $p['brand'], $p['catName']]));
      foreach ($words as $w) {
        if (!str_contains($text, $w)) {
          return FALSE;
        }
      }
      return !$cat || $p['cat'] === $cat['slug'];
    });
    $con = $request->query->getString('con');
    $in = $con === '' ? [] : array_filter($list, fn($p) => in_array($con, $p['sub'], TRUE));
    $type = array_filter((array) ($request->query->all()['type'] ?? []), 'is_string');
    $list = $in ?: ($type ? array_filter($list, fn($p) => array_intersect($type, $p['type'])) : $list);
    // Phân trang có link thật để Google đi tới mọi sản phẩm, app.js dựng lại khi khách lọc.
    $last = max(1, (int) ceil(count($list) / Seo::PER_PAGE));
    $page = min($last, max(1, (int) $request->query->getString('page')));
    $query = array_diff_key($request->query->all(), ['page' => 1]);
    $links = [];
    for ($i = 1; $i <= $last && $last > 1; $i++) {
      if ($i === 1 || $i === $last || abs($i - $page) <= 2) {
        $links[] = ['n' => $i, 'url' => $request->getPathInfo() . (($qs = http_build_query($query + ($i > 1 ? ['page' => $i] : []))) ? '?' . $qs : '')];
      }
    }
    $one = $con !== '' ? $con : (count($type) === 1 ? reset($type) : '');
    $plain = !array_diff(array_keys(array_filter($request->query->all())), ['cat', 'type', 'con']);
    $intro = $cat && $plain ? $this->catalog->intro($cat, $one) : [];
    return $this->page('list', ['intro' => $intro, 'title' => $this->listTitle($request), 'cat' => $cat, 'products' => $list, 'from' => ($page - 1) * Seo::PER_PAGE, 'page' => $page, 'links' => $links], ['contexts' => ['url.query_args'], 'tags' => Catalog::TAGS]);
  }

  /**
   * Tiêu đề trang danh sách.
   */
  public function listTitle(Request $request): string {
    $q = trim($request->query->getString('q'));
    $con = trim($request->query->getString('con'));
    return $q !== '' ? 'Kết quả cho “' . $q . '”' : ($con !== '' ? $con : NULL) ?? ($this->catalog->categories()[$request->query->getString('cat')]['name'] ?? ($request->query->get('sale') ? 'Khuyến mãi' : 'Tất cả sản phẩm'));
  }

  /**
   * Trang Cẩm nang: danh sách bài, lọc theo chủ đề.
   */
  public function guides(Request $request) {
    $topics = $this->catalog->topics();
    $slug = $request->query->getString('chu-de');
    $topic = $topics[$slug] ?? NULL;
    $total = $topic ? $topic['n'] : count($this->catalog->guides());
    $last = max(1, (int) ceil($total / Seo::GUIDES));
    $page = min($last, max(1, (int) $request->query->getString('page')));
    $url = fn($i) => $request->getPathInfo() . (($q = http_build_query(array_filter(['chu-de' => $topic ? $slug : '', 'page' => $i > 1 ? $i : '']))) ? '?' . $q : '');
    return $this->page('guides', [
      'topics' => $topics,
      'topic' => $topic ? $slug : '',
      'title' => $topic ? $topic['name'] : '',
      'guides' => $this->catalog->guides($topic['tid'] ?? 0, ($page - 1) * Seo::GUIDES, Seo::GUIDES),
      'page' => $page,
      'links' => $last > 1 ? array_map(fn($i) => ['n' => $i, 'url' => $url($i)], range(1, $last)) : [],
    ], ['contexts' => ['url.query_args'], 'tags' => ['node_list:bai_viet', 'taxonomy_term_list', 'config:minhtriet.settings']]);
  }

  /**
   * Đặt hàng.
   */
  public function checkout() {
    $user = $this->currentUser();
    return $this->page('checkout', ['email' => $user->isAuthenticated() ? $user->getEmail() : ''], ['contexts' => ['user'], 'tags' => Catalog::TAGS]);
  }

  /**
   * Đơn hàng: tài khoản đăng nhập xem đơn trên máy chủ, khách xem đơn lưu ở trình duyệt.
   */
  public function orders() {
    $rows = [];
    if ($this->currentUser()->isAuthenticated()) {
      $res = \Drupal::database()->select('minhtriet_order', 'o')->fields('o')->condition('uid', $this->currentUser()->id())->orderBy('oid', 'DESC')->range(0, 100)->execute();
      foreach ($res as $o) {
        $rows[] = ['items' => json_decode($o->items, TRUE), 'status' => Catalog::STATUS[$o->status] ?? $o->status, 'date' => Catalog::date((int) $o->created)] + (array) $o;
      }
    }
    return $this->page('orders', ['user' => $this->currentUser()->isAuthenticated(), 'rows' => $rows], ['max-age' => 0]);
  }

  /**
   * Liên hệ.
   */
  public function contact() {
    return $this->page('contact');
  }

  /**
   * Nhận báo giá sỉ.
   */
  public function wholesale() {
    return $this->page('wholesale');
  }

  /**
   * Yêu thích.
   */
  public function wishlist() {
    return $this->page('wishlist');
  }

}
