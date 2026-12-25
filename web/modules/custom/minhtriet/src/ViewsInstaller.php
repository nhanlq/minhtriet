<?php

namespace Drupal\minhtriet;

use Drupal\views\Entity\View;

/**
 * Tạo các view quản lý. View đã có thì giữ nguyên để không mất phần bạn đã sửa.
 */
class ViewsInstaller {

  /**
   * Tạo các view còn thiếu.
   */
  public function install(): void {
    \Drupal::service('views.views_data')->clear();
    foreach (['products', 'orders', 'terms', 'messages', 'articles'] as $m) {
      $v = $this->$m();
      if (!View::load($v['id'])) {
        View::create($v)->save();
      }
    }
  }

  /**
   * Khung chung của một view dạng bảng.
   */
  protected function view(string $id, string $label, string $table, string $base, string $perm, array $fields, array $filters, array $sort, array $pages): array {
    $columns = array_combine(array_keys($fields), array_keys($fields));
    $info = array_map(fn($f) => ['sortable' => empty($f['nosort']), 'default_sort_order' => 'asc', 'align' => '', 'separator' => '', 'empty_column' => FALSE, 'responsive' => ''], $fields);
    $w = 0;
    foreach ($fields as $k => &$f) {
      unset($f['nosort']);
      $f += ['id' => $k, 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'exclude' => FALSE];
    }
    foreach ($filters as $k => &$x) {
      $x += ['id' => $k, 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'group' => 1];
    }
    unset($f, $x);
    $display = [
      'default' => ['id' => 'default', 'display_title' => 'Default', 'display_plugin' => 'default', 'position' => $w++, 'display_options' => [
        'title' => $label,
        'access' => ['type' => 'perm', 'options' => ['perm' => $perm]],
        'cache' => ['type' => str_starts_with($table, 'minhtriet_') ? 'none' : 'tag', 'options' => []],
        'query' => ['type' => 'views_query', 'options' => []],
        'exposed_form' => ['type' => 'basic', 'options' => ['submit_button' => 'Lọc', 'reset_button' => TRUE, 'reset_button_label' => 'Xoá lọc', 'exposed_sorts_label' => 'Sắp xếp', 'expose_sort_order' => TRUE, 'sort_asc_label' => 'Tăng dần', 'sort_desc_label' => 'Giảm dần']],
        'pager' => ['type' => 'full', 'options' => ['items_per_page' => 50, 'offset' => 0, 'id' => 0, 'total_pages' => NULL, 'tags' => ['previous' => '‹ Trước', 'next' => 'Sau ›', 'first' => '« Đầu', 'last' => 'Cuối »'], 'expose' => ['items_per_page' => TRUE, 'items_per_page_label' => 'Số dòng mỗi trang', 'items_per_page_options' => '20, 50, 100, 200', 'items_per_page_options_all' => FALSE, 'items_per_page_options_all_label' => '- Tất cả -', 'offset' => FALSE, 'offset_label' => 'Offset'], 'quantity' => 9]],
        'style' => ['type' => 'table', 'options' => ['grouping' => [], 'row_class' => '', 'default_row_class' => TRUE, 'columns' => $columns, 'default' => '-1', 'info' => $info, 'override' => TRUE, 'sticky' => TRUE, 'summary' => '', 'empty_table' => TRUE, 'caption' => '', 'description' => '']],
        'row' => ['type' => 'fields'],
        'fields' => $fields,
        'filters' => $filters,
        'filter_groups' => ['operator' => 'AND', 'groups' => [1 => 'AND']],
        'sorts' => $sort,
        'header' => [
          'minhtriet_actions' => ['id' => 'minhtriet_actions', 'table' => 'views', 'field' => 'minhtriet_actions', 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'plugin_id' => 'minhtriet_actions', 'empty' => TRUE],
          'result' => ['id' => 'result', 'table' => 'views', 'field' => 'result', 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'plugin_id' => 'result', 'empty' => FALSE, 'content' => 'Có @total kết quả, đang xem @start - @end.'],
        ],
        'empty' => ['area_text_custom' => ['id' => 'area_text_custom', 'table' => 'views', 'field' => 'area_text_custom', 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'plugin_id' => 'text_custom', 'empty' => TRUE, 'content' => 'Không có kết quả phù hợp.', 'tokenize' => FALSE]],
        'relationships' => [],
        'arguments' => [],
        'footer' => [],
        'display_extenders' => [],
      ]],
    ];
    foreach ($pages as $i => $p) {
      $display['page_' . ($i + 1)] = ['id' => 'page_' . ($i + 1), 'display_title' => $p['title'] ?? $label, 'display_plugin' => 'page', 'position' => $w++, 'display_options' => $p + ['display_extenders' => []]];
    }
    return ['langcode' => 'en', 'status' => TRUE, 'id' => $id, 'label' => 'Minh Triết: ' . $label, 'module' => 'views', 'description' => 'Trang quản lý trong Minh Triet Dashboard.', 'tag' => 'minhtriet', 'base_table' => $table, 'base_field' => $base, 'display' => $display];
  }

