<?php

namespace Drupal\minhtriet;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\File\FileExists;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\File\FileUrlGeneratorInterface;
use Drupal\Core\StreamWrapper\PublicStream;
use Drupal\filter\Entity\FilterFormat;
use Drupal\node\NodeInterface;
use Drupal\taxonomy\TermInterface;
use GuzzleHttp\ClientInterface;
use Symfony\Component\Validator\Constraints\NotNull;

/**
 * Đọc, ghi sản phẩm từ dòng CSV. Dùng chung cho trang Nhập/Xuất và Feeds.
 */
class ProductImporter {

  /**
   * Cột trong file CSV: tên cột => ghi chú.
   */
  const COLUMNS = [
    'ma_san_pham' => 'Mã sản phẩm. Trùng mã đã có thì cập nhật, mã mới thì thêm sản phẩm. Bỏ trống sẽ thêm mới và tự tạo mã.',
    'ten' => 'Tên sản phẩm. Bắt buộc khi thêm mới.',
    'danh_muc' => 'Tên danh mục, đúng như trong trang Danh mục.',
    'loai' => 'Loại sản phẩm, nhiều loại cách nhau bằng dấu ; Loại hai cấp ghi: Kẹp hồ sơ > Kẹp bướm. Loại mới sẽ được tạo thêm.',
    'thuong_hieu' => 'Thương hiệu. Tên mới sẽ được tạo thêm.',
    'xuat_xu' => 'Xuất xứ.',
    'gia' => 'Giá bán lẻ. Bỏ trống để hiện "Liên hệ".',
    'gia_cu' => 'Giá cũ, khi đang giảm giá.',
    'giam' => 'Phần trăm giảm. Bỏ trống sẽ tự tính.',
    'size' => 'Tên | Giá | Giá cũ; ví dụ: A4 | 115000 | 121000; A3 | 230000',
    'gia_si' => 'Mua từ | Giá sỉ | Size; ví dụ: 10 | 112000 | A4; 50 | 109000 | A4',
    'mo_ta' => 'Mô tả, dùng được HTML đơn giản.',
    'diem_noi_bat' => 'Các ý cách nhau bằng dấu ;',
    'thong_so' => 'Tên | Giá trị; ví dụ: Định lượng | 70 g/m²; Quy cách | 500 tờ',
    'hinh_anh' => 'Tên file ảnh hoặc link ảnh, cách nhau bằng dấu ; Bỏ trống thì giữ ảnh đang có.',
    'so_danh_gia' => 'Số đánh giá.',
    'ban_chay' => '1 = hiện ở Sản phẩm bán chạy, 0 = không.',
    'hien_thi' => '1 = đang bán, 0 = ẩn.',
  ];

  const IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
  const MAX_IMAGE = 8388608;

  /**
   * Mục phân loại đã đọc, theo nhóm và tên viết thường.
   */
  protected array $terms = [];

  /**
   * Có tự tạo danh mục chưa có hay không.
   */
  public bool $createCategories = FALSE;

  public function __construct(
    protected EntityTypeManagerInterface $etm,
    protected FileSystemInterface $fs,
    protected FileUrlGeneratorInterface $urls,
    protected ClientInterface $http,
  ) {}

