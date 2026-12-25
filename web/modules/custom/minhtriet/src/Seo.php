<?php

namespace Drupal\minhtriet;

use Drupal\Core\Render\Markup;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Url;
use Drupal\node\NodeInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Tiêu đề, mô tả, dữ liệu có cấu trúc và sơ đồ trang cho công cụ tìm kiếm.
 */
class Seo {

  const PLACE = 'An Ninh, Tây Ninh';
  const PER_PAGE = 12;
  const GUIDES = 9;

  public function __construct(
    protected Catalog $catalog,
    protected RouteMatchInterface $match,
    protected RequestStack $requests,
  ) {}

  /**
   * Thông tin SEO của trang đang xem, NULL nếu không phải trang cửa hàng.
   */
  public function current(): ?array {
    $route = (string) $this->match->getRouteName();
    $node = $this->match->getParameter('node');
    if ($route === 'entity.node.canonical' && $node instanceof NodeInterface) {
      return match ($node->bundle()) {
        'san_pham' => $this->product($node),
        'bai_viet' => $this->article($node),
        default => ['index' => FALSE],
      };
    }
    $shop = $this->catalog->shop();
    $call = ' Gọi hoặc nhắn Zalo ' . $shop['phone_show'] . '.';
    switch ($route) {
      case 'minhtriet.home':
        $names = implode(', ', array_map(fn($c) => mb_strtolower(mb_substr($c['name'], 0, 1)) . mb_substr($c['name'], 1), array_slice(array_values($this->catalog->categories()), 0, 4)));
        return [
          'title' => 'Văn phòng phẩm, sách, in ấn tại ' . self::PLACE,
          'desc' => 'Nhà Sách Minh Triết tại ' . self::PLACE . ': ' . $names . ', nhận in ấn, photocopy. Giao hàng toàn quốc, có giá sỉ.' . $call,
          'url' => $this->abs(Url::fromRoute('<front>')->toString(TRUE)->getGeneratedUrl()),
          'ld' => [$this->store(), ['@type' => 'WebSite', 'name' => $shop['name'], 'url' => $this->abs(Url::fromRoute('<front>')->toString(TRUE)->getGeneratedUrl()), 'inLanguage' => 'vi']],
        ];

      case 'minhtriet.list':
        return $this->listing();

      case 'minhtriet.guides':
        $q = $this->requests->getCurrentRequest()->query;
        $slug = $q->getString('chu-de');
        $topic = $this->catalog->topics()[$slug] ?? NULL;
        $page = max(1, (int) $q->getString('page'));
        $n = $topic ? $topic['n'] : count($this->catalog->guides());
        if (($slug !== '' && !$topic) || ($page - 1) * self::GUIDES >= $n || array_diff(array_keys($q->all()), ['chu-de', 'page'])) {
          return ['index' => FALSE];
        }
        $paged = $page > 1 ? ' - Trang ' . $page : '';
        $base = $this->route('guides');
        $path = $base . (($s = http_build_query(array_filter(['chu-de' => $slug, 'page' => $page > 1 ? $page : '']))) ? '?' . $s : '');
        return [
          'title' => ($topic ? 'Cẩm nang: ' . $topic['name'] : 'Cẩm nang văn phòng phẩm, đồ dùng học tập') . $paged,
          'desc' => ($topic ? $topic['name'] . ': ' : '') . 'Kinh nghiệm chọn bút, giấy, bìa hồ sơ, con dấu, dụng cụ học tập và chuẩn bị file in từ Nhà Sách Minh Triết.' . ($page > 1 ? ' Trang ' . $page . '.' : ''),
          'url' => $this->abs($path),
          'ld' => [$this->crumbs(array_merge([['Cẩm nang', $base]], $topic ? [[$topic['name'], $base . '?chu-de=' . $slug]] : []))],
        ];

      case 'minhtriet.about':
        $faq = [];
        foreach ($this->catalog->sections('hoi_dap') as $s) {
          $text = self::text((string) ($s['body']['#items']?->value ?? ''));
          // Bỏ qua mục còn chữ mẫu trong ngoặc vuông.
          if ($text !== '' && !str_contains($text, '[')) {
            $faq[] = ['@type' => 'Question', 'name' => $s['title'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $text]];
          }
        }
        return [
          'title' => 'Giới thiệu, khuyến mãi và chính sách mua hàng',
          'desc' => 'Giới thiệu Nhà Sách Minh Triết tại ' . self::PLACE . ', sản phẩm đang khuyến mãi, chính sách giao hàng, đổi trả 7 ngày, thanh toán và hỏi đáp.',
          'url' => $this->abs($this->route('about')),
          'ld' => [$this->crumbs([['Giới thiệu', $this->route('about')]]), $faq ? ['@type' => 'FAQPage', 'mainEntity' => $faq] : NULL],
        ];

      case 'minhtriet.contact':
        return [
          'title' => 'Liên hệ Nhà Sách Minh Triết tại ' . self::PLACE,
          'desc' => 'Địa chỉ: ' . $shop['address'] . '. Hỏi hàng, xin báo giá, gửi file in.' . $call,
          'url' => $this->abs($this->route('contact')),
          'ld' => [$this->store(), $this->crumbs([['Liên hệ', $this->route('contact')]])],
        ];

      case 'minhtriet.wholesale':
        return [
          'title' => 'Báo giá sỉ văn phòng phẩm tại ' . self::PLACE,
          'desc' => 'Nhận báo giá sỉ văn phòng phẩm cho công ty, trường học, cửa hàng. Gửi tên sản phẩm và số lượng, Nhà Sách Minh Triết báo giá lại.' . $call,
          'url' => $this->abs($this->route('wholesale')),
          'ld' => [$this->crumbs([['Giá sỉ', $this->route('wholesale')]])],
        ];

      case 'minhtriet.checkout':
      case 'minhtriet.orders':
      case 'minhtriet.wishlist':
      case 'user.login':
      case 'user.register':
      case 'user.pass':
        return ['index' => FALSE];

      case 'system.404':
        return ['title' => 'Không tìm thấy trang', 'index' => FALSE];

      case 'system.403':
        return ['title' => 'Bạn không có quyền xem trang này', 'index' => FALSE];
    }
    return NULL;
  }