  /**
   * Phần hiện ra cho người dùng của một bộ lọc.
   */
  protected function expose(string $id, string $label, array $extra = []): array {
    return ['exposed' => TRUE, 'expose' => $extra + ['operator_id' => $id . '_op', 'label' => $label, 'description' => '', 'use_operator' => FALSE, 'operator' => $id . '_op', 'operator_limit_selection' => FALSE, 'operator_list' => [], 'identifier' => $id, 'required' => FALSE, 'remember' => FALSE, 'multiple' => FALSE, 'remember_roles' => ['authenticated' => 'authenticated']], 'is_grouped' => FALSE];
  }

  /**
   * Ô tìm trong nhiều cột.
   */
  protected function search(string $label, string $placeholder, array $fields): array {
    return ['table' => 'views', 'field' => 'combine', 'plugin_id' => 'combine', 'operator' => 'allwords', 'value' => '', 'fields' => array_combine($fields, $fields)] + $this->expose('tim', $label, ['placeholder' => $placeholder]);
  }

  /**
   * Trang Sản phẩm.
   */
  protected function products(): array {
    $f = fn($name, $label, $formatter, $settings = [], $x = []) => $x + ['table' => 'node__' . $name, 'field' => $name, 'plugin_id' => 'field', 'label' => $label, 'type' => $formatter, 'settings' => $settings];
    $n = fn($name, $label, $formatter, $settings = []) => ['table' => 'node_field_data', 'field' => $name, 'plugin_id' => 'field', 'entity_type' => 'node', 'entity_field' => $name, 'label' => $label, 'type' => $formatter, 'settings' => $settings];
    $money = ['thousand_separator' => '.', 'prefix_suffix' => FALSE];
    $tax = fn($name, $vid, $label, $id, $tree = FALSE) => ['table' => 'node__' . $name, 'field' => $name . '_target_id', 'plugin_id' => 'taxonomy_index_tid', 'operator' => 'or', 'value' => [], 'vid' => $vid, 'type' => 'select', 'limit' => TRUE, 'hierarchy' => $tree, 'error_message' => TRUE, 'reduce_duplicates' => FALSE] + $this->expose($id, $label, ['reduce' => FALSE]);
    $bool = fn($t, $field, $id, $label) => ['table' => $t, 'field' => $field, 'plugin_id' => 'boolean', 'operator' => '=', 'value' => 'All'] + $this->expose($id, $label);
    return $this->view('mt_san_pham', 'Sản phẩm', 'node_field_data', 'nid', 'manage minhtriet products', [
      'node_bulk_form' => ['table' => 'node', 'field' => 'node_bulk_form', 'plugin_id' => 'node_bulk_form', 'entity_type' => 'node', 'label' => '', 'action_title' => 'Với các dòng đã chọn', 'include_exclude' => 'include', 'selected_actions' => ['node_publish_action', 'node_unpublish_action', 'node_delete_action'], 'nosort' => TRUE],
      'field_sp_anh' => $f('field_sp_anh', 'Ảnh', 'image', ['image_link' => '', 'image_style' => 'thumbnail', 'image_loading' => ['attribute' => 'lazy']], ['group_rows' => TRUE, 'delta_limit' => 1, 'delta_offset' => 0, 'delta_reversed' => FALSE, 'delta_first_last' => FALSE, 'multi_type' => 'separator', 'separator' => '', 'nosort' => TRUE]),
      'field_sp_ma' => $f('field_sp_ma', 'Mã SP', 'string', ['link_to_entity' => FALSE]),
      'title' => $n('title', 'Tên', 'string', ['link_to_entity' => TRUE]),
      'field_sp_danh_muc' => $f('field_sp_danh_muc', 'Danh mục', 'entity_reference_label', ['link' => FALSE], ['nosort' => TRUE]),
      'field_sp_thuong_hieu' => $f('field_sp_thuong_hieu', 'Thương hiệu', 'entity_reference_label', ['link' => FALSE], ['nosort' => TRUE]),
      'field_sp_gia' => $f('field_sp_gia', 'Giá bán', 'number_integer', $money, ['empty' => 'Liên hệ', 'hide_empty' => FALSE]),
      'field_sp_gia_si' => $f('field_sp_gia_si', 'Giá sỉ', 'minhtriet_gia_si', [], ['group_rows' => TRUE, 'delta_limit' => 0, 'multi_type' => 'separator', 'separator' => '<br>', 'nosort' => TRUE]),
      'status' => $n('status', 'Trạng thái', 'boolean', ['format' => 'custom', 'format_custom_true' => 'Đang bán', 'format_custom_false' => 'Đang ẩn']),
      'changed' => $n('changed', 'Cập nhật', 'timestamp', ['date_format' => 'custom', 'custom_date_format' => 'd/m/Y', 'timezone' => 'Asia/Ho_Chi_Minh', 'tooltip' => ['date_format' => '', 'custom_date_format' => ''], 'time_diff' => ['enabled' => FALSE, 'future_format' => '@interval hence', 'past_format' => '@interval ago', 'granularity' => 2, 'refresh' => 60]]),
      'operations' => ['table' => 'node', 'field' => 'operations', 'plugin_id' => 'entity_operations', 'entity_type' => 'node', 'label' => 'Thao tác', 'destination' => TRUE, 'nosort' => TRUE],
    ], [
      'tim' => $this->search('Tìm mã hoặc tên', 'SP0001, giấy A4...', ['field_sp_ma', 'title']),
      'danh_muc' => $tax('field_sp_danh_muc', 'danh_muc_sp', 'Danh mục', 'danh_muc'),
      'loai' => $tax('field_sp_loai', 'loai_sp', 'Loại sản phẩm', 'loai', TRUE),
      'thuong_hieu' => $tax('field_sp_thuong_hieu', 'thuong_hieu', 'Thương hiệu', 'thuong_hieu'),
      'gia' => ['table' => 'node__field_sp_gia', 'field' => 'field_sp_gia_value', 'plugin_id' => 'numeric', 'operator' => 'between', 'value' => ['min' => '', 'max' => '', 'value' => '']] + $this->expose('gia', 'Giá bán', ['min_placeholder' => 'Từ', 'max_placeholder' => 'Đến', 'placeholder' => '']),
      'hien_thi' => $bool('node_field_data', 'status', 'hien_thi', 'Đang bán') + ['entity_type' => 'node', 'entity_field' => 'status'],
      'ban_chay' => $bool('node__field_sp_ban_chay', 'field_sp_ban_chay_value', 'ban_chay', 'Bán chạy'),
      'type' => ['table' => 'node_field_data', 'field' => 'type', 'entity_type' => 'node', 'entity_field' => 'type', 'plugin_id' => 'bundle', 'operator' => 'in', 'value' => ['san_pham' => 'san_pham'], 'exposed' => FALSE],
    ], ['changed' => ['id' => 'changed', 'table' => 'node_field_data', 'field' => 'changed', 'plugin_id' => 'date', 'entity_type' => 'node', 'entity_field' => 'changed', 'order' => 'DESC', 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'granularity' => 'second']], [['path' => 'admin/minhtriet/san-pham']]);
  }