  /**
   * Đọc file CSV. Trả về các dòng, khoá là số dòng trong file.
   *
   * @throws \InvalidArgumentException
   *   Khi file không đọc được, kèm câu báo lỗi cho người dùng.
   */
  public function read(string $path): array {
    $text = (string) file_get_contents($path);
    if (str_starts_with($text, "\xFF\xFE")) {
      $text = mb_convert_encoding(substr($text, 2), 'UTF-8', 'UTF-16LE');
    }
    $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
    if (!mb_check_encoding($text, 'UTF-8')) {
      throw new \InvalidArgumentException('File không phải UTF-8 nên chữ tiếng Việt sẽ bị lỗi. Trong Excel, chọn Lưu dưới dạng "CSV UTF-8 (Comma delimited)".');
    }
    $first = strtok($text, "\r\n") ?: '';
    $sep = ',';
    foreach ([';', "\t"] as $s) {
      if (substr_count($first, $s) > substr_count($first, $sep)) {
        $sep = $s;
      }
    }
    $h = fopen('php://temp', 'r+');
    fwrite($h, $text);
    rewind($h);
    $head = array_map([$this, 'column'], fgetcsv($h, NULL, $sep, '"', '') ?: []);
    if (!array_intersect(['ma_san_pham', 'ten'], $head)) {
      throw new \InvalidArgumentException('Không thấy cột ma_san_pham hoặc ten ở dòng đầu. Hãy dùng file mẫu.');
    }
    if (count(array_filter($head)) !== count(array_unique(array_filter($head)))) {
      throw new \InvalidArgumentException('Có cột bị trùng tên ở dòng đầu.');
    }
    $rows = [];
    $line = 1;
    while (($cells = fgetcsv($h, NULL, $sep, '"', '')) !== FALSE) {
      $line++;
      if (trim(implode('', array_map('strval', $cells))) === '') {
        continue;
      }
      $row = [];
      foreach ($head as $i => $key) {
        if (isset(self::COLUMNS[$key])) {
          $row[$key] = trim((string) ($cells[$i] ?? ''));
        }
      }
      $rows[$line] = $row;
    }
    fclose($h);
    if (!$rows) {
      throw new \InvalidArgumentException('File chưa có dòng sản phẩm nào.');
    }
    return $rows;
  }

  /**
   * Chuẩn hoá tên cột: "Mã sản phẩm" thành ma_san_pham.
   */
  protected function column(?string $name): string {
    $k = trim(preg_replace('/[^a-z0-9]+/', '_', Catalog::plain((string) $name)), '_');
    return ['ma' => 'ma_san_pham', 'ma_sp' => 'ma_san_pham', 'ten_san_pham' => 'ten', 'gia_ban' => 'gia', 'loai_san_pham' => 'loai', 'anh' => 'hinh_anh', 'diem' => 'diem_noi_bat'][$k] ?? $k;
  }

  /**
   * Tìm sản phẩm theo mã.
   */
  public function find(string $code): ?NodeInterface {
    $s = $this->etm->getStorage('node');
    $ids = $s->getQuery()->accessCheck(FALSE)->condition('type', 'san_pham')->condition('field_sp_ma', $code)->range(0, 1)->execute();
    return $ids ? $s->load(reset($ids)) : NULL;
  }

  /**
   * Nhập một dòng.
   *
   * @return array
   *   status: moi, cap_nhat, giu_nguyen hoặc loi; messages: ghi chú; name: tên.
   */
  public function saveRow(array $row, bool $dry, array $zip_names = []): array {
    $code = mb_strtoupper(self::text($row['ma_san_pham'] ?? ''));
    $node = $code !== '' ? $this->find($code) : NULL;
    $new = !$node;
    if ($new) {
      if (($row['ten'] ?? '') === '') {
        return ['status' => 'loi', 'name' => $code, 'messages' => ['Sản phẩm mới phải có tên.']];
      }
      $node = $this->etm->getStorage('node')->create(['type' => 'san_pham', 'uid' => \Drupal::currentUser()->id(), 'status' => 1, 'promote' => 0]);
    }
    $before = $new ? NULL : $this->exportRow($node);
    $warn = $this->apply($node, $row, $dry, $zip_names);
    $name = trim($code . ' ' . $node->label());
    $errors = [];
    foreach ($node->validate() as $v) {
      $field = strtok($v->getPropertyPath(), '.');
      if ($field === 'field_sp_danh_muc' && $dry && $node->get($field)->entity?->isNew()) {
        // Danh mục sẽ được tạo khi nhập thật.
        continue;
      }
      $label = $node->hasField($field) ? $node->getFieldDefinition($field)->getLabel() . ': ' : '';
      $errors[] = strip_tags($label . ($v->getConstraint() instanceof NotNull ? 'bắt buộc phải có.' : $v->getMessage()));
    }
    if ($errors) {
      return ['status' => 'loi', 'name' => $name, 'messages' => array_merge($errors, $warn)];
    }
    if (!$new && $before === $this->exportRow($node)) {
      return ['status' => 'giu_nguyen', 'name' => $name, 'messages' => $warn];
    }
    if (!$dry) {
      if (!$new) {
        $node->setNewRevision(TRUE);
        $node->setRevisionUserId(\Drupal::currentUser()->id());
        $node->setRevisionCreationTime(\Drupal::time()->getRequestTime());
        $node->setRevisionLogMessage('Nhập từ file CSV');
      }
      $node->save();
      $cat = $node->get('field_sp_danh_muc')->entity;
      if ($cat && $cat->get('field_dm_anh')->isEmpty() && !$node->get('field_sp_anh')->isEmpty()) {
        // Danh mục chưa có ảnh thì mượn ảnh sản phẩm đầu tiên.
        $cat->set('field_dm_anh', ['target_id' => $node->get('field_sp_anh')->target_id, 'alt' => ''])->save();
      }
      $name = trim($node->get('field_sp_ma')->value . ' ' . $node->label());
    }
    return ['status' => $new ? 'moi' : 'cap_nhat', 'name' => $name, 'messages' => $warn];
  }