  /**
   * Trang danh sách và danh mục.
   */
  protected function listing(): array {
    $q = $this->requests->getCurrentRequest()->query;
    $all = $q->all();
    $str = fn($k) => is_string($all[$k] ?? NULL) ? trim($all[$k]) : '';
    $cat = $this->catalog->categories()[$str('cat')] ?? NULL;
    $con = $str('con');
    $type = $str('type');
    $page = max(1, (int) $str('page'));
    // Trang tìm kiếm và trang đã lọc không cần lên Google, link trong trang vẫn được đọc.
    $filtered = (bool) array_diff(array_keys(array_filter($all)), ['cat', 'con', 'type', 'page']) || (!$cat && ($con !== '' || $type !== '' || $str('cat') !== '')) || is_array($all['type'] ?? NULL);
    // Chỉ công nhận loại có thật trong danh mục.
    $items = $cat ? array_filter($this->catalog->products(), fn($p) => $p['cat'] === $cat['slug']) : $this->catalog->products();
    if ($con !== '') {
      $items = array_filter($items, fn($p) => in_array($con, $p['sub'], TRUE));
      $type = '';
    }
    elseif ($type !== '') {
      $items = array_filter($items, fn($p) => in_array($type, $p['type'], TRUE));
    }
    $n = count($items);
    if ($filtered || !$n || ($page - 1) * self::PER_PAGE >= $n) {
      return ['index' => FALSE];
    }
    $sub = $con ?: $type;
    $name = $sub ?: ($cat['name'] ?? '');
    $paged = $page > 1 ? ' - Trang ' . $page : '';
    $path = self::listPath($this->route('list'), $cat['slug'] ?? '', $type, $con, $page);
    $trail = [['Sản phẩm', $this->route('list')]];
    if ($cat) {
      $trail[] = [$cat['name'], self::listPath($this->route('list'), $cat['slug'])];
    }
    if ($sub) {
      $trail[] = [$sub, self::listPath($this->route('list'), $cat['slug'], $type, $con)];
    }
    $brands = array_count_values(array_filter(array_column($items, 'brand'), fn($b) => $b !== 'Khác'));
    arsort($brands);
    $brands = implode(', ', array_slice(array_keys($brands), 0, 4));
    $items = array_slice(array_values($items), ($page - 1) * self::PER_PAGE, self::PER_PAGE);
    return [
      'title' => $name === '' ? 'Tất cả văn phòng phẩm' . $paged : $name . ($sub && mb_strtolower($sub) !== mb_strtolower($cat['name']) ? ' | ' . $cat['name'] : ' giá lẻ, giá sỉ') . $paged,
      'desc' => ($page === 1 && ($line = $this->line($cat, $sub)) !== '' ? $line . ' ' : '') . ($name === '' ? 'Văn phòng phẩm' : $name) . ' tại Nhà Sách Minh Triết: ' . number_format($n, 0, ',', '.') . ' sản phẩm' . ($brands ? ' của ' . $brands : '') . '. Giao hàng toàn quốc, có giá sỉ.' . ($page > 1 ? ' Trang ' . $page . '.' : ''),
      'url' => $this->abs($path),
      'ld' => [
        $this->crumbs($trail),
        ['@type' => 'ItemList', 'itemListElement' => array_map(fn($p, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'url' => $this->abs($p['url'])], $items, array_keys($items))],
      ],
    ];
  }