  /**
   * Trang Cẩm nang.
   */
  protected function articles(): array {
    $f = fn($name, $label, $formatter, $settings = []) => ['table' => 'node__' . $name, 'field' => $name, 'plugin_id' => 'field', 'label' => $label, 'type' => $formatter, 'settings' => $settings, 'nosort' => TRUE];
    $n = fn($name, $label, $formatter, $settings = []) => ['table' => 'node_field_data', 'field' => $name, 'plugin_id' => 'field', 'entity_type' => 'node', 'entity_field' => $name, 'label' => $label, 'type' => $formatter, 'settings' => $settings];
    $date = ['date_format' => 'custom', 'custom_date_format' => 'd/m/Y', 'timezone' => 'Asia/Ho_Chi_Minh', 'tooltip' => ['date_format' => '', 'custom_date_format' => ''], 'time_diff' => ['enabled' => FALSE, 'future_format' => '@interval hence', 'past_format' => '@interval ago', 'granularity' => 2, 'refresh' => 60]];
    return $this->view('mt_bai_viet', 'Cẩm nang', 'node_field_data', 'nid', 'manage minhtriet products', [
      'node_bulk_form' => ['table' => 'node', 'field' => 'node_bulk_form', 'plugin_id' => 'node_bulk_form', 'entity_type' => 'node', 'label' => '', 'action_title' => 'Với các dòng đã chọn', 'include_exclude' => 'include', 'selected_actions' => ['node_publish_action', 'node_unpublish_action', 'node_delete_action'], 'nosort' => TRUE],
      'field_bv_anh' => $f('field_bv_anh', 'Ảnh', 'image', ['image_link' => '', 'image_style' => 'thumbnail', 'image_loading' => ['attribute' => 'lazy']]),
      'title' => $n('title', 'Tên bài', 'string', ['link_to_entity' => TRUE]),
      'field_bv_chu_de' => $f('field_bv_chu_de', 'Chủ đề', 'entity_reference_label', ['link' => FALSE]),
      'status' => $n('status', 'Trạng thái', 'boolean', ['format' => 'custom', 'format_custom_true' => 'Đang hiện', 'format_custom_false' => 'Đang ẩn']),
      'created' => $n('created', 'Ngày đăng', 'timestamp', $date),
      'changed' => $n('changed', 'Cập nhật', 'timestamp', $date),
      'operations' => ['table' => 'node', 'field' => 'operations', 'plugin_id' => 'entity_operations', 'entity_type' => 'node', 'label' => 'Thao tác', 'destination' => TRUE, 'nosort' => TRUE],
    ], [
      'tim' => $this->search('Tìm bài', 'Giấy A4, bút chì...', ['title']),
      'danh_muc' => ['table' => 'node__field_bv_chu_de', 'field' => 'field_bv_chu_de_target_id', 'plugin_id' => 'taxonomy_index_tid', 'operator' => 'or', 'value' => [], 'vid' => 'chu_de_bv', 'type' => 'select', 'limit' => TRUE, 'hierarchy' => FALSE, 'error_message' => TRUE, 'reduce_duplicates' => FALSE] + $this->expose('danh_muc', 'Chủ đề', ['reduce' => FALSE]),
      'hien_thi' => ['table' => 'node_field_data', 'field' => 'status', 'plugin_id' => 'boolean', 'operator' => '=', 'value' => 'All', 'entity_type' => 'node', 'entity_field' => 'status'] + $this->expose('hien_thi', 'Đang hiện'),
      'type' => ['table' => 'node_field_data', 'field' => 'type', 'entity_type' => 'node', 'entity_field' => 'type', 'plugin_id' => 'bundle', 'operator' => 'in', 'value' => ['bai_viet' => 'bai_viet'], 'exposed' => FALSE],
    ], ['created' => ['id' => 'created', 'table' => 'node_field_data', 'field' => 'created', 'plugin_id' => 'date', 'entity_type' => 'node', 'entity_field' => 'created', 'order' => 'DESC', 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'granularity' => 'second']], [['path' => 'admin/minhtriet/cam-nang']]);
  }