  /**
   * Đưa dữ liệu của dòng vào sản phẩm. Cột không có trong file thì không đụng tới.
   *
   * @return string[]
   *   Các lưu ý không chặn việc lưu.
   */
  public function apply(NodeInterface $n, array $row, bool $dry = FALSE, array $zip_names = []): array {
    $warn = [];
    $has = fn($k) => array_key_exists($k, $row) && $row[$k] !== NULL;
    $get = fn($k) => self::text((string) $row[$k]);
    if ($has('ma_san_pham') && $get('ma_san_pham') !== '') {
      $n->set('field_sp_ma', mb_strtoupper($get('ma_san_pham')));
    }
    if ($has('ten') && $get('ten') !== '') {
      $n->setTitle($get('ten'));
    }
    if ($has('danh_muc')) {
      $t = $get('danh_muc') === '' ? NULL : $this->term('danh_muc_sp', $get('danh_muc'), FALSE);
      if (!$t && $get('danh_muc') !== '' && $this->createCategories) {
        $t = $this->term('danh_muc_sp', $get('danh_muc'), TRUE, $dry, $this->categoryValues($get('danh_muc')));
        $warn[] = ($dry ? 'Sẽ tạo danh mục mới "' : 'Đã tạo danh mục mới "') . $t->label() . '".';
      }
      if (!$t && $get('danh_muc') !== '') {
        $warn[] = 'Không có danh mục "' . $get('danh_muc') . '". Hãy tạo danh mục trước hoặc sửa lại tên.';
      }
      $n->set('field_sp_danh_muc', $t && $t->isNew() ? ['entity' => $t] : $t);
    }
    if ($has('loai')) {
      $cat = $n->get('field_sp_danh_muc')->entity;
      $in = $cat && !$cat->isNew() ? ['field_loai_dm' => $cat->id()] : [];
      $n->set('field_sp_loai', array_map(fn($x) => ['entity' => $this->term('loai_sp', $x, TRUE, $dry, $in)], self::split($get('loai'))));
    }
    if ($has('thuong_hieu')) {
      $n->set('field_sp_thuong_hieu', $get('thuong_hieu') === '' ? NULL : ['entity' => $this->term('thuong_hieu', $get('thuong_hieu'), TRUE, $dry)]);
    }
    if ($has('xuat_xu')) {
      $n->set('field_sp_xuat_xu', $get('xuat_xu') ?: NULL);
    }
    foreach (['gia' => 'field_sp_gia', 'gia_cu' => 'field_sp_gia_cu', 'giam' => 'field_sp_giam', 'so_danh_gia' => 'field_sp_danh_gia'] as $k => $f) {
      if ($has($k)) {
        $v = self::number($get($k));
        if ($v === NULL && $get($k) !== '' && Catalog::plain($get($k)) !== 'lien he') {
          $warn[] = "Cột $k không phải số: \"{$get($k)}\", đã để trống.";
        }
        $n->set($f, $v);
      }
    }
    if ($has('size')) {
      $n->set('field_sp_size', array_map(function ($x) {
        $a = array_map('trim', explode('|', $x));
        return implode(' | ', array_filter([$a[0], self::number($a[1] ?? ''), self::number($a[2] ?? '')], fn($y) => $y !== NULL && $y !== ''));
      }, self::split($get('size'))));
    }
    Catalog::fillPrice($n);
    if ($has('gia_si')) {
      $n->set('field_sp_gia_si', array_map(function ($x) {
        $a = array_map('trim', explode('|', $x));
        return ['qty' => self::number($a[0]), 'price' => self::number($a[1] ?? ''), 'size' => ($a[2] ?? '') ?: NULL];
      }, self::split($get('gia_si'))));
    }
    if ($has('mo_ta')) {
      $html = $get('mo_ta');
      if ($html !== '' && $html === strip_tags($html)) {
        $html = '<p>' . nl2br(htmlspecialchars($html, ENT_NOQUOTES)) . '</p>';
      }
      $format = $n->get('field_sp_mo_ta')->format ?: (FilterFormat::load('basic_html') ? 'basic_html' : (FilterFormat::load('restricted_html') ? 'restricted_html' : 'plain_text'));
      $n->set('field_sp_mo_ta', $html === '' ? NULL : ['value' => $html, 'format' => $format]);
    }
    foreach (['diem_noi_bat' => 'field_sp_diem', 'thong_so' => 'field_sp_thong_so'] as $k => $f) {
      if ($has($k)) {
        $n->set($f, self::split($get($k)));
      }
    }
    if ($has('ban_chay')) {
      $n->set('field_sp_ban_chay', self::bool($get('ban_chay')));
    }
    if ($has('hien_thi') && $get('hien_thi') !== '') {
      self::bool($get('hien_thi')) ? $n->setPublished() : $n->setUnpublished();
    }
    if ($has('hinh_anh') && $get('hinh_anh') !== '') {
      $this->applyImages($n, self::split($get('hinh_anh')), $dry, $zip_names, $warn);
    }
    return $warn;
  }

