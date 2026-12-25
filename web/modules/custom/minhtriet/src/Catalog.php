<?php

namespace Drupal\minhtriet;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\File\FileUrlGeneratorInterface;
use Drupal\node\NodeInterface;

/**
 * Đọc sản phẩm, danh mục và thông tin cửa hàng.
 */
class Catalog {

  const TAGS = ['node_list:san_pham', 'taxonomy_term_list', 'config:minhtriet.settings'];
  const MAX_QTY = 9999;
  const STATUS = ['moi' => 'Mới', 'xac_nhan' => 'Đã xác nhận', 'dang_giao' => 'Đang giao', 'xong' => 'Hoàn tất', 'huy' => 'Đã huỷ'];

  /**
   * Danh mục đã đọc.
   */
  protected ?array $cats = NULL;

  public function __construct(
    protected EntityTypeManagerInterface $etm,
    protected FileUrlGeneratorInterface $files,
    protected ConfigFactoryInterface $config,
  ) {}

  /**
   * Thông tin cửa hàng cho giao diện.
   */
  public function shop(): array {
    $s = $this->config->get('minhtriet.settings')->getRawData();
    unset($s['_core'], $s['notify_email'], $s['google_verify'], $s['google_analytics'], $s['google_tag_manager']);
    $s['phone_show'] = preg_replace('/^(\d{4})(\d{3})(\d{3})$/', '$1 $2 $3', $s['phone']);
    $s['zalo_url'] = 'https://zalo.me/' . $s['zalo'];
    $s['name'] = 'Nhà Sách Minh Triết';
    $s['tet'] = !empty($s['tet']) && (empty($s['tet_end']) || self::today() <= $s['tet_end']);
    unset($s['tet_end']);
    return $s;
  }