  /**
   * Cột của bảng riêng.
   */
  protected function cell(string $table, string $name, string $label, array $x = []): array {
    return $x + ['table' => $table, 'field' => $name, 'plugin_id' => 'minhtriet_cell', 'label' => $label];
  }

  /**
   * Trang Đơn hàng.
   */
  protected function orders(): array {
    $t = 'minhtriet_order';
    $c = fn($n, $l, $x = []) => $this->cell($t, $n, $l, $x);
    $in = fn($n, $id, $l) => ['table' => $t, 'field' => $n, 'plugin_id' => 'in_operator', 'operator' => 'in', 'value' => []] + $this->expose($id, $l, ['reduce' => FALSE]);
    $day = fn($n, $id, $l) => ['table' => $t, 'field' => $n, 'plugin_id' => 'minhtriet_day', 'operator' => '=', 'value' => ''] + $this->expose($id, $l);
    return $this->view('mt_don_hang', 'Đơn hàng', $t, 'oid', 'manage minhtriet orders', [
      'bulk' => ['table' => $t, 'field' => 'bulk', 'plugin_id' => 'minhtriet_bulk', 'label' => '', 'nosort' => TRUE],
      'code' => $c('code', 'Mã đơn'),
      'created' => $c('created', 'Thời gian'),
      'name' => $c('name', 'Khách hàng'),
      'phone' => $c('phone', 'Điện thoại'),
      'address' => $c('address', 'Địa chỉ', ['nosort' => TRUE]),
      'items' => $c('items', 'Sản phẩm', ['nosort' => TRUE]),
      'total' => $c('total', 'Tổng tiền'),
      'status' => $c('status', 'Trạng thái'),
    ], [
      'tim' => $this->search('Tìm kiếm', 'Mã đơn, tên, số điện thoại, sản phẩm...', ['code', 'name', 'phone', 'address', 'items']),
      'trang_thai' => $in('status', 'trang_thai', 'Trạng thái'),
      'cach_nhan' => $in('receive', 'cach_nhan', 'Cách nhận'),
      'tu_ngay' => $day('created_from', 'tu_ngay', 'Từ ngày'),
      'den_ngay' => $day('created_to', 'den_ngay', 'Đến ngày'),
      'tien' => ['table' => $t, 'field' => 'total', 'plugin_id' => 'numeric', 'operator' => 'between', 'value' => ['min' => '', 'max' => '', 'value' => '']] + $this->expose('tien', 'Tổng tiền', ['min_placeholder' => 'Từ', 'max_placeholder' => 'Đến', 'placeholder' => '']),
    ], ['oid' => ['id' => 'oid', 'table' => $t, 'field' => 'oid', 'plugin_id' => 'standard', 'order' => 'DESC', 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '']], [['path' => 'admin/minhtriet/don-hang']]);
  }