  /**
   * Câu giới thiệu đầu tiên của danh mục hoặc loại.
   */
  protected function line(?array $cat, string $sub): string {
    if (!$cat) {
      return '';
    }
    $text = $sub === '' ? $cat['desc'] : self::text(preg_split('/<\/p>/i', (string) ($this->catalog->intro($cat, $sub)['body']['#text'] ?? ''), 2)[0]);
    return $text === '' ? '' : rtrim($text, '. ') . '.';
  }

  /**
   * Trang chi tiết sản phẩm.
   */
  protected function product(NodeInterface $node): array {
    $p = $this->catalog->product($node);
    $brand = $p['brand'] === 'Khác' ? '' : $p['brand'];
    $origin = $p['origin'] === 'Đang cập nhật' ? '' : $p['origin'];
    $price = $p['price'] ? 'Giá ' . number_format($p['price'], 0, ',', '.') . 'đ' : 'Liên hệ nhận giá';
    $text = self::text((string) $node->get('field_sp_mo_ta')->value);
    // Mô tả thường mở đầu bằng tên sản phẩm, bỏ đi cho khỏi lặp với tiêu đề.
    $body = trim(str_starts_with($text, $p['name']) ? mb_substr($text, mb_strlen($p['name'])) : $text, " .:-–,\u{00a0}");
    $fact = $price . ($brand ? ', hiệu ' . $brand : '') . ($origin ? ', xuất xứ ' . $origin : '') . '. ';
    $images = array_values(array_filter($this->catalog->images($node->get('field_sp_anh'), 'mt_large'), fn($i) => !str_contains($i, 'chua-co-anh')));
    $url = $this->abs($p['url']);
    $ld = NULL;
    // Google chỉ nhận sản phẩm có giá.
    if ($p['price']) {
      $prices = array_filter(array_column($p['sizes'], 'price')) ?: [$p['price']];
      $offer = count(array_unique($prices)) > 1
        ? ['@type' => 'AggregateOffer', 'lowPrice' => min($prices), 'highPrice' => max($prices), 'offerCount' => count($prices)]
        : ['@type' => 'Offer', 'price' => $p['price']];
      $ld = array_filter([
        '@type' => 'Product',
        'name' => $p['name'],
        'sku' => $p['ma'],
        'image' => array_map([$this, 'abs'], $images),
        'description' => self::cut($text ?: $p['name'], 1000),
        'brand' => $brand ? ['@type' => 'Brand', 'name' => $brand] : NULL,
        'category' => $p['catName'],
        'offers' => $offer + ['priceCurrency' => 'VND', 'url' => $url, 'seller' => ['@type' => 'Organization', 'name' => $this->catalog->shop()['name']]],
      ]);
    }
    $trail = [['Sản phẩm', $this->route('list')]];
    if ($p['cat']) {
      $trail[] = [$p['catName'], self::listPath($this->route('list'), $p['cat'])];
    }
    return [
      'title' => self::cut($p['name'], 90),
      'desc' => self::cut($fact . ($body ?: 'Mua tại Nhà Sách Minh Triết, giao hàng toàn quốc, có giá sỉ.'), 160),
      'url' => $url,
      'type' => 'product',
      'image' => $images ? $this->abs($images[0]) : NULL,
      'ld' => [$ld, $this->crumbs([...$trail, [$p['name'], $p['url']]])],
    ];
  }

