<?php

namespace Drupal\minhtriet\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\minhtriet\Catalog;

/**
 * Hiện mức giá sỉ dạng chữ.
 */
#[FieldFormatter(
  id: 'minhtriet_gia_si',
  label: new TranslatableMarkup('Mức giá sỉ'),
  field_types: ['minhtriet_gia_si'],
)]
class GiaSiFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {
    $out = [];
    foreach ($items as $i => $item) {
      $out[$i] = ['#plain_text' => trim($item->size . ' từ ' . $item->qty . ': ' . Catalog::vnd((int) $item->price))];
    }
    return $out;
  }

}
