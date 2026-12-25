<?php

namespace Drupal\minhtriet\Plugin\views\area;

use Drupal\Core\Url;
use Drupal\minhtriet\Catalog;
use Drupal\views\Attribute\ViewsArea;
use Drupal\views\Plugin\views\area\AreaPluginBase;

/**
 * Nút thêm, xuất file và lối tắt ở đầu trang quản lý.
 */
#[ViewsArea('minhtriet_actions')]
class Actions extends AreaPluginBase {

  /**
   * {@inheritdoc}
   */
  public function render($empty = FALSE) {
    $q = array_diff_key(\Drupal::request()->query->all(), ['page' => 1, 'ajax_form' => 1, '_wrapper_format' => 1]);
    $here = ['destination' => Url::fromRoute('<current>')->toString()];
    $page = fn($p, $x = []) => Url::fromUserInput('/admin/minhtriet/' . $p, ['query' => $x]);
    $buttons = [];
    $tabs = [];
    switch ($this->view->id()) {
      case 'mt_san_pham':
        $buttons = [
          ['Thêm sản phẩm', Url::fromUserInput('/node/add/san_pham', ['query' => $here]), TRUE],
          ['Nhập từ file', $page('nhap-xuat')],
          ['Xuất CSV theo bộ lọc', Url::fromRoute('minhtriet.export_products', [], ['query' => $q])],
        ];
        break;

      case 'mt_bai_viet':
        $buttons = [
          ['Viết bài mới', Url::fromUserInput('/node/add/bai_viet', ['query' => $here]), TRUE],
          ['Chủ đề', Url::fromRoute('entity.taxonomy_vocabulary.overview_form', ['taxonomy_vocabulary' => 'chu_de_bv'])],
          ['Xem trang Cẩm nang', Url::fromRoute('minhtriet.guides')],
        ];
        break;

      case 'mt_don_hang':
        $buttons[] = ['Xuất CSV theo bộ lọc', Url::fromRoute('minhtriet.export_orders', [], ['query' => $q])];
        $n = \Drupal::database()->query('SELECT status, COUNT(*) FROM {minhtriet_order} GROUP BY status')->fetchAllKeyed();
        $tabs[] = ['Tất cả (' . array_sum($n) . ')', $page('don-hang'), !isset(Catalog::STATUS[$q['trang_thai'] ?? ''])];
        foreach (Catalog::STATUS as $k => $label) {
          $tabs[] = [$label . ' (' . ($n[$k] ?? 0) . ')', $page('don-hang', ['trang_thai' => $k]), ($q['trang_thai'] ?? '') === $k];
        }
        break;

      case 'mt_danh_muc':
        $d = ['page_1' => ['danh-muc', 'danh_muc_sp', 'Danh mục'], 'page_2' => ['loai-san-pham', 'loai_sp', 'Loại sản phẩm'], 'page_3' => ['thuong-hieu', 'thuong_hieu', 'Thương hiệu']];
        $now = $d[$this->view->current_display] ?? $d['page_1'];
        $buttons = [
          ['Thêm ' . mb_strtolower($now[2]), Url::fromRoute('entity.taxonomy_term.add_form', ['taxonomy_vocabulary' => $now[1]], ['query' => $here]), TRUE],
          ['Kéo thả sắp xếp', Url::fromRoute('entity.taxonomy_vocabulary.overview_form', ['taxonomy_vocabulary' => $now[1]])],
        ];
        foreach ($d as $x) {
          $tabs[] = [$x[2], $page($x[0]), $x === $now];
        }
        break;
    }
    $link = fn($b, $class) => ['#type' => 'link', '#title' => $b[0], '#url' => $b[1], '#access' => $b[1]->access(), '#attributes' => ['class' => $class]];
    return [
      '#attached' => ['library' => ['minhtriet/admin']],
      '#cache' => ['max-age' => 0],
      'tabs' => ['#type' => 'container', '#attributes' => ['class' => ['mt-tabs']], '#access' => (bool) $tabs] + array_map(fn($t) => $link($t, $t[2] ? ['is-active'] : []), $tabs),
      'buttons' => ['#type' => 'container', '#attributes' => ['class' => ['mt-buttons']], '#access' => (bool) $buttons] + array_map(fn($b) => $link($b, array_filter(['button', !empty($b[2]) ? 'button--primary' : ''])), $buttons),
    ];
  }

}