  /**
   * Gắn ảnh vào sản phẩm, giữ chữ mô tả của ảnh đang có.
   */
  protected function applyImages(NodeInterface $n, array $refs, bool $dry, array $zip_names, array &$warn): void {
    $alts = [];
    foreach ($n->get('field_sp_anh') as $i) {
      $alts[$i->target_id] = $i->alt;
    }
    $list = [];
    foreach ($refs as $ref) {
      try {
        $uri = $this->localImage($ref);
        if (!$uri) {
          if ($dry && (in_array(mb_strtolower(basename(str_replace('\\', '/', $ref))), $zip_names, TRUE) || preg_match('#^https?://#i', $ref))) {
            continue;
          }
          $uri = $this->download($ref);
        }
        if ($dry) {
          continue;
        }
        $storage = $this->etm->getStorage('file');
        $found = $storage->loadByProperties(['uri' => $uri]);
        $file = $found ? reset($found) : $storage->create(['uri' => $uri, 'filename' => basename($uri), 'uid' => \Drupal::currentUser()->id()]);
        if ($file->isNew() || !$file->isPermanent()) {
          $file->setPermanent();
          $file->save();
        }
        $list[] = ['target_id' => $file->id(), 'alt' => $alts[$file->id()] ?? $n->label()];
      }
      catch (\InvalidArgumentException $e) {
        $warn[] = $e->getMessage();
      }
      catch (\Throwable $e) {
        $warn[] = "Không tải được ảnh: $ref";
      }
    }
    if ($list) {
      $n->set('field_sp_anh', $list);
    }
  }

