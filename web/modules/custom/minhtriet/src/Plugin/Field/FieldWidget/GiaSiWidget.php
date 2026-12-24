<?php

namespace Drupal\minhtriet\Plugin\Field\FieldWidget;

use Drupal\Core\Field\Attribute\FieldWidget;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\WidgetBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Symfony\Component\Validator\ConstraintViolationInterface;

/**
 * Ba ô nhập trên một dòng: số lượng, giá, size.
 */
#[FieldWidget(
  id: 'minhtriet_gia_si',
  label: new TranslatableMarkup('Số lượng, giá, size'),
  field_types: ['minhtriet_gia_si'],
)]
class GiaSiWidget extends WidgetBase {

  /**
   * {@inheritdoc}
   */
  public function formElement(FieldItemListInterface $items, $delta, array $element, array &$form, FormStateInterface $form_state) {
    $item = $items[$delta];
    $element += ['#type' => 'container', '#attributes' => ['style' => 'display:flex;flex-wrap:wrap;gap:0 1rem;align-items:flex-end']];
    $element['qty'] = ['#type' => 'number', '#title' => 'Mua từ (số lượng)', '#min' => 2, '#max' => 9999, '#step' => 1, '#default_value' => $item->qty ?? NULL, '#placeholder' => '10'];
    $element['price'] = ['#type' => 'number', '#title' => 'Giá sỉ mỗi sản phẩm (đ)', '#min' => 1, '#step' => 1, '#default_value' => $item->price ?? NULL, '#placeholder' => '110000'];
    $element['size'] = ['#type' => 'textfield', '#title' => 'Size (nếu có)', '#size' => 14, '#maxlength' => 120, '#default_value' => $item->size ?? '', '#placeholder' => 'A4'];
    return $element;
  }

  /**
   * {@inheritdoc}
   */
  public function massageFormValues(array $values, array $form, FormStateInterface $form_state) {
    foreach ($values as &$v) {
      foreach (['qty', 'price'] as $k) {
        $v[$k] = ($v[$k] ?? '') === '' ? NULL : (int) $v[$k];
      }
      $v['size'] = trim((string) ($v['size'] ?? '')) ?: NULL;
    }
    return $values;
  }

  /**
   * {@inheritdoc}
   */
  public function errorElement(array $element, ConstraintViolationInterface $error, array $form, FormStateInterface $form_state) {
    $path = explode('.', $error->getPropertyPath());
    return $element[end($path)] ?? $element;
  }

}
