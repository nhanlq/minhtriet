<?php

namespace Drupal\minhtriet;

use Drupal\Core\File\FileExists;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Entity\Entity\EntityFormDisplay;
use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\filter\Entity\FilterFormat;
use Drupal\image\Entity\ImageStyle;
use Drupal\node\Entity\Node;
use Drupal\node\Entity\NodeType;
use Drupal\taxonomy\Entity\Term;
use Drupal\taxonomy\Entity\Vocabulary;

/**
 * Tạo cấu trúc nội dung và nhập dữ liệu mẫu. Chạy lại nhiều lần vẫn an toàn.
 */
class Installer {

  /**
   * Loại nội dung, danh mục, trường và kiểu ảnh.
   */
  public function structure(): void {
    foreach (['danh_muc_sp' => 'Danh mục sản phẩm', 'loai_sp' => 'Loại sản phẩm (menu)', 'thuong_hieu' => 'Thương hiệu', 'chu_de_bv' => 'Chủ đề cẩm nang'] as $id => $name) {
      if (!Vocabulary::load($id)) {
        Vocabulary::create(['vid' => $id, 'name' => $name])->save();
      }
    }
    $types = [
      'san_pham' => ['Sản phẩm', 'Sản phẩm bán tại cửa hàng.'],
      'bai_viet' => ['Bài viết cẩm nang', 'Bài hướng dẫn, kinh nghiệm hiện ở trang Cẩm nang.'],
      'muc_noi_dung' => ['Chính sách, hỏi đáp, giới thiệu', 'Từng mục hiện trên trang Giới thiệu.'],
    ];
    foreach ($types as $id => [$name, $desc]) {
      if (!NodeType::load($id)) {
        NodeType::create(['type' => $id, 'name' => $name, 'description' => $desc, 'display_submitted' => FALSE, 'new_revision' => TRUE])->save();
        \Drupal::service('entity_field.manager')->clearCachedFieldDefinitions();
        if ($o = \Drupal\Core\Field\Entity\BaseFieldOverride::loadByName('node', $id, 'promote')) {
          $o->delete();
        }
        $defs = \Drupal::service('entity_field.manager')->getBaseFieldDefinitions('node');
        $defs['promote']->getConfig($id)->setDefaultValue(FALSE)->save();
      }
    }

    $img = ['file_extensions' => 'png jpg jpeg webp gif', 'file_directory' => 'san-pham', 'alt_field' => TRUE, 'alt_field_required' => FALSE, 'max_filesize' => '8 MB', 'max_resolution' => '3000x3000'];
    $ref = fn($v, $create = FALSE) => ['handler' => 'default:taxonomy_term', 'handler_settings' => ['target_bundles' => [$v => $v], 'auto_create' => $create]];
    $n = 'node';
    $t = 'taxonomy_term';
    // [thực thể, gói, tên, kiểu, nhãn, số giá trị, cấu hình lưu, cấu hình trường, bắt buộc, ghi chú, ô nhập].
    $fields = [
      [$n, 'san_pham', 'field_sp_ma', 'string', 'Mã sản phẩm', 1, ['max_length' => 40], [], FALSE, 'Dùng để tìm kiếm, nhập và xuất. Bỏ trống sẽ tự tạo, ví dụ SP0025.', 'string_textfield'],
      [$n, 'san_pham', 'field_sp_anh', 'image', 'Hình ảnh (slide)', -1, [], $img, FALSE, 'Ảnh đầu tiên là ảnh đại diện.', 'image_image'],
      [$n, 'san_pham', 'field_sp_danh_muc', 'entity_reference', 'Danh mục', 1, ['target_type' => $t], $ref('danh_muc_sp'), TRUE, '', 'options_select'],
      [$n, 'san_pham', 'field_sp_loai', 'entity_reference', 'Loại sản phẩm', -1, ['target_type' => $t], $ref('loai_sp', TRUE), FALSE, 'Dùng cho bộ lọc và menu.', 'entity_reference_autocomplete_tags'],
      [$n, 'san_pham', 'field_sp_thuong_hieu', 'entity_reference', 'Thương hiệu', 1, ['target_type' => $t], $ref('thuong_hieu', TRUE), FALSE, 'Gõ tên mới để thêm thương hiệu.', 'entity_reference_autocomplete'],
      [$n, 'san_pham', 'field_sp_xuat_xu', 'string', 'Xuất xứ', 1, ['max_length' => 100], [], FALSE, '', 'string_textfield'],
      [$n, 'san_pham', 'field_sp_gia', 'integer', 'Giá bán (đ)', 1, [], ['min' => 0], FALSE, 'Bỏ trống để hiện "Liên hệ".', 'number'],
      [$n, 'san_pham', 'field_sp_gia_cu', 'integer', 'Giá cũ (đ)', 1, [], ['min' => 0], FALSE, 'Điền khi đang giảm giá.', 'number'],
      [$n, 'san_pham', 'field_sp_giam', 'integer', 'Phần trăm giảm', 1, [], ['min' => 0, 'max' => 99], FALSE, 'Bỏ trống sẽ tự tính từ giá cũ.', 'number'],
      [$n, 'san_pham', 'field_sp_size', 'string', 'Size', -1, ['max_length' => 120], [], FALSE, 'Mỗi dòng một size: Tên | Giá | Giá cũ. Ví dụ: A4 | 115000 | 121000. Chỉ ghi tên thì dùng giá bán chung.', 'string_textfield'],
      [$n, 'san_pham', 'field_sp_gia_si', 'minhtriet_gia_si', 'Giá sỉ theo số lượng', -1, [], [], FALSE, 'Mỗi dòng một mức. Khách mua đủ số lượng thì mọi sản phẩm trong dòng đó được tính giá sỉ. Sản phẩm có nhiều size thì ghi rõ size. Xoá trắng cả ba ô để bỏ một mức.', 'minhtriet_gia_si'],
      [$n, 'san_pham', 'field_sp_mo_ta', 'text_long', 'Mô tả', 1, [], [], FALSE, '', 'text_textarea'],
      [$n, 'san_pham', 'field_sp_diem', 'string', 'Điểm nổi bật', -1, ['max_length' => 255], [], FALSE, '', 'string_textfield'],
      [$n, 'san_pham', 'field_sp_thong_so', 'string', 'Thông số thêm', -1, ['max_length' => 255], [], FALSE, 'Mỗi dòng: Tên | Giá trị. Ví dụ: Định lượng | 70 g/m²', 'string_textfield'],
      [$n, 'san_pham', 'field_sp_danh_gia', 'integer', 'Số đánh giá', 1, [], ['min' => 0], FALSE, 'Bỏ trống sẽ không hiện sao.', 'number'],
      [$n, 'san_pham', 'field_sp_ban_chay', 'boolean', 'Hiện ở "Sản phẩm bán chạy" trên trang chủ', 1, [], ['on_label' => 'Có', 'off_label' => 'Không'], FALSE, '', 'boolean_checkbox'],
      [$n, 'muc_noi_dung', 'field_mnd_nhom', 'list_string', 'Nhóm', 1, ['allowed_values' => ['chinh_sach' => 'Chính sách', 'hoi_dap' => 'Hỏi đáp', 'gioi_thieu' => 'Giới thiệu']], [], TRUE, '', 'options_select'],
      [$n, 'muc_noi_dung', 'field_mnd_tieu_de', 'string', 'Tiêu đề trong khung', 1, ['max_length' => 200], [], FALSE, 'Chỉ dùng cho Chính sách.', 'string_textfield'],
      [$n, 'muc_noi_dung', 'field_mnd_ma', 'string', 'Mã liên kết', 1, ['max_length' => 60], [], FALSE, 'Dùng cho link ở cuối trang, ví dụ cs-doi-tra.', 'string_textfield'],
      [$n, 'muc_noi_dung', 'field_mnd_noi_dung', 'text_long', 'Nội dung', 1, [], [], FALSE, '', 'text_textarea'],
      [$n, 'muc_noi_dung', 'field_mnd_thu_tu', 'integer', 'Thứ tự', 1, [], [], FALSE, 'Số nhỏ hiện trước.', 'number'],
      [$n, 'bai_viet', 'field_bv_anh', 'image', 'Ảnh đại diện', 1, [], ['file_directory' => 'cam-nang'] + $img, FALSE, 'Nên dùng ảnh ngang, từ 1200 x 675 điểm ảnh.', 'image_image'],
      [$n, 'bai_viet', 'field_bv_tom_tat', 'string_long', 'Tóm tắt', 1, [], [], TRUE, 'Một hai câu, khoảng 100 đến 160 ký tự. Hiện ở danh sách bài và trên Google.', 'string_textarea'],
      [$n, 'bai_viet', 'field_bv_chu_de', 'entity_reference', 'Chủ đề', 1, ['target_type' => $t], $ref('chu_de_bv', TRUE), FALSE, 'Gõ tên mới để thêm chủ đề.', 'entity_reference_autocomplete'],
      [$n, 'bai_viet', 'field_bv_noi_dung', 'text_long', 'Nội dung', 1, [], [], TRUE, 'Chia bài bằng kiểu Heading 2 để tự có mục lục.', 'text_textarea'],
      [$n, 'bai_viet', 'field_bv_loai', 'entity_reference', 'Sản phẩm gợi ý cuối bài', -1, ['target_type' => $t], $ref('loai_sp'), FALSE, 'Gõ tên loại sản phẩm, cách nhau bằng dấu phẩy. Website tự lấy sản phẩm thuộc các loại này.', 'entity_reference_autocomplete_tags'],
      [$t, 'danh_muc_sp', 'field_dm_ma', 'string', 'Mã trên đường dẫn', 1, ['max_length' => 60], [], FALSE, 'Không dấu, ví dụ van-phong-pham.', 'string_textfield'],
      [$t, 'danh_muc_sp', 'field_dm_ten_ngan', 'string', 'Tên ngắn', 1, ['max_length' => 60], [], FALSE, 'Hiện trong ô danh mục ở trang chủ.', 'string_textfield'],
      [$t, 'danh_muc_sp', 'field_dm_anh', 'image', 'Ảnh', 1, [], ['file_directory' => 'danh-muc'] + $img, FALSE, '', 'image_image'],
      [$t, 'danh_muc_sp', 'field_dm_menu', 'boolean', 'Hiện trên menu chính', 1, [], ['on_label' => 'Có', 'off_label' => 'Không'], FALSE, '', 'boolean_checkbox'],
      [$t, 'loai_sp', 'field_loai_dm', 'entity_reference', 'Thuộc danh mục', 1, ['target_type' => $t], $ref('danh_muc_sp'), FALSE, 'Loại này hiện trong menu xổ xuống của danh mục.', 'options_select'],
    ];
    foreach ($fields as $w => [$entity, $bundle, $name, $type, $label, $card, $storage, $settings, $required, $help, $widget]) {
      if (!FieldStorageConfig::loadByName($entity, $name)) {
        FieldStorageConfig::create(['entity_type' => $entity, 'field_name' => $name, 'type' => $type, 'cardinality' => $card, 'settings' => $storage])->save();
      }
      if (!FieldConfig::loadByName($entity, $bundle, $name)) {
        FieldConfig::create(['entity_type' => $entity, 'bundle' => $bundle, 'field_name' => $name, 'label' => $label, 'settings' => $settings, 'required' => $required, 'description' => $help])->save();
        $id = "$entity.$bundle.default";
        $form = EntityFormDisplay::load($id) ?: EntityFormDisplay::create(['targetEntityType' => $entity, 'bundle' => $bundle, 'mode' => 'default', 'status' => TRUE]);
        $form->setComponent($name, ['type' => $widget, 'weight' => $name === 'field_sp_ma' ? -4 : $w + 1])->save();
        $view = EntityViewDisplay::load($id) ?: EntityViewDisplay::create(['targetEntityType' => $entity, 'bundle' => $bundle, 'mode' => 'default', 'status' => TRUE]);
        $view->setComponent($name, ['weight' => $w + 1, 'label' => 'inline'])->save();
      }
    }
    foreach (['mt_card' => ['Minh Triết: ảnh nhỏ', 400], 'mt_large' => ['Minh Triết: ảnh lớn', 1200]] as $id => [$label, $size]) {
      if (!ImageStyle::load($id)) {
        $style = ImageStyle::create(['name' => $id, 'label' => $label]);
        $style->addImageEffect(['id' => 'image_scale', 'weight' => 1, 'data' => ['width' => $size, 'height' => $size, 'upscale' => FALSE]]);
        if (self::webp()) {
          $style->addImageEffect(['id' => 'image_convert', 'weight' => 2, 'data' => ['extension' => 'webp']]);
        }
        $style->save();
      }
    }
  }

