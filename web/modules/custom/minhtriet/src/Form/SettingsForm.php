<?php

namespace Drupal\minhtriet\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Thông tin cửa hàng.
 */
class SettingsForm extends ConfigFormBase {

  const FIELDS = [
    'phone' => ['Số điện thoại', 'tel', 'Chỉ nhập chữ số.', TRUE],
    'zalo' => ['Số Zalo nhận đơn', 'tel', 'Nút Zalo và mã QR trên mọi trang tự đổi theo số này.', TRUE],
    'email' => ['Email hiện trên website', 'email', '', TRUE],
    'address' => ['Địa chỉ', 'textfield', 'Dùng cho cả bản đồ.', TRUE],
    'hours' => ['Giờ mở cửa', 'textfield', '', FALSE],
    'facebook' => ['Link Facebook', 'url', 'Bỏ trống để ẩn biểu tượng.', FALSE],
    'youtube' => ['Link YouTube', 'url', 'Bỏ trống để ẩn biểu tượng.', FALSE],
    'google_verify' => ['Mã xác minh Google Search Console', 'textfield', 'Dán cả thẻ meta hoặc chỉ phần mã trong content="...".', FALSE],
    'notify_email' => ['Email nhận thông báo đơn mới', 'email', 'Bỏ trống nếu không cần. Máy chủ phải gửi được email.', FALSE],
  ];

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'minhtriet_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['minhtriet.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    foreach (self::FIELDS as $k => [$title, $type, $help, $required]) {
      $form[$k] = ['#type' => $type, '#title' => $title, '#description' => $help, '#required' => $required, '#default_value' => $this->config('minhtriet.settings')->get($k), '#maxlength' => 250];
    }
    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    foreach (['phone', 'zalo'] as $k) {
      $v = preg_replace('/\D/', '', $form_state->getValue($k));
      if (!preg_match('/^\d{8,12}$/', $v)) {
        $form_state->setErrorByName($k, 'Số điện thoại chưa đúng.');
      }
      $form_state->setValue($k, $v);
    }
    parent::validateForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $c = $this->config('minhtriet.settings');
    foreach (array_keys(self::FIELDS) as $k) {
      $c->set($k, trim((string) $form_state->getValue($k)));
    }
    // Khách dán cả thẻ thì chỉ giữ phần mã.
    $code = (string) $c->get('google_verify');
    $c->set('google_verify', preg_match('/content=["\']([^"\']+)/', $code, $m) ? $m[1] : preg_replace('/[^\w-]/', '', $code));
    $c->save();
    parent::submitForm($form, $form_state);
  }

}
