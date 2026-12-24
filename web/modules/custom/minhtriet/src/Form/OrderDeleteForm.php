<?php

namespace Drupal\minhtriet\Form;

use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;

/**
 * Xác nhận xoá đơn.
 */
class OrderDeleteForm extends ConfirmFormBase {

  /**
   * Mã đơn cần xoá.
   */
  protected int $oid = 0;

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'minhtriet_order_delete';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $oid = NULL) {
    $this->oid = (int) $oid;
    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function getQuestion() {
    return 'Xoá đơn hàng này?';
  }

  /**
   * {@inheritdoc}
   */
  public function getDescription() {
    return 'Đơn đã xoá không lấy lại được.';
  }

  /**
   * {@inheritdoc}
   */
  public function getConfirmText() {
    return 'Xoá đơn';
  }

  /**
   * {@inheritdoc}
   */
  public function getCancelText() {
    return 'Quay lại';
  }

  /**
   * {@inheritdoc}
   */
  public function getCancelUrl() {
    return Url::fromRoute('minhtriet.admin_order', ['oid' => $this->oid]);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    \Drupal::database()->delete('minhtriet_order')->condition('oid', $this->oid)->execute();
    $this->messenger()->addStatus('Đã xoá đơn hàng.');
    $form_state->setRedirect('view.mt_don_hang.page_1');
  }

}