  /**
   * Máy chủ tạo được ảnh WebP hay không.
   */
  public static function webp(): bool {
    return in_array('webp', \Drupal::service('image.factory')->getSupportedExtensions(), TRUE);
  }

  /**
   * Điền bài giới thiệu cho danh mục và loại sản phẩm đang để trống mô tả.
   */
  public function intros(): int {
    $file = \Drupal::service('extension.list.module')->getPath('minhtriet') . '/data/gioi-thieu-danh-muc.json';
    $format = \Drupal\filter\Entity\FilterFormat::load('basic_html') ? 'basic_html' : (\Drupal\filter\Entity\FilterFormat::load('restricted_html') ? 'restricted_html' : 'plain_text');
    $done = 0;
    foreach (json_decode(file_get_contents($file), TRUE, 512, JSON_THROW_ON_ERROR) as $vid => $texts) {
      foreach (\Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties(['vid' => $vid]) as $t) {
        $key = mb_strtolower(preg_replace('/\s+/u', ' ', trim($t->label())));
        if (isset($texts[$key]) && trim(strip_tags((string) $t->getDescription())) === '') {
          $t->setDescription(implode('', array_map(fn($x) => '<p>' . htmlspecialchars($x, ENT_NOQUOTES) . '</p>', array_filter($texts[$key]))));
          $t->setFormat($format);
          $t->save();
          $done++;
        }
      }
    }
    return $done;
  }

