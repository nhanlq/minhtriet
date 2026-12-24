<?php

namespace Drupal\minhtriet\Plugin\views\field;

use Drupal\Core\Url;
use Drupal\views\Attribute\ViewsField;
use Drupal\views\Plugin\views\field\FieldPluginBase;
use Drupal\views\ResultRow;

/**
 * Số sản phẩm của một danh mục, loại hoặc thương hiệu.
 */
#[ViewsField('minhtriet_term_count')]
class TermCount extends FieldPluginBase {

  const MAP = ['danh_muc_sp' => 'danh_muc', 'loai_sp' => 'loai', 'thuong_hieu' => 'thuong_hieu'];

  /**
   * Số lượng đã đếm.
   */
  protected array $counts = [];

  /**
   * {@inheritdoc}
   */
  public function query() {}

  /**
   * {@inheritdoc}
   */
  public function clickSortable() {
    return FALSE;
  }

  /**
   * {@inheritdoc}
   */
  public function render(ResultRow $values) {
    $term = $values->_entity;
    $key = self::MAP[$term->bundle()] ?? NULL;
    if (!$key) {
      return '';
    }
    if (!isset($this->counts[$key])) {
      $f = 'field_sp_' . $key;
      $this->counts[$key] = \Drupal::database()->query("SELECT {$f}_target_id, COUNT(DISTINCT entity_id) FROM {node__$f} GROUP BY {$f}_target_id")->fetchAllKeyed();
    }
    $n = (int) ($this->counts[$key][$term->id()] ?? 0);
    return $n ? ['#type' => 'link', '#title' => (string) $n, '#url' => Url::fromUserInput('/admin/minhtriet/san-pham', ['query' => [$key => $term->id()]])] : '0';
  }

}
