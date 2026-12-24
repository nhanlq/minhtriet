<?php

namespace Drupal\minhtriet\Plugin\views\field;

use Drupal\Core\Form\FormStateInterface;
use Drupal\minhtriet\Catalog;
use Drupal\views\Attribute\ViewsField;
use Drupal\views\Plugin\views\field\FieldPluginBase;
use Drupal\views\Plugin\views\field\UncacheableFieldHandlerTrait;
use Drupal\views\ResultRow;

/**
 * Ô chọn nhiều dòng để đổi trạng thái đơn hàng hoặc lời nhắn.
 */
#[ViewsField('minhtriet_bulk')]
class Bulk extends FieldPluginBase {

  use UncacheableFieldHandlerTrait;

  /**
   * {@inheritdoc}
   */
  public function getValue(ResultRow $row, $field = NULL) {
    return '<!--form-item-' . $this->options['id'] . '--' . $row->index . '-->';
  }

  /**
   * {@inheritdoc}
   */
  public function clickSortable() {
    return FALSE;
  }

  /**
   * {@inheritdoc}
   */
  public function label() {
    return '';
  }

  /**
   * Có phải bảng đơn hàng.
   */
  protected function isOrder(): bool {
    return $this->table === 'minhtriet_order';
  }

  /**
   * Khoá chính của một dòng kết quả.
   */
  protected function key(ResultRow $row): int {
    return (int) $row->{$this->isOrder() ? 'oid' : 'mid'};
  }

  /**
   * Form bao quanh bảng.
   */
  public function viewsForm(array &$form, FormStateInterface $form_state) {
    $form['#cache']['max-age'] = 0;
    if (!$this->view->result) {
      unset($form['actions']);
      return;
    }
    $id = $this->options['id'];
    $form[$id]['#tree'] = TRUE;
    foreach ($this->view->result as $i => $row) {
      $form[$id][$i] = ['#type' => 'checkbox', '#title' => 'Chọn dòng này', '#title_display' => 'invisible', '#return_value' => $this->key($row), '#default_value' => 0];
    }
    $options = $this->isOrder() ? array_map(fn($x) => 'Đổi trạng thái: ' . $x, Catalog::STATUS) : ['1' => 'Đánh dấu đã trả lời', '0' => 'Đánh dấu chưa trả lời', 'xoa' => 'Xoá lời nhắn'];
    $form['header'] = ['#type' => 'container', '#weight' => -100, '#attributes' => ['class' => ['mt-bulk']]];
    $form['header']['mt_action'] = ['#type' => 'select', '#title' => 'Với các dòng đã chọn', '#options' => $options, '#empty_option' => '- Chọn việc cần làm -'];
    $form['header']['submit'] = ['#type' => 'submit', '#value' => 'Thực hiện'];
    unset($form['actions']);
  }

  /**
   * Kiểm tra trước khi thực hiện.
   */
  public function viewsFormValidate(array &$form, FormStateInterface $form_state) {
    if ((string) $form_state->getValue('mt_action') === '') {
      $form_state->setErrorByName('mt_action', 'Hãy chọn việc cần làm.');
    }
    if (!array_filter($form_state->getValue($this->options['id']) ?: [])) {
      $form_state->setErrorByName('', 'Chưa chọn dòng nào.');
    }
  }

  /**
   * Thực hiện với các dòng đã chọn.
   */
  public function viewsFormSubmit(array &$form, FormStateInterface $form_state) {
    if ($form_state->get('step') !== 'views_form_views_form' || !\Drupal::currentUser()->hasPermission('manage minhtriet orders')) {
      return;
    }
    $ids = array_map('intval', array_values(array_filter($form_state->getValue($this->options['id']) ?: [])));
    $action = (string) $form_state->getValue('mt_action');
    $db = \Drupal::database();
    if ($this->isOrder()) {
      $db->update('minhtriet_order')->fields(['status' => $action])->condition('oid', $ids, 'IN')->execute();
      $text = 'Đã đổi ' . count($ids) . ' đơn sang "' . Catalog::STATUS[$action] . '".';
    }
    elseif ($action === 'xoa') {
      $db->delete('minhtriet_message')->condition('mid', $ids, 'IN')->execute();
      $text = 'Đã xoá ' . count($ids) . ' lời nhắn.';
    }
    else {
      $db->update('minhtriet_message')->fields(['handled' => (int) $action])->condition('mid', $ids, 'IN')->execute();
      $text = 'Đã cập nhật ' . count($ids) . ' lời nhắn.';
    }
    \Drupal::messenger()->addStatus($text);
  }

}