  /**
   * Trang Lời nhắn.
   */
  protected function messages(): array {
    $t = 'minhtriet_message';
    $c = fn($n, $l, $x = []) => $this->cell($t, $n, $l, $x);
    $day = fn($n, $id, $l) => ['table' => $t, 'field' => $n, 'plugin_id' => 'minhtriet_day', 'operator' => '=', 'value' => ''] + $this->expose($id, $l);
    return $this->view('mt_loi_nhan', 'Liên hệ, báo giá sỉ', $t, 'mid', 'manage minhtriet orders', [
      'bulk' => ['table' => $t, 'field' => 'bulk', 'plugin_id' => 'minhtriet_bulk', 'label' => '', 'nosort' => TRUE],
      'created' => $c('created', 'Thời gian'),
      'name' => $c('name', 'Người gửi'),
      'phone' => $c('phone', 'Điện thoại'),
      'email' => $c('email', 'Email'),
      'topic' => $c('topic', 'Cần'),
      'body' => $c('body', 'Nội dung', ['nosort' => TRUE]),
      'handled' => $c('handled', 'Trạng thái'),
    ], [
      'tim' => $this->search('Tìm kiếm', 'Tên, số điện thoại, nội dung...', ['name', 'phone', 'email', 'topic', 'body']),
      'da_tra_loi' => ['table' => $t, 'field' => 'handled', 'plugin_id' => 'boolean', 'operator' => '=', 'value' => 'All'] + $this->expose('da_tra_loi', 'Đã trả lời'),
      'tu_ngay' => $day('created_from', 'tu_ngay', 'Từ ngày'),
      'den_ngay' => $day('created_to', 'den_ngay', 'Đến ngày'),
    ], ['mid' => ['id' => 'mid', 'table' => $t, 'field' => 'mid', 'plugin_id' => 'standard', 'order' => 'DESC', 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '']], [['path' => 'admin/minhtriet/loi-nhan']]);
  }

