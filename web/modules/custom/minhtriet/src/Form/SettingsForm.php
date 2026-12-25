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
    'google_tag_manager' => ['Mã Google Tag Manager', 'textfield', 'Dạng GTM-XXXXXXX. Dán cả đoạn mã Google đưa cũng được. Bỏ trống để tắt.', FALSE],
    'google_analytics' => ['Mã đo lường Google Analytics', 'textfield', 'Dạng G-XXXXXXXXXX. Dán cả đoạn mã Google đưa cũng được. Bỏ trống được nếu Tag Manager đã có Google Analytics. Không đếm lượt xem của người quản trị.', FALSE],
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
      $form[$k] = ['#type' => $type, '#title' => $title, '#description' => $help, '#required' => $required, '#default_value' => $this->config('minhtriet.settings')->get($k), '#maxlength' => in_array($k, ['google_tag_manager', 'google_analytics', 'google_verify']) ? 2000 : 250];
    }
    $form['tet_box'] = ['#type' => 'details', '#title' => 'Giao diện Tết', '#open' => TRUE, '#weight' => -10];
    $form['tet_box']['tet'] = ['#type' => 'checkbox', '#title' => 'Bật nhánh mai và banner Tết', '#default_value' => (bool) $this->config('minhtriet.settings')->get('tet')];
    $form['tet_box']['tet_end'] = ['#type' => 'date', '#title' => 'Tự tắt sau ngày', '#description' => 'Hết ngày này giao diện trở lại bình thường. Bỏ trống nếu muốn tự tắt bằng tay.', '#default_value' => $this->config('minhtriet.settings')->get('tet_end')];
    $form['tet_box']['tet_qua'] = ['#type' => 'textfield', '#title' => 'Dòng khuyến mãi', '#description' => 'Chữ lớn trên banner.', '#maxlength' => 60, '#default_value' => $this->config('minhtriet.settings')->get('tet_qua')];
    $form['tet_box']['tet_dieu_kien'] = ['#type' => 'textfield', '#title' => 'Điều kiện', '#maxlength' => 90, '#default_value' => $this->config('minhtriet.settings')->get('tet_dieu_kien')];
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
    $gtm = trim((string) $form_state->getValue('google_tag_manager'));
    if ($gtm !== '') {
      if (preg_match('/\bGTM-[A-Z0-9]{4,12}\b/i', $gtm, $m)) {
        $form_state->setValue('google_tag_manager', strtoupper($m[0]));
      }
      else {
        $form_state->setErrorByName('google_tag_manager', 'Mã Google Tag Manager phải có dạng GTM-XXXXXXX.');
      }
    }
    $ga = trim((string) $form_state->getValue('google_analytics'));
    if ($ga !== '') {
      if (preg_match('/\bG-[A-Z0-9]{6,14}\b/i', $ga, $m)) {
        $form_state->setValue('google_analytics', strtoupper($m[0]));
      }
      else {
        $form_state->setErrorByName('google_analytics', 'Mã Google Analytics phải có dạng G-XXXXXXXXXX.');
      }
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
    $c->set('tet', (bool) $form_state->getValue('tet'));
    foreach (['tet_end', 'tet_qua', 'tet_dieu_kien'] as $k) {
      $c->set($k, trim((string) $form_state->getValue($k)));
    }
    $c->save();
    parent::submitForm($form, $form_state);
  }

}