  /**
   * Trang đọc bài cẩm nang.
   */
  protected function article(NodeInterface $node): array {
    $g = $this->catalog->guide($node);
    $url = $this->abs($g['url']);
    $home = $this->abs(Url::fromRoute('<front>')->toString(TRUE)->getGeneratedUrl());
    $org = ['@type' => 'Organization', 'name' => $this->catalog->shop()['name'], 'url' => $home];
    $trail = [['Cẩm nang', $this->route('guides')]];
    if ($g['topic']) {
      $trail[] = [$g['topic'], $this->route('guides') . '?chu-de=' . $g['topic_slug']];
    }
    return [
      'title' => self::cut($g['title'], 90),
      'desc' => self::cut($g['summary'] ?: self::text((string) $node->get('field_bv_noi_dung')->value), 160),
      'url' => $url,
      'type' => 'article',
      'image' => $g['image'] ? $this->abs($g['image']) : NULL,
      'ld' => [
        array_filter([
          '@type' => 'Article',
          'headline' => self::cut($g['title'], 110),
          'description' => $g['summary'],
          'image' => $g['image'] ? [$this->abs($g['image'])] : NULL,
          'datePublished' => date('c', $g['created']),
          'dateModified' => date('c', max($g['created'], $g['changed'])),
          'author' => $org,
          'publisher' => $org,
          'mainEntityOfPage' => $url,
          'inLanguage' => 'vi',
        ]),
        $this->crumbs([...$trail, [$g['title'], $g['url']]]),
      ],
    ];
  }