  /**
   * Trang Danh mục, Loại sản phẩm, Thương hiệu.
   */
  protected function terms(): array {
    $tt = 'taxonomy_term_field_data';
    $b = fn($n, $l, $type, $s = []) => ['table' => $tt, 'field' => $n, 'plugin_id' => $n === 'name' ? 'term_name' : 'field', 'entity_type' => 'taxonomy_term', 'entity_field' => $n, 'label' => $l, 'type' => $type, 'settings' => $s];
    $f = fn($n, $l, $type, $s = [], $x = []) => $x + ['table' => 'taxonomy_term__' . $n, 'field' => $n, 'plugin_id' => 'field', 'label' => $l, 'type' => $type, 'settings' => $s];
    $status = $b('status', 'Trạng thái', 'boolean', ['format' => 'custom', 'format_custom_true' => 'Đang hiện', 'format_custom_false' => 'Đang ẩn']);
    $name = $b('name', 'Tên', 'string', ['link_to_entity' => FALSE]);
    $count = ['table' => $tt, 'field' => 'minhtriet_count', 'plugin_id' => 'minhtriet_term_count', 'label' => 'Số sản phẩm', 'nosort' => TRUE];
    $ops = ['table' => 'taxonomy_term_data', 'field' => 'operations', 'plugin_id' => 'entity_operations', 'entity_type' => 'taxonomy_term', 'label' => 'Thao tác', 'destination' => TRUE, 'nosort' => TRUE];
    $filters = fn($vid) => [
      'tim' => ['id' => 'tim', 'table' => $tt, 'field' => 'name', 'plugin_id' => 'string', 'entity_type' => 'taxonomy_term', 'entity_field' => 'name', 'operator' => 'contains', 'value' => '', 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'group' => 1] + $this->expose('tim', 'Tìm tên', ['placeholder' => '']),
      'hien_thi' => ['id' => 'hien_thi', 'table' => $tt, 'field' => 'status', 'plugin_id' => 'boolean', 'entity_type' => 'taxonomy_term', 'entity_field' => 'status', 'operator' => '=', 'value' => 'All', 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'group' => 1] + $this->expose('hien_thi', 'Đang hiện'),
      'vid' => ['id' => 'vid', 'table' => $tt, 'field' => 'vid', 'plugin_id' => 'bundle', 'entity_type' => 'taxonomy_term', 'entity_field' => 'vid', 'operator' => 'in', 'value' => [$vid => $vid], 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'group' => 1, 'exposed' => FALSE],
    ];
    $yes = ['format' => 'custom', 'format_custom_true' => 'Có', 'format_custom_false' => 'Không'];
    $v = $this->view('mt_danh_muc', 'Danh mục', $tt, 'tid', 'manage minhtriet products', [
      'field_dm_anh' => $f('field_dm_anh', 'Ảnh', 'image', ['image_link' => '', 'image_style' => 'thumbnail', 'image_loading' => ['attribute' => 'lazy']], ['nosort' => TRUE]),
      'name' => $name,
      'field_dm_ma' => $f('field_dm_ma', 'Mã đường dẫn', 'string', ['link_to_entity' => FALSE]),
      'field_dm_menu' => $f('field_dm_menu', 'Trên menu', 'boolean', $yes),
      'minhtriet_count' => $count,
      'status' => $status,
      'operations' => $ops,
    ], $filters('danh_muc_sp'), ['weight' => ['id' => 'weight', 'table' => $tt, 'field' => 'weight', 'plugin_id' => 'standard', 'entity_type' => 'taxonomy_term', 'entity_field' => 'weight', 'order' => 'ASC', 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '']], [['path' => 'admin/minhtriet/danh-muc']]);
    $more = [
      'page_2' => ['loai-san-pham', 'Loại sản phẩm', 'loai_sp', ['name' => $name, 'field_loai_dm' => $f('field_loai_dm', 'Hiện trong menu', 'entity_reference_label', ['link' => FALSE], ['nosort' => TRUE]), 'minhtriet_count' => $count, 'status' => $status, 'operations' => $ops]],
      'page_3' => ['thuong-hieu', 'Thương hiệu', 'thuong_hieu', ['name' => $name, 'minhtriet_count' => $count, 'status' => $status, 'operations' => $ops]],
    ];
    $i = 2;
    foreach ($more as $k => [$path, $title, $vid, $fields]) {
      $style = $v['display']['default']['display_options']['style'];
      $style['options']['columns'] = array_combine(array_keys($fields), array_keys($fields));
      $style['options']['info'] = array_map(fn($x) => ['sortable' => empty($x['nosort']), 'default_sort_order' => 'asc', 'align' => '', 'separator' => '', 'empty_column' => FALSE, 'responsive' => ''], $fields);
      foreach ($fields as $id => &$x) {
        unset($x['nosort']);
        $x += ['id' => $id, 'relationship' => 'none', 'group_type' => 'group', 'admin_label' => '', 'exclude' => FALSE];
      }
      unset($x);
      $v['display'][$k] = ['id' => $k, 'display_title' => $title, 'display_plugin' => 'page', 'position' => $i++, 'display_options' => [
        'title' => $title,
        'path' => 'admin/minhtriet/' . $path,
        'fields' => $fields,
        'filters' => $filters($vid),
        'style' => $style,
        'row' => ['type' => 'fields'],
        'filter_groups' => ['operator' => 'AND', 'groups' => [1 => 'AND']],
        'defaults' => ['title' => FALSE, 'fields' => FALSE, 'filters' => FALSE, 'filter_groups' => FALSE, 'style' => FALSE, 'row' => FALSE],
        'display_extenders' => [],
      ]];
    }
    return $v;
  }

}
