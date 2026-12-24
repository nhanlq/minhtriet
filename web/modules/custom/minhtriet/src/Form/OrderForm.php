<?php

namespace Drupal\minhtriet\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\minhtriet\Catalog;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Chi tiết đơn và đổi trạng thái.
 */
class OrderForm extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'minhtriet_order_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $oid = NULL) {
    $o = \Drupal::database()->select('minhtriet_order', 'o')->fields('o')->condition('oid', $oid)->execute()->fetchObject();
    if (!$o) {
      throw new NotFoundHttpException();
    }
    $form['#title'] = 'Đơn hàng ' . $o->code;
    $form['oid'] = ['#type' => 'value', '#value' => $o->oid];
    $info = [
      'Thời gian' => Catalog::date((int) $o->created),
      'Khách hàng' => $o->name,
      'Điện thoại' => $o->phone,
      'Email' => $o->email,
      'Cách nhận' => $o->receive === 'ship' ? 'Giao tận nơi' : 'Nhận tại cửa hàng',
      'Địa chỉ' => $o->address,
      'Thanh toán' => $o->payment,
      'Xuất hóa đơn' => $o->invoice,
      'Ghi chú' => $o->note,
    ];
    $rows = [];
    foreach (array_filter($info) as $k => $v) {
      $rows[] = [['data' => $k, 'header' => TRUE], $v];
    }
    $form['info'] = ['#type' => 'table', '#rows' => $rows];
    $rows = array_map(fn($i) => [$i['ma'] ?? '', $i['name'], Catalog::vnd($i['unit']) . (isset($i['retail']) ? ' (giá sỉ, giá lẻ ' . Catalog::vnd($i['retail']) . ')' : ''), $i['q'], Catalog::vnd($i['sum'])], json_decode($o->items, TRUE) ?: []);
    $rows[] = [['data' => 'Tổng tiền hàng', 'colspan' => 4, 'header' => TRUE], ['data' => Catalog::vnd((int) $o->total), 'header' => TRUE]];
    $form['items'] = ['#type' => 'table', '#header' => ['Mã', 'Sản phẩm', 'Đơn giá', 'Số lượng', 'Thành tiền'], '#rows' => $rows];
    $form['status'] = ['#type' => 'select', '#title' => 'Trạng thái', '#options' => Catalog::STATUS, '#default_value' => $o->status];
    $form['actions'] = ['#type' => 'actions'];
    $form['actions']['submit'] = ['#type' => 'submit', '#value' => 'Lưu trạng thái', '#button_type' => 'primary'];
    $form['actions']['delete'] = ['#type' => 'link', '#title' => 'Xoá đơn', '#url' => Url::fromRoute('minhtriet.admin_order_delete', ['oid' => $o->oid]), '#attributes' => ['class' => ['button', 'button--danger']]];
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    \Drupal::database()->update('minhtriet_order')->fields(['status' => $form_state->getValue('status')])->condition('oid', $form_state->getValue('oid'))->execute();
    $this->messenger()->addStatus('Đã lưu trạng thái đơn hàng.');
    $form_state->setRedirect('view.mt_don_hang.page_1');
  }

}