  /**
   * Nhập dữ liệu mẫu, chỉ khi chưa có sản phẩm nào.
   */
  public function sampleData(): void {
    $has = \Drupal::entityQuery('node')->accessCheck(FALSE)->condition('type', 'san_pham')->range(0, 1)->execute();
    if ($has) {
      return;
    }
    $dir = \Drupal::service('extension.list.module')->getPath('minhtriet') . '/data/';
    $data = json_decode(file_get_contents($dir . 'du-lieu-mau.json'), TRUE, 512, JSON_THROW_ON_ERROR);
    $format = FilterFormat::load('basic_html') ? 'basic_html' : (FilterFormat::load('restricted_html') ? 'restricted_html' : 'plain_text');
    $files = [];
    $image = function (string $file, string $folder, string $alt) use ($dir, &$files) {
      $key = $folder . '/' . $file;
      if (!isset($files[$key])) {
        $to = 'public://' . $folder;
        \Drupal::service('file_system')->prepareDirectory($to, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS);
        $files[$key] = \Drupal::service('file.repository')->writeData(file_get_contents($dir . 'images/' . $file), $to . '/' . $file, FileExists::Rename);
      }
      return ['target_id' => $files[$key]->id(), 'alt' => $alt];
    };

    $cats = $types = $brands = [];
    foreach ($data['CATEGORIES'] as $i => $c) {
      $cats[$c['slug']] = $this->term('danh_muc_sp', $c['name'], $i, [
        'description' => ['value' => $c['desc'], 'format' => 'plain_text'],
        'field_dm_ma' => $c['slug'],
        'field_dm_ten_ngan' => $c['short'],
        'field_dm_menu' => in_array($c['slug'], $data['MENU'], TRUE),
        'field_dm_anh' => $image($c['img'], 'danh-muc', ''),
      ]);
    }
    foreach ($data['TYPES'] as $i => $type) {
      $types[$type['name']] = $this->term('loai_sp', $type['name'], $i, ['field_loai_dm' => $cats[$type['cat']]]);
      foreach ($type['children'] as $j => $child) {
        $this->term('loai_sp', $child, $j, ['parent' => $types[$type['name']]]);
      }
    }
    foreach ($data['PRODUCTS'] as $k => $p) {
      foreach ($p['type'] as $name) {
        $types[$name] ??= $this->term('loai_sp', $name, 50);
      }
      $brands[$p['brand']] ??= $this->term('thuong_hieu', $p['brand'], 0);
      Node::create([
        'type' => 'san_pham',
        'title' => $p['name'],
        'uid' => 1,
        'status' => 1,
        'promote' => 0,
        'created' => \Drupal::time()->getRequestTime() - $k * 60,
        'path' => ['alias' => '/san-pham/' . $p['id']],
        'field_sp_anh' => array_map(fn($f) => $image($f, 'san-pham', $p['name']), $p['images']),
        'field_sp_danh_muc' => $cats[$p['cat']],
        'field_sp_loai' => array_map(fn($x) => $types[$x], $p['type']),
        'field_sp_thuong_hieu' => $brands[$p['brand']],
        'field_sp_xuat_xu' => $p['origin'],
        'field_sp_gia' => $p['price'],
        'field_sp_gia_cu' => ($p['old'] ?? 0) ?: NULL,
        'field_sp_giam' => $p['off'] ?? NULL,
        'field_sp_size' => array_map(fn($z) => implode(' | ', array_filter([$z['name'], $z['price'], $z['old'] ?? 0])), $p['sizes'] ?? []),
        'field_sp_gia_si' => $p['wholesale'] ?? [],
        'field_sp_mo_ta' => ['value' => '<p>' . $p['desc'] . '</p>', 'format' => $format],
        'field_sp_diem' => $p['points'] ?? [],
        'field_sp_thong_so' => array_map(fn($a, $b) => "$a | $b", array_keys($p['specs'] ?? []), $p['specs'] ?? []),
        'field_sp_danh_gia' => $p['reviews'],
        'field_sp_ban_chay' => !empty($p['hot']),
      ])->save();
    }
    foreach ($data['SECTIONS'] as $i => $s) {
      Node::create([
        'type' => 'muc_noi_dung',
        'title' => $s['ten'],
        'uid' => 1,
        'status' => 1,
        'promote' => 0,
        'field_mnd_nhom' => $s['nhom'],
        'field_mnd_tieu_de' => $s['tieude'],
        'field_mnd_ma' => $s['ma'],
        'field_mnd_noi_dung' => ['value' => $s['html'], 'format' => $format],
        'field_mnd_thu_tu' => $i,
      ])->save();
    }
  }