  /**
   * Ảnh đã có sẵn trên website.
   */
  protected function localImage(string $ref): ?string {
    $ref = rawurldecode(preg_replace('/[?#].*$/', '', $ref));
    if (str_contains($ref, '..')) {
      return NULL;
    }
    $try = [];
    $base = '/' . PublicStream::basePath() . '/';
    if (preg_match('#^https?://#i', $ref) || str_starts_with($ref, '/')) {
      if (($at = strpos($ref, $base)) !== FALSE) {
        $try[] = 'public://' . substr($ref, $at + strlen($base));
      }
    }
    else {
      $try = ['public://san-pham/' . $ref, 'public://' . $ref, 'public://san-pham/' . basename(str_replace('\\', '/', $ref))];
    }
    foreach ($try as $uri) {
      if (is_file($uri) && isset(self::IMAGE_TYPES[@getimagesize($uri)['mime'] ?? ''])) {
        return $uri;
      }
    }
    return NULL;
  }

  /**
   * Tải ảnh từ link về website. Cùng một link chỉ tải một lần.
   */
  protected function download(string $url): string {
    if (!preg_match('#^https?://#i', $url)) {
      throw new \InvalidArgumentException("Không thấy file ảnh \"$url\". Hãy kèm ảnh trong file ZIP.");
    }
    $dir = 'public://san-pham';
    $this->fs->prepareDirectory($dir, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS);
    $key = substr(sha1($url), 0, 12);
    foreach (self::IMAGE_TYPES as $ext) {
      if (is_file("$dir/tai-$key.$ext")) {
        return "$dir/tai-$key.$ext";
      }
    }
    $body = $this->http->request('GET', $url, ['timeout' => 20, 'connect_timeout' => 8, 'stream' => TRUE])->getBody();
    $data = '';
    while (!$body->eof() && strlen($data) <= self::MAX_IMAGE) {
      $data .= $body->read(65536);
    }
    if (strlen($data) > self::MAX_IMAGE) {
      throw new \InvalidArgumentException("Ảnh lớn hơn 8 MB: $url");
    }
    $ext = self::IMAGE_TYPES[@getimagesizefromstring($data)['mime'] ?? ''] ?? NULL;
    if (!$ext) {
      throw new \InvalidArgumentException("Link không phải ảnh JPG, PNG, WEBP hoặc GIF: $url");
    }
    return $this->fs->saveData($data, "$dir/tai-$key.$ext", FileExists::Replace);
  }

  /**
   * Danh sách tên ảnh trong file ZIP.
   */
  public function zipNames(string $path): array {
    return array_map('mb_strtolower', array_keys($this->zipEntries($path)));
  }

  /**
   * Giải nén ảnh vào thư mục ảnh sản phẩm. Trả về số ảnh.
   */
  public function unzip(string $path): int {
    $dir = 'public://san-pham';
    $this->fs->prepareDirectory($dir, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS);
    $zip = new \ZipArchive();
    $zip->open($this->fs->realpath($path));
    $n = 0;
    foreach ($this->zipEntries($path) as $name => $index) {
      $data = $zip->getFromIndex($index, self::MAX_IMAGE + 1);
      if ($data !== FALSE && strlen($data) <= self::MAX_IMAGE && isset(self::IMAGE_TYPES[@getimagesizefromstring($data)['mime'] ?? ''])) {
        $this->fs->saveData($data, "$dir/$name", FileExists::Replace);
        $n++;
      }
    }
    $zip->close();
    // Ảnh cùng tên được thay mới nên xoá các bản thu nhỏ cũ.
    foreach ($this->etm->getStorage('image_style')->loadMultiple() as $style) {
      foreach (array_keys($this->zipEntries($path)) as $name) {
        $style->flush("$dir/$name");
      }
    }
    return $n;
  }