  /**
   * Gắn thẻ vào phần đầu trang.
   */
  public function attach(array &$page): void {
    $page['#cache']['contexts'] = array_merge($page['#cache']['contexts'] ?? [], ['route', 'url.query_args', 'url.site']);
    $page['#cache']['tags'] = array_merge($page['#cache']['tags'] ?? [], Catalog::TAGS, ['node_list:muc_noi_dung', 'node_list:bai_viet']);
    $head = &$page['#attached']['html_head'];
    $meta = function (string $key, string $name, ?string $value, string $attr = 'name') use (&$head) {
      if ((string) $value !== '') {
        $head[] = [['#tag' => 'meta', '#attributes' => [$attr => $name, 'content' => $value]], 'mt_' . $key];
      }
    };
    $verify = (string) \Drupal::config('minhtriet.settings')->get('google_verify');
    if (\Drupal::service('path.matcher')->isFrontPage()) {
      $meta('google', 'google-site-verification', $verify);
    }
    $s = $this->current();
    if (!$s) {
      return;
    }
    if (($s['index'] ?? TRUE) === FALSE) {
      $meta('robots', 'robots', 'noindex, follow');
      return;
    }
    $meta('robots', 'robots', 'index, follow, max-image-preview:large');
    $meta('description', 'description', $s['desc']);
    if (!empty($s['url']) && !in_array($s['type'] ?? '', ['product', 'article'], TRUE)) {
      $page['#attached']['html_head_link'][] = [['rel' => 'canonical', 'href' => $s['url']]];
    }
    $image = $s['image'] ?? $this->abs(base_path() . \Drupal::service('extension.list.module')->getPath('minhtriet') . '/images/chia-se.jpg');
    foreach (['type' => $s['type'] ?? 'website', 'site_name' => $this->catalog->shop()['name'], 'locale' => 'vi_VN', 'title' => $s['title'], 'description' => $s['desc'], 'url' => $s['url'], 'image' => $image] as $k => $v) {
      $meta('og_' . $k, 'og:' . $k, $v, 'property');
    }
    $meta('twitter', 'twitter:card', 'summary_large_image');
    if ($ld = array_values(array_filter($s['ld'] ?? []))) {
      $json = json_encode(['@context' => 'https://schema.org', '@graph' => $ld], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
      $head[] = [['#tag' => 'script', '#attributes' => ['type' => 'application/ld+json'], '#value' => Markup::create($json)], 'mt_ld'];
    }
  }

  /**
   * Mã đo lường đang bật cho người đang xem. Người quản trị và nhân viên không bị đếm.
   */
  protected function trackingId(string $key, string $pattern): string {
    $user = \Drupal::currentUser();
    foreach (['administer minhtriet', 'manage minhtriet orders', 'manage minhtriet products', 'access administration pages'] as $p) {
      if ($user->hasPermission($p)) {
        return '';
      }
    }
    $id = (string) \Drupal::config('minhtriet.settings')->get($key);
    return preg_match($pattern, $id) ? $id : '';
  }

  /**
   * Google Tag Manager và Google Analytics 4 trong phần đầu trang.
   */
  public function analytics(array &$page): void {
    $page['#cache']['contexts'][] = 'user.permissions';
    $page['#cache']['tags'][] = 'config:minhtriet.settings';
    $gtm = $this->trackingId('google_tag_manager', '/^GTM-[A-Z0-9]+$/');
    $ga = $this->trackingId('google_analytics', '/^G-[A-Z0-9]+$/');
    $head = &$page['#attached']['html_head'];
    if ($gtm || $ga) {
      $head[] = [['#tag' => 'script', '#value' => Markup::create('window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}' . ($gtm ? 'window.mtGtm=1;' : '') . ($ga ? 'window.mtGa=1;' : '') . "gtag('js',new Date());")], 'mt_layer'];
    }
    if ($gtm) {
      $head[] = [['#tag' => 'script', '#value' => Markup::create("dataLayer.push({'gtm.start':new Date().getTime(),event:'gtm.js'});")], 'mt_gtm'];
      $head[] = [['#tag' => 'script', '#attributes' => ['async' => TRUE, 'src' => 'https://www.googletagmanager.com/gtm.js?id=' . $gtm]], 'mt_gtm_src'];
    }
    if ($ga) {
      $head[] = [['#tag' => 'script', '#attributes' => ['async' => TRUE, 'src' => 'https://www.googletagmanager.com/gtag/js?id=' . $ga]], 'mt_ga_src'];
      $head[] = [['#tag' => 'script', '#value' => Markup::create("gtag('config','$ga',{currency:'VND'});")], 'mt_ga'];
    }
  }

  /**
   * Phần Tag Manager cho trình duyệt tắt JavaScript, đặt ngay sau thẻ body.
   */
  public function noscript(): array {
    $gtm = $this->trackingId('google_tag_manager', '/^GTM-[A-Z0-9]+$/');
    return [
      '#cache' => ['contexts' => ['user.permissions'], 'tags' => ['config:minhtriet.settings']],
      '#markup' => $gtm ? Markup::create('<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . $gtm . '" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>') : '',
    ];
  }

  /**
   * Sơ đồ trang: trang chính, danh mục, loại sản phẩm và mọi sản phẩm.
   */
  public function sitemap(): string {
    $x = fn($s) => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $row = function (string $path, int $time = 0, array $images = []) use ($x) {
      $out = '<url><loc>' . $x($this->abs($path)) . '</loc>' . ($time ? '<lastmod>' . gmdate('Y-m-d\TH:i:s\Z', $time) . '</lastmod>' : '');
      foreach ($images as $i) {
        $out .= '<image:image><image:loc>' . $x($this->abs($i)) . '</image:loc></image:image>';
      }
      return $out . "</url>\n";
    };
    $changed = \Drupal::database()->select('node_field_data', 'n')->fields('n', ['nid', 'changed'])->condition('type', 'san_pham')->condition('status', 1)->execute()->fetchAllKeyed();
    $products = $this->catalog->products();
    $list = $this->route('list');
    $out = $row(Url::fromRoute('<front>')->toString(TRUE)->getGeneratedUrl());
    foreach (['list', 'about', 'contact', 'wholesale'] as $r) {
      $out .= $row($this->route($r));
    }
    if ($guides = $this->catalog->guides()) {
      $out .= $row($this->route('guides'), max(array_column($guides, 'changed')));
      foreach ($guides as $g) {
        $out .= $row($g['url'], $g['changed'], array_filter([$g['image']]));
      }
    }
    $groups = [];
    foreach ($products as $p) {
      if ($p['cat'] !== '') {
        $groups[$p['cat']] ??= [];
        foreach ($p['type'] as $t) {
          $groups[$p['cat']]['type'][$t] = TRUE;
        }
        foreach ($p['sub'] as $t) {
          $groups[$p['cat']]['con'][$t] = TRUE;
        }
      }
    }
    foreach ($groups as $cat => $g) {
      $out .= $row(self::listPath($list, $cat));
      foreach (array_keys($g['type'] ?? []) as $t) {
        $out .= $row(self::listPath($list, $cat, (string) $t));
      }
      foreach (array_keys($g['con'] ?? []) as $t) {
        $out .= $row(self::listPath($list, $cat, '', (string) $t));
      }
    }
    foreach ($products as $p) {
      $out .= $row($p['url'], (int) ($changed[$p['id']] ?? 0), array_filter($p['images'], fn($i) => !str_contains($i, 'chua-co-anh')));
    }
    return '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n" . $out . '</urlset>';
  }

  /**
   * Đường dẫn chuẩn của trang danh sách.
   */
  public static function listPath(string $base, string $cat = '', string $type = '', string $con = '', int $page = 1): string {
    $q = array_filter(['cat' => $cat, 'type' => $type, 'con' => $con, 'page' => $page > 1 ? $page : ''], fn($v) => $v !== '');
    return $base . ($q ? '?' . http_build_query($q) : '');
  }

  /**
   * Thông tin cửa hàng cho Google.
   */
  protected function store(): array {
    $s = $this->catalog->shop();
    $theme = base_path() . \Drupal::service('extension.list.theme')->getPath('minhtriet_theme');
    return array_filter([
      '@type' => 'Store',
      'name' => $s['name'],
      'legalName' => 'Công ty TNHH Giáo dục và Văn phòng phẩm Minh Triết',
      'url' => $this->abs(Url::fromRoute('<front>')->toString(TRUE)->getGeneratedUrl()),
      'logo' => $this->abs($theme . '/img/logo.png'),
      'image' => $this->abs(base_path() . \Drupal::service('extension.list.module')->getPath('minhtriet') . '/images/chia-se.jpg'),
      'telephone' => '+84' . ltrim($s['phone'], '0'),
      'email' => $s['email'],
      'address' => ['@type' => 'PostalAddress', 'streetAddress' => $s['address'], 'addressRegion' => 'Tây Ninh', 'addressCountry' => 'VN'],
      'sameAs' => array_values(array_filter([$s['facebook'] ?? '', $s['youtube'] ?? ''])),
    ]);
  }

  /**
   * Đường dẫn phân cấp.
   */
  protected function crumbs(array $items): array {
    array_unshift($items, ['Trang chủ', Url::fromRoute('<front>')->toString(TRUE)->getGeneratedUrl()]);
    return ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn($i, $k) => ['@type' => 'ListItem', 'position' => $k + 1, 'name' => $i[0], 'item' => $this->abs($i[1])], $items, array_keys($items))];
  }

  protected function route(string $name): string {
    return Url::fromRoute('minhtriet.' . $name)->toString(TRUE)->getGeneratedUrl();
  }

  protected function abs(string $path): string {
    return str_starts_with($path, 'http') ? $path : $this->requests->getCurrentRequest()->getSchemeAndHttpHost() . $path;
  }

  protected static function text(string $html): string {
    $plain = html_entity_decode(strip_tags(preg_replace('/<(\/p|br ?\/?|\/li|\/h\d|\/tr)>/i', ' ', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $plain));
  }

  protected static function cut(string $s, int $max): string {
    if (mb_strlen($s) <= $max) {
      return $s;
    }
    $s = mb_substr($s, 0, $max - 1);
    return rtrim(mb_substr($s, 0, mb_strrpos($s, ' ') ?: $max), ' ,.;:-') . '…';
  }

}
