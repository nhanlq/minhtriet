<?php

namespace Drupal\minhtriet\Plugin\views\filter;

use Drupal\Core\Form\FormStateInterface;
use Drupal\views\Attribute\ViewsFilter;
use Drupal\views\Plugin\views\filter\FilterPluginBase;

/**
 * Lọc theo ngày bằng ô chọn lịch, tính theo giờ Việt Nam.
 */
#[ViewsFilter('minhtriet_day')]
class Day extends FilterPluginBase {

  /**
   * {@inheritdoc}
   */
  protected $alwaysMultiple = TRUE;

  /**
   * {@inheritdoc}
   */
  protected function valueForm(&$form, FormStateInterface $form_state) {
    $form['value'] = ['#type' => 'date', '#title' => 'Ngày', '#default_value' => is_string($this->value) ? $this->value : ''];
  }

  /**
   * {@inheritdoc}
   */
  public function adminSummary() {
    return $this->isExposed() ? 'exposed' : (string) $this->value;
  }

  /**
   * {@inheritdoc}
   */
  public function query() {
    $v = is_array($this->value) ? reset($this->value) : $this->value;
    if (!is_string($v) || !($d = \DateTime::createFromFormat('!Y-m-d', $v, new \DateTimeZone('Asia/Ho_Chi_Minh')))) {
      return;
    }
    $this->ensureMyTable();
    $to = ($this->definition['bound'] ?? 'from') === 'to';
    if ($to) {
      $d->modify('+1 day');
    }
    $this->query->addWhere($this->options['group'], "$this->tableAlias.$this->realField", $d->getTimestamp(), $to ? '<' : '>=');
  }

}