  /**
   * Các ảnh hợp lệ trong ZIP: tên file => vị trí.
   */
  protected function zipEntries(string $path): array {
    $zip = new \ZipArchive();
    if ($zip->open($this->fs->realpath($path)) !== TRUE) {
      throw new \InvalidArgumentException('Không mở được file ZIP.');
    }
    $out = [];
    for ($i = 0; $i < $zip->numFiles; $i++) {
      $full = str_replace('\\', '/', (string) $zip->getNameIndex($i));
      $name = basename($full);
      if (!str_ends_with($full, '/') && !str_contains($full, '__MACOSX') && preg_match('/^[^.\x00-\x1f][^\x00-\x1f]*\.(jpe?g|png|webp|gif)$/iu', $name)) {
        $out[$name] = $i;
      }
    }
    $zip->close();
    return $out;
  }

  /**
   * Một sản phẩm thành một dòng CSV.
   */
  public function exportRow(NodeInterface $n): array {
    $v = fn($f) => $n->get($f)->isEmpty() ? '' : (string) $n->get($f)->value;
    $all = fn($f) => array_column($n->get($f)->getValue(), 'value');
    $label = fn($f) => array_values(array_filter(array_map(fn($i) => $i->entity?->label(), iterator_to_array($n->get($f)))));
    $tiers = [];
    if ($n->hasField('field_sp_gia_si')) {
      foreach ($n->get('field_sp_gia_si') as $i) {
        $tiers[] = implode(' | ', array_filter([$i->qty, $i->price, $i->size], fn($x) => (string) $x !== ''));
      }
    }
    $images = [];
    foreach ($n->get('field_sp_anh')->referencedEntities() as $f) {
      $images[] = $this->urls->generateAbsoluteString($f->getFileUri());
    }
    return [
      'ma_san_pham' => $v('field_sp_ma'),
      'ten' => (string) $n->label(),
      'danh_muc' => implode('', $label('field_sp_danh_muc')),
      'loai' => self::join(array_values(array_filter(array_map(function ($i) {
        $t = $i->entity;
        $up = $t?->get('parent')->entity;
        return $t ? ($up ? $up->label() . ' > ' : '') . $t->label() : NULL;
      }, iterator_to_array($n->get('field_sp_loai')))))),
      'thuong_hieu' => implode('', $label('field_sp_thuong_hieu')),
      'xuat_xu' => $v('field_sp_xuat_xu'),
      'gia' => $v('field_sp_gia'),
      'gia_cu' => $v('field_sp_gia_cu'),
      'giam' => $v('field_sp_giam'),
      'size' => self::join($all('field_sp_size')),
      'gia_si' => self::join($tiers),
      'mo_ta' => $v('field_sp_mo_ta'),
      'diem_noi_bat' => self::join($all('field_sp_diem')),
      'thong_so' => self::join($all('field_sp_thong_so')),
      'hinh_anh' => self::join($images),
      'so_danh_gia' => $v('field_sp_danh_gia'),
      'ban_chay' => $n->get('field_sp_ban_chay')->value ? '1' : '0',
      'hien_thi' => $n->isPublished() ? '1' : '0',
    ];
  }