  /**
   * Ngày hôm nay theo giờ Việt Nam.
   */
  public static function today(): string {
    return (new \DateTime('now', new \DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d');
  }

  /**
   * Danh mục theo thứ tự, khoá là mã trên đường dẫn.
   */
  public function categories(): array {
    if ($this->cats !== NULL) {
      return $this->cats;
    }
    $this->cats = [];
    foreach ($this->terms('danh_muc_sp') as $t) {
      $slug = $t->get('field_dm_ma')->value ?: 'dm-' . $t->id();
      $this->cats[$slug] = [
        'tid' => (int) $t->id(),
        'slug' => $slug,
        'name' => $t->label(),
        'short' => $t->get('field_dm_ten_ngan')->value ?: $t->label(),
        'desc' => self::firstLine((string) $t->getDescription()),
        'text' => (string) $t->getDescription(),
        'img' => $this->images($t->get('field_dm_anh'), 'mt_card')[0] ?? '',
        'banner' => $t->get('field_dm_anh')->isEmpty() ? '' : $this->images($t->get('field_dm_anh'), 'mt_card')[0],
        'menu' => (bool) $t->get('field_dm_menu')->value,
      ];
    }
    return $this->cats;
  }

  /**
   * Câu giới thiệu ngắn: đoạn đầu của phần mô tả.
   */
  protected static function firstLine(string $html): string {
    $first = preg_split('/<\/p>|<br ?\/?>|\R/iu', trim($html), 2)[0] ?? '';
    return trim(html_entity_decode(strip_tags($first), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
  }

  /**
   * Bài giới thiệu của danh mục hoặc loại sản phẩm, đặt dưới danh sách.
   */
  public function intro(array $cat, string $type = ''): array {
    $term = NULL;
    if ($type === '') {
      $term = $this->etm->getStorage('taxonomy_term')->load($cat['tid']);
    }
    else {
      foreach ($this->etm->getStorage('taxonomy_term')->loadByProperties(['vid' => 'loai_sp', 'name' => $type]) as $t) {
        $top = $t->get('parent')->entity ?: $t;
        if (!$term || $top->get('field_loai_dm')->target_id == $cat['tid']) {
          $term = $t;
        }
      }
    }
    $text = $term ? trim((string) $term->getDescription()) : '';
    return $text === '' ? [] : ['title' => $term->label(), 'body' => ['#type' => 'processed_text', '#text' => $text, '#format' => $term->getFormat() ?: 'basic_html']];
  }

  /**
   * Menu: danh mục kèm nhóm loại sản phẩm xổ xuống.
   */
  public function menu(): array {
    $groups = [];
    $terms = $this->terms('loai_sp');
    foreach ($terms as $t) {
      if ($t->get('parent')->target_id == 0 && ($cat = $t->get('field_loai_dm')->target_id)) {
        $groups[$cat][$t->id()] = ['name' => $t->label(), 'items' => []];
      }
    }
    foreach ($terms as $t) {
      foreach ($groups as &$g) {
        if (isset($g[$t->get('parent')->target_id])) {
          $g[$t->get('parent')->target_id]['items'][] = $t->label();
        }
      }
      unset($g);
    }
    $menu = [];
    foreach ($this->categories() as $c) {
      if (!$c['menu']) {
        continue;
      }
      // Chia nhóm vào tối đa 5 cột, cột ngắn nhận nhóm kế tiếp.
      $cols = [];
      foreach ($groups[$c['tid']] ?? [] as $g) {
        $size = fn($col) => array_sum(array_map(fn($x) => 2 + count($x['items']), $col));
        $pick = count($cols);
        foreach ($cols as $i => $col) {
          if ($size($col) + 2 + count($g['items']) <= 14) {
            $pick = $i;
            break;
          }
        }
        if ($pick > 4) {
          $sizes = array_map($size, $cols);
          $pick = array_search(min($sizes), $sizes);
        }
        $cols[$pick][] = $g;
      }
      $menu[] = $c + ['cols' => $cols];
    }
    return $menu;
  }

  /**
   * Danh sách sản phẩm cho app.js: bỏ ô trống, chỉ giữ ảnh đầu, nén sẵn.
   *
   * @return array{v: string, gz: string}
   */
  public function feed(): array {
    $cid = 'minhtriet:feed:' . base_path();
    if ($cache = \Drupal::cache()->get($cid)) {
      return $cache->data;
    }
    $rows = [];
    foreach ($this->products() as $p) {
      $p['images'] = array_slice($p['images'], 0, 1);
      unset($p['catName']);
      $rows[] = array_filter($p, fn($v, $k) => $k === 'price' || ($v !== [] && $v !== 0 && $v !== NULL && $v !== '' && $v !== FALSE), ARRAY_FILTER_USE_BOTH);
    }
    $json = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $data = ['v' => substr(hash('sha256', $json), 0, 12), 'gz' => gzencode($json, 9)];
    \Drupal::cache()->set($cid, $data, \Drupal\Core\Cache\Cache::PERMANENT, self::TAGS);
    return $data;
  }

  /**
   * Tất cả sản phẩm đang đăng, bán chạy trước.
   */
  public function products(): array {
    // Dựng một lần rồi giữ lại, tự làm mới khi sản phẩm, danh mục hoặc cài đặt thay đổi.
    $cache = \Drupal::cache()->get('minhtriet:products:' . base_path());
    if ($cache) {
      return $cache->data;
    }
    $storage = $this->etm->getStorage('node');
    $ids = $storage->getQuery()->accessCheck(TRUE)->condition('type', 'san_pham')->condition('status', 1)->sort('created', 'DESC')->execute();
    $list = [];
    foreach (array_chunk($ids, 200) as $chunk) {
      // Chỉ dựng lại sản phẩm vừa thay đổi, sản phẩm khác lấy từ bộ nhớ đệm.
      $cids = [];
      foreach ($chunk as $id) {
        $cids[$id] = 'minhtriet:sp:' . $id . ':' . base_path();
      }
      $need = $cids;
      $hits = \Drupal::cache()->getMultiple($need);
      $nodes = $need ? $storage->loadMultiple(array_keys($need)) : [];
      $fresh = [];
      foreach ($nodes as $id => $n) {
        $fresh[$cids[$id]] = ['data' => $this->product($n), 'tags' => ['node:' . $id, 'taxonomy_term_list', 'config:minhtriet.settings']];
      }
      if ($fresh) {
        \Drupal::cache()->setMultiple($fresh);
      }
      foreach ($cids as $cid) {
        if ($p = $hits[$cid]->data ?? $fresh[$cid]['data'] ?? NULL) {
          $list[] = $p;
        }
      }
      $storage->resetCache(array_keys($nodes));
    }
    usort($list, fn($a, $b) => $b['reviews'] <=> $a['reviews']);
    \Drupal::cache()->set('minhtriet:products:' . base_path(), $list, \Drupal\Core\Cache\Cache::PERMANENT, self::TAGS);
    return $list;
  }

  /**
   * Một sản phẩm dạng mảng.
   */
  public function product(NodeInterface $n): array {
    $int = fn($f) => $n->get($f)->isEmpty() ? NULL : (int) $n->get($f)->value;
    $slug = '';
    $cname = '';
    foreach ($this->categories() as $c) {
      if ($c['tid'] == $n->get('field_sp_danh_muc')->target_id) {
        [$slug, $cname] = [$c['slug'], $c['name']];
      }
    }
    $types = $sub = [];
    foreach ($n->get('field_sp_loai')->referencedEntities() as $t) {
      $p = $t->get('parent')->entity;
      $types[] = $p ? $p->label() : $t->label();
      if ($p) {
        $sub[] = $t->label();
      }
    }
    $variants = self::variants($n);
    $price = $variants[0]['price'];
    $old = $variants[0]['old'];
    $tiers = self::tiers($n, $variants);
    $sizes = [];
    if ($variants[0]['name'] !== '') {
      $sizes = array_map(fn($v) => $v + ['tiers' => $tiers[$v['name']] ?? []], $variants);
    }
    $off = $price && $old > $price ? ($int('field_sp_giam') ?: (int) round((1 - $price / $old) * 100)) : 0;
    return [
      'id' => (string) $n->id(),
      'ma' => $n->hasField('field_sp_ma') ? (string) $n->get('field_sp_ma')->value : '',
      'name' => $n->label(),
      'url' => $n->toUrl()->toString(TRUE)->getGeneratedUrl(),
      'cat' => $slug,
      'catName' => $cname,
      'type' => array_values(array_unique($types)),
      'sub' => array_values(array_unique($sub)),
      'brand' => $n->get('field_sp_thuong_hieu')->entity?->label() ?? 'Khác',
      'origin' => $n->get('field_sp_xuat_xu')->value ?: 'Đang cập nhật',
      'price' => $price,
      'old' => $old,
      'off' => $off,
      'reviews' => $int('field_sp_danh_gia') ?? 0,
      'hot' => (bool) $n->get('field_sp_ban_chay')->value,
      'images' => $this->images($n->get('field_sp_anh'), 'mt_card'),
      'sizes' => $sizes,
      'tiers' => $tiers[$variants[0]['name']] ?? [],
    ];
  }

  /**
   * Các size kèm giá lẻ. Sản phẩm không có size trả về một dòng tên rỗng.
   */
  public static function variants(NodeInterface $n): array {
    $int = fn($f) => $n->get($f)->isEmpty() ? NULL : (int) $n->get($f)->value;
    $price = $int('field_sp_gia');
    $old = $int('field_sp_gia_cu') ?? 0;
    $sizes = [];
    foreach ($n->get('field_sp_size') as $item) {
      $a = array_map('trim', explode('|', (string) $item->value));
      if ($a[0] !== '') {
        $num = fn($i) => isset($a[$i]) && ($d = preg_replace('/\D/', '', $a[$i])) !== '' ? (int) $d : NULL;
        $sizes[] = ['name' => $a[0], 'price' => $num(1) ?? $price, 'old' => $num(2) ?? ($num(1) === NULL ? $old : 0)];
      }
    }
    return $sizes ?: [['name' => '', 'price' => $price, 'old' => $old]];
  }

  /**
   * Sản phẩm chỉ nhập giá theo size: lấy giá size đầu làm giá bán để lọc và sắp xếp được.
   */
  public static function fillPrice(NodeInterface $n): void {
    $v = self::variants($n)[0];
    if ($n->get('field_sp_gia')->isEmpty() && $v['price'] !== NULL) {
      $n->set('field_sp_gia', $v['price']);
    }
  }

  /**
   * Bảng giá sỉ theo tên size, số lượng tăng dần. Bỏ qua mức không rẻ hơn giá lẻ.
   */
  public static function tiers(NodeInterface $n, array $variants): array {
    if (!$n->hasField('field_sp_gia_si')) {
      return [];
    }
    $out = [];
    foreach ($n->get('field_sp_gia_si') as $item) {
      $size = trim((string) $item->size);
      foreach ($variants as $v) {
        // Bỏ trống size chỉ hợp lệ khi sản phẩm có một mức giá lẻ duy nhất.
        if (($size === $v['name'] || ($size === '' && count($variants) === 1)) && $item->qty >= 2 && $item->price > 0 && $v['price'] !== NULL && $item->price < $v['price']) {
          $out[$v['name']][(int) $item->qty] = ['qty' => (int) $item->qty, 'price' => (int) $item->price];
        }
      }
    }
    foreach ($out as &$rows) {
      ksort($rows);
      $rows = array_values($rows);
    }
    return $out;
  }

  /**
   * Đơn giá áp dụng cho số lượng mua.
   */
  public static function unitPrice(int $retail, array $tiers, int $q): int {
    $unit = $retail;
    foreach ($tiers as $t) {
      if ($q >= $t['qty']) {
        $unit = min($unit, $t['price']);
      }
    }
    return $unit;
  }

  /**
   * Phần chỉ cần ở trang chi tiết.
   */
  public function detail(NodeInterface $n): array {
    $p = $this->product($n);
    $specs = array_filter(['Mã sản phẩm' => $p['ma'], 'Danh mục' => $p['catName'], 'Loại' => implode(', ', array_unique([...$p['type'], ...$p['sub']])), 'Thương hiệu' => $p['brand'], 'Xuất xứ' => $p['origin'], 'Size' => implode(', ', array_column($p['sizes'], 'name'))]);
    foreach ($n->get('field_sp_thong_so') as $item) {
      [$k, $v] = array_map('trim', explode('|', $item->value . '|'));
      $specs[$k] = $v;
    }
    $related = array_filter($this->products(), fn($x) => $x['cat'] === $p['cat'] && $x['id'] !== $p['id']);
    usort($related, fn($a, $b) => count(array_intersect($b['type'], $p['type'])) <=> count(array_intersect($a['type'], $p['type'])) ?: $b['reviews'] <=> $a['reviews']);
    return $p + [
      'large' => $this->images($n->get('field_sp_anh'), 'mt_large'),
      'points' => array_column($n->get('field_sp_diem')->getValue(), 'value'),
      'specs' => $specs,
      'related' => array_slice($related, 0, 5),
      'desc' => $n->get('field_sp_mo_ta')->isEmpty() ? [] : $n->get('field_sp_mo_ta')->view(['type' => 'text_default', 'label' => 'hidden']),
    ];
  }

  /**
   * Các mục chính sách, hỏi đáp, giới thiệu.
   */
  public function sections(string $group): array {
    $storage = $this->etm->getStorage('node');
    $ids = $storage->getQuery()->accessCheck(TRUE)->condition('type', 'muc_noi_dung')->condition('status', 1)->condition('field_mnd_nhom', $group)->sort('field_mnd_thu_tu')->sort('nid')->execute();
    $out = [];
    foreach ($storage->loadMultiple($ids) as $n) {
      $out[] = [
        'id' => preg_replace('/[^a-z0-9-]/', '', (string) $n->get('field_mnd_ma')->value) ?: 'muc-' . $n->id(),
        'name' => $n->label(),
        'title' => $n->get('field_mnd_tieu_de')->value ?: $n->label(),
        'body' => $n->get('field_mnd_noi_dung')->view(['type' => 'text_default', 'label' => 'hidden']),
      ];
    }
    return $out;
  }

  /**
   * Bài cẩm nang đang hiện, mới nhất trước.
   */
  public function guides(int $topic = 0, int $from = 0, int $limit = 0): array {
    $storage = $this->etm->getStorage('node');
    $q = $storage->getQuery()->accessCheck(TRUE)->condition('type', 'bai_viet')->condition('status', 1)->sort('created', 'DESC')->sort('nid', 'DESC');
    if ($topic) {
      $q->condition('field_bv_chu_de', $topic);
    }
    if ($limit) {
      $q->range($from, $limit);
    }
    return array_map(fn($n) => $this->guide($n), array_values($storage->loadMultiple($q->execute())));
  }

  /**
   * Một bài cẩm nang dạng mảng.
   */
  public function guide(NodeInterface $n): array {
    $topic = $n->get('field_bv_chu_de')->entity;
    $has = !$n->get('field_bv_anh')->isEmpty();
    return [
      'id' => (int) $n->id(),
      'title' => $n->label(),
      'url' => $n->toUrl()->toString(TRUE)->getGeneratedUrl(),
      'summary' => trim((string) $n->get('field_bv_tom_tat')->value),
      'topic' => $topic ? $topic->label() : '',
      'topic_slug' => $topic ? self::slug($topic->label()) : '',
      'thumb' => $has ? $this->images($n->get('field_bv_anh'), 'mt_card')[0] : '',
      'image' => $has ? $this->images($n->get('field_bv_anh'), 'mt_large')[0] : '',
      'alt' => (string) $n->get('field_bv_anh')->alt,
      'created' => (int) $n->getCreatedTime(),
      'changed' => (int) $n->getChangedTime(),
      'date' => mb_substr(self::date((int) $n->getCreatedTime()), 0, 10),
    ];
  }

  /**
   * Chủ đề cẩm nang đang có bài, khoá là phần trên đường dẫn.
   */
  public function topics(): array {
    $out = [];
    foreach ($this->terms('chu_de_bv') as $t) {
      $n = (int) $this->etm->getStorage('node')->getQuery()->accessCheck(TRUE)->condition('type', 'bai_viet')->condition('status', 1)->condition('field_bv_chu_de', $t->id())->count()->execute();
      if ($n) {
        $out[self::slug($t->label())] = ['tid' => (int) $t->id(), 'name' => $t->label(), 'n' => $n];
      }
    }
    return $out;
  }

  /**
   * Phần chỉ cần ở trang đọc bài: nội dung, mục lục, bài cùng chủ đề, sản phẩm gợi ý.
   */
  public function guideDetail(NodeInterface $n): array {
    $g = $this->guide($n);
    $types = array_map(fn($t) => $t->label(), $n->get('field_bv_loai')->referencedEntities());
    $products = [];
    if ($types) {
      // Lần lượt mỗi loại một sản phẩm để gợi ý không bị lặp một loại.
      $by = array_fill_keys($types, []);
      foreach ($this->products() as $p) {
        foreach (array_intersect($types, [...$p['sub'], ...$p['type']]) as $t) {
          $by[$t][] = $p;
          break;
        }
      }
      for ($i = 0; $i < 4 && count($products) < 4; $i++) {
        foreach ($by as $list) {
          if (isset($list[$i]) && count($products) < 4) {
            $products[$list[$i]['id']] = $list[$i];
          }
        }
      }
    }
    $all = array_filter($this->guides(), fn($x) => $x['id'] !== $g['id']);
    usort($all, fn($a, $b) => ($b['topic'] === $g['topic']) <=> ($a['topic'] === $g['topic']));
    $html = (string) $n->get('field_bv_noi_dung')->processed;
    $toc = [];
    $html = preg_replace_callback('/<h2(?: [^>]*)?>(.*?)<\/h2>/su', function ($m) use (&$toc) {
      $name = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
      $toc[] = ['id' => 'muc-' . (count($toc) + 1), 'name' => $name];
      return '<h2 id="muc-' . count($toc) . '">' . $m[1] . '</h2>';
    }, $html);
    return $g + ['body' => \Drupal\Core\Render\Markup::create($html), 'toc' => $toc, 'products' => array_values($products), 'more' => array_slice($all, 0, 3)];
  }

  /**
   * Chữ không dấu nối bằng gạch ngang, dùng trên đường dẫn.
   */
  public static function slug(string $s): string {
    return trim(preg_replace('/[^a-z0-9]+/', '-', self::plain($s)), '-');
  }

  /**
   * Tên dòng hàng kèm size.
   */
  public static function lineName(array $p, string $size): string {
    if ($size === '' || !$p['sizes']) {
      return $p['name'];
    }
    $first = $p['sizes'][0]['name'];
    return str_contains($p['name'], $first) ? str_replace($first, $size, $p['name']) : $p['name'] . ' (' . $size . ')';
  }

  /**
   * Bỏ dấu để tìm kiếm.
   */
  public static function plain(string $s): string {
    $s = str_replace('đ', 'd', mb_strtolower($s));
    return preg_replace('/\p{Mn}+/u', '', \Normalizer::normalize($s, \Normalizer::FORM_D));
  }

  /**
   * Ngày giờ theo múi giờ của website.
   */
  public static function date(int $ts): string {
    return \Drupal::service('date.formatter')->format($ts, 'custom', 'd/m/Y H:i', \Drupal::config('system.date')->get('timezone.default') ?: 'Asia/Ho_Chi_Minh');
  }

  /**
   * Giá tiền.
   */
  public static function vnd(?int $v): string {
    return $v === NULL ? 'Liên hệ' : number_format($v, 0, ',', '.') . 'đ';
  }

  /**
   * Mục phân loại theo thứ tự.
   */
  protected function terms(string $vid): array {
    $s = $this->etm->getStorage('taxonomy_term');
    return $s->loadMultiple($s->getQuery()->accessCheck(TRUE)->condition('vid', $vid)->condition('status', 1)->sort('weight')->sort('name')->execute());
  }

  /**
   * Địa chỉ ảnh đã thu nhỏ.
   */
  public function images($items, string $style): array {
    $s = $this->etm->getStorage('image_style')->load($style);
    $out = [];
    foreach ($items->referencedEntities() as $f) {
      $uri = $f->getFileUri();
      $out[] = $this->files->transformRelative($s && $s->supportsUri($uri) ? $s->buildUrl($uri) : $this->files->generateAbsoluteString($uri));
    }
    // Sản phẩm chưa có ảnh dùng hình tạm.
    return $out ?: [base_path() . \Drupal::service('extension.list.module')->getPath('minhtriet') . '/images/chua-co-anh.svg'];
  }

}