  /**
   * Đăng các bài cẩm nang soạn sẵn. Mỗi bài chỉ thêm một lần, bài đã xoá không tự quay lại.
   */
  public function articles(): int {
    $state = \Drupal::state();
    $done = $state->get('minhtriet.cam_nang', []);
    $dir = \Drupal::service('extension.list.module')->getPath('minhtriet') . '/data/';
    $format = FilterFormat::load('basic_html') ? 'basic_html' : (FilterFormat::load('restricted_html') ? 'restricted_html' : 'plain_text');
    $aliases = \Drupal::entityTypeManager()->getStorage('path_alias');
    $terms = \Drupal::entityTypeManager()->getStorage('taxonomy_term');
    $to = 'public://cam-nang';
    \Drupal::service('file_system')->prepareDirectory($to, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS);
    $topics = [];
    $n = 0;
    foreach (json_decode(file_get_contents($dir . 'cam-nang.json'), TRUE, 512, JSON_THROW_ON_ERROR) as $k => $a) {
      if (in_array($a['slug'], $done, TRUE) || $aliases->loadByProperties(['alias' => '/cam-nang/' . $a['slug']])) {
        continue;
      }
      $topics[$a['chu_de']] ??= $this->term('chu_de_bv', $a['chu_de'], count($topics));
      $types = [];
      foreach ($a['loai'] as $name) {
        if ($found = $terms->loadByProperties(['vid' => 'loai_sp', 'name' => $name])) {
          $types[] = (int) reset($found)->id();
        }
      }
      $file = \Drupal::service('file.repository')->writeData(file_get_contents($dir . 'cam-nang/' . $a['slug'] . '.jpg'), $to . '/' . $a['slug'] . '.jpg', FileExists::Rename);
      Node::create([
        'type' => 'bai_viet',
        'title' => $a['ten'],
        'uid' => 1,
        'status' => 1,
        'promote' => 0,
        'created' => \Drupal::time()->getRequestTime() - $k * 60,
        'path' => ['alias' => '/cam-nang/' . $a['slug']],
        'field_bv_anh' => ['target_id' => $file->id(), 'alt' => $a['ten']],
        'field_bv_tom_tat' => $a['tom_tat'],
        'field_bv_chu_de' => $topics[$a['chu_de']],
        'field_bv_noi_dung' => ['value' => $a['html'], 'format' => $format],
        'field_bv_loai' => $types,
      ])->save();
      $done[] = $a['slug'];
      $state->set('minhtriet.cam_nang', $done);
      $n++;
    }
    return $n;
  }