  /**
   * Khoá so tên: không phân biệt hoa thường và khoảng trắng thừa.
   */
  protected static function key(string $name): string {
    return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $name)));
  }

  /**
   * Tìm mục phân loại theo tên hoặc "Nhóm > Mục con".
   */
  protected function term(string $vid, string $name, bool $create, bool $dry = FALSE, array $values = [], bool $top = FALSE): ?TermInterface {
    if (!isset($this->terms[$vid])) {
      $this->terms[$vid] = [];
      $s = $this->etm->getStorage('taxonomy_term');
      foreach ($s->loadMultiple($s->getQuery()->accessCheck(FALSE)->condition('vid', $vid)->sort('tid', 'DESC')->execute()) as $t) {
        $k = self::key($t->label());
        $up = $t->get('parent')->entity;
        if ($up) {
          $this->terms[$vid][self::key($up->label()) . '>' . $k] = $t;
        }
        else {
          $this->terms[$vid]['^' . $k] = $t;
        }
        // Nhóm cấp trên được ưu tiên khi trùng tên với mục con.
        if (!isset($this->terms[$vid][$k]) || !$up) {
          $this->terms[$vid][$k] = $t;
        }
      }
    }
    $path = array_values(array_filter(array_map('trim', explode('>', $name)), fn($x) => $x !== ''));
    $child = count($path) > 1;
    $k = implode('>', array_map([self::class, 'key'], $child ? [$path[0], end($path)] : $path));
    if ($top) {
      // Đang tìm nhóm cha: chỉ nhận mục cấp trên cùng.
      $k = '^' . $k;
    }
    if (!isset($this->terms[$vid][$k]) && $create) {
      $parent = $child ? $this->term($vid, $path[0], TRUE, $dry, $values, TRUE) : NULL;
      $t = $this->etm->getStorage('taxonomy_term')->create(['vid' => $vid, 'name' => preg_replace('/\s+/u', ' ', end($path))] + ($parent ? ['parent' => $parent->isNew() ? [['entity' => $parent]] : [$parent->id()]] : $values));
      if (!$dry) {
        $t->save();
      }
      $this->terms[$vid][$k] = $t;
      if (!$child) {
        $this->terms[$vid]['^' . ltrim($k, '^')] = $this->terms[$vid][ltrim($k, '^')] = $t;
      }
    }
    return $this->terms[$vid][$k] ?? NULL;
  }

  /**
   * Giá trị cho danh mục mới: mã đường dẫn, chưa đưa lên menu chính.
   */
  protected function categoryValues(string $name): array {
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', Catalog::plain($name)), '-');
    $s = $this->etm->getStorage('taxonomy_term');
    $used = (bool) $s->getQuery()->accessCheck(FALSE)->condition('vid', 'danh_muc_sp')->condition('field_dm_ma', $slug)->range(0, 1)->execute();
    return ['field_dm_ma' => mb_substr($slug, 0, 50) . ($used || $slug === '' ? '-' . random_int(100, 999) : ''), 'field_dm_menu' => FALSE, 'weight' => 20];
  }

  /**
   * Ghép nhiều giá trị vào một ô.
   */
  public static function join(array $values): string {
    foreach ($values as $v) {
      if (str_contains($v, ';')) {
        return implode("\n", $values) . "\n";
      }
    }
    return implode('; ', $values);
  }

  /**
   * Tách một ô thành nhiều giá trị: theo dòng nếu có xuống dòng, nếu không theo dấu ;.
   */
  public static function split(string $cell): array {
    $parts = preg_match('/\R/u', $cell) ? preg_split('/\R/u', $cell) : explode(';', $cell);
    return array_values(array_filter(array_map('trim', $parts), fn($x) => $x !== ''));
  }

  /**
   * Số nguyên từ 115.000đ, 115,000 hoặc 115000.
   */
  public static function number(string $s): ?int {
    $s = preg_replace('/[.,]\d{1,2}$/', '', preg_replace('/[\sđ₫%]|vnd/iu', '', $s));
    return preg_match('/^\d{1,3}([.,]\d{3})+$|^\d+$/', $s) ? (int) preg_replace('/\D/', '', $s) : NULL;
  }

  /**
   * Có hoặc không.
   */
  protected static function bool(string $s): bool {
    return in_array(Catalog::plain($s), ['1', 'co', 'x', 'yes', 'true', 'hien', 'dang ban'], TRUE);
  }

  /**
   * Bỏ dấu ' mà file xuất thêm vào để bảng tính không hiểu thành công thức.
   */
  public static function text(string $s): string {
    return trim(preg_replace("/^'(?=[=+\\-@])/", '', trim($s)));
  }

  /**
   * Ô an toàn khi mở bằng bảng tính.
   */
  public static function cell($v): string {
    $v = (string) $v;
    return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
  }

}
