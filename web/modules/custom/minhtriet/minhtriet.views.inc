<?php

/**
 * @file
 * Khai báo đơn hàng và lời nhắn cho Views.
 */

/**
 * Implements hook_views_data().
 */
function minhtriet_views_data() {
  $cell = fn($title, $cell = '', $sort = TRUE) => ['title' => $title, 'help' => $title, 'field' => ['id' => 'minhtriet_cell', 'cell' => $cell, 'click sortable' => $sort]] + ($sort ? ['sort' => ['id' => 'standard']] : []);
  $text = ['filter' => ['id' => 'string']];
  $day = fn($title, $bound) => ['title' => $title, 'help' => $title, 'filter' => ['id' => 'minhtriet_day', 'real field' => 'created', 'bound' => $bound]];
  $bulk = fn($key) => ['title' => 'Chọn nhiều dòng', 'help' => 'Đổi trạng thái nhiều dòng một lần.', 'field' => ['id' => 'minhtriet_bulk', 'real field' => $key]];

  $o = ['table' => ['group' => 'Đơn hàng', 'base' => ['field' => 'oid', 'title' => 'Đơn hàng', 'help' => 'Đơn đặt hàng online.']]];
  $o['oid'] = ['title' => 'Số thứ tự', 'help' => 'Khoá chính', 'field' => ['id' => 'numeric'], 'sort' => ['id' => 'standard'], 'filter' => ['id' => 'numeric']];
  $o['code'] = $cell('Mã đơn', 'order') + $text;
  $o['created'] = $cell('Thời gian', 'date');
  $o['name'] = $cell('Khách hàng') + $text;
  $o['phone'] = $cell('Điện thoại') + $text;
  $o['email'] = $cell('Email') + $text;
  $o['address'] = $cell('Địa chỉ', '', FALSE) + $text;
  $o['payment'] = $cell('Thanh toán') + $text;
  $o['note'] = $cell('Ghi chú', '', FALSE);
  $o['items'] = $cell('Sản phẩm', 'items', FALSE);
  $o['total'] = $cell('Tổng tiền', 'money') + ['filter' => ['id' => 'numeric']];
  $o['status'] = $cell('Trạng thái', 'status') + ['filter' => ['id' => 'in_operator', 'options callback' => 'minhtriet_order_status_options']];
  $o['receive'] = $cell('Cách nhận', 'receive') + ['filter' => ['id' => 'in_operator', 'options callback' => 'minhtriet_order_receive_options']];
  $o['created_from'] = $day('Từ ngày', 'from');
  $o['created_to'] = $day('Đến ngày', 'to');
  $o['bulk'] = $bulk('oid');

  $m = ['table' => ['group' => 'Lời nhắn', 'base' => ['field' => 'mid', 'title' => 'Lời nhắn', 'help' => 'Tin gửi từ form liên hệ.']]];
  $m['mid'] = ['title' => 'Số thứ tự', 'help' => 'Khoá chính', 'field' => ['id' => 'numeric'], 'sort' => ['id' => 'standard']];
  $m['created'] = $cell('Thời gian', 'date');
  $m['name'] = $cell('Người gửi') + $text;
  $m['phone'] = $cell('Điện thoại') + $text;
  $m['email'] = $cell('Email') + $text;
  $m['topic'] = $cell('Cần') + $text;
  $m['body'] = $cell('Nội dung', '', FALSE) + $text;
  $m['handled'] = $cell('Trạng thái', 'handled') + ['filter' => ['id' => 'boolean', 'label' => 'Đã trả lời', 'type' => 'yes-no']];
  $m['created_from'] = $day('Từ ngày', 'from');
  $m['created_to'] = $day('Đến ngày', 'to');
  $m['bulk'] = $bulk('mid');

  return [
    'minhtriet_order' => $o,
    'minhtriet_message' => $m,
    'views' => ['minhtriet_actions' => ['title' => 'Nút quản lý Minh Triết', 'help' => 'Nút thêm, nhập, xuất.', 'area' => ['id' => 'minhtriet_actions']]],
  ];
}

/**
 * Implements hook_views_data_alter().
 */
function minhtriet_views_data_alter(array &$data) {
  $data['taxonomy_term_field_data']['minhtriet_count'] = ['title' => 'Số sản phẩm', 'help' => 'Số sản phẩm Minh Triết dùng mục này.', 'field' => ['id' => 'minhtriet_term_count']];
}