  /**
   * Bật giao diện và đặt trang chủ.
   */
  public function site(): void {
    $config = \Drupal::configFactory();
    $config->getEditable('system.site')->set('page.front', '/trang-chu')->save();
    $config->getEditable('system.date')->set('timezone.default', 'Asia/Ho_Chi_Minh')->save();
    if (\Drupal::service('extension.list.theme')->reset()->exists('minhtriet_theme')) {
      \Drupal::service('theme_installer')->install(['minhtriet_theme']);
      $config->getEditable('system.theme')->set('default', 'minhtriet_theme')->save();
      \Drupal::service('router.builder')->setRebuildNeeded();
    }
    else {
      \Drupal::messenger()->addWarning('Chưa thấy theme minhtriet_theme. Chép thư mục themes/custom/minhtriet_theme rồi vào Giao diện để bật và đặt làm mặc định.');
    }
  }

  /**
   * Mã tiếp theo dạng SP0001.
   */
  public static function nextCode(): string {
    $max = 0;
    foreach (\Drupal::database()->query("SELECT field_sp_ma_value FROM {node__field_sp_ma} WHERE field_sp_ma_value LIKE 'SP%'")->fetchCol() as $c) {
      if (preg_match('/^SP(\d{1,9})$/', $c, $m)) {
        $max = max($max, (int) $m[1]);
      }
    }
    return 'SP' . str_pad((string) ($max + 1), 4, '0', STR_PAD_LEFT);
  }

  /**
   * Tạo một mục phân loại, trả về id.
   */
  private function term(string $vid, string $name, int $weight, array $values = []): int {
    $found = \Drupal::entityQuery('taxonomy_term')->accessCheck(FALSE)->condition('vid', $vid)->condition('name', $name)->condition('parent', $values['parent'] ?? 0)->execute();
    if ($found) {
      return (int) reset($found);
    }
    $term = Term::create(['vid' => $vid, 'name' => $name, 'weight' => $weight] + $values);
    $term->save();
    return (int) $term->id();
  }

}
