<?php

namespace Drupal\minhtriet\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\minhtriet\Catalog;

/**
 * Danh sách lời nhắn.
 */
class MessagesForm extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'minhtriet_messages';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $q = \Drupal::database()->select('minhtriet_message', 'm')->extend('Drupal\Core\Database\Query\PagerSelectExtender')->limit(30);
    $options = [];
    foreach ($q->fields('m')->orderBy('mid', 'DESC')->execute() as $m) {
      $options[$m->mid] = [
        'time' => Catalog::date((int) $m->created),
        'who' => trim($m->name . ' - ' . $m->phone . ' ' . $m->email),
        'topic' => $m->topic,
        'body' => $m->body,
        'handled' => $m->handled ? 'Đã trả lời' : 'Mới',
      ];
    }
    $form['list'] = ['#type' => 'tableselect', '#header' => ['time' => 'Thời gian', 'who' => 'Người gửi', 'topic' => 'Cần', 'body' => 'Nội dung', 'handled' => 'Trạng thái'], '#options' => $options, '#empty' => 'Chưa có lời nhắn.'];
    $form['pager'] = ['#type' => 'pager'];
    $form['actions'] = ['#type' => 'actions'];
    $form['actions']['submit'] = ['#type' => 'submit', '#value' => 'Đánh dấu đã trả lời', '#button_type' => 'primary'];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    if ($ids = array_filter($form_state->getValue('list') ?: [])) {
      \Drupal::database()->update('minhtriet_message')->fields(['handled' => 1])->condition('mid', $ids, 'IN')->execute();
      $this->messenger()->addStatus('Đã đánh dấu.');
    }
  }

}
