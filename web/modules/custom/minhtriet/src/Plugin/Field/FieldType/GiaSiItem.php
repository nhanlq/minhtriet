<?php

namespace Drupal\minhtriet\Plugin\Field\FieldType;

use Drupal\Core\Field\Attribute\FieldType;
use Drupal\Core\Field\FieldItemBase;
use Drupal\Core\Field\FieldStorageDefinitionInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\TypedData\DataDefinition;

/**
 * Một mức giá sỉ: mua từ số lượng này trở lên thì được giá này.
 */
#[FieldType(
  id: 'minhtriet_gia_si',
  label: new TranslatableMarkup('Giá sỉ theo số lượng'),
  description: new TranslatableMarkup('Số lượng tối thiểu, giá mỗi sản phẩm và size áp dụng.'),
  default_widget: 'minhtriet_gia_si',
  default_formatter: 'minhtriet_gia_si',
)]
class GiaSiItem extends FieldItemBase {

  /**
   * {@inheritdoc}
   */
  public static function propertyDefinitions(FieldStorageDefinitionInterface $field_definition) {
    return [
      'qty' => DataDefinition::create('integer')->setLabel(new TranslatableMarkup('Mua từ')),
      'price' => DataDefinition::create('integer')->setLabel(new TranslatableMarkup('Giá sỉ')),
      'size' => DataDefinition::create('string')->setLabel(new TranslatableMarkup('Size')),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public static function schema(FieldStorageDefinitionInterface $field_definition) {
    return [
      'columns' => [
        'qty' => ['type' => 'int', 'unsigned' => TRUE],
        'price' => ['type' => 'int', 'unsigned' => TRUE],
        'size' => ['type' => 'varchar', 'length' => 120],
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public static function mainPropertyName() {
    return 'price';
  }

  /**
   * {@inheritdoc}
   */
  public function isEmpty() {
    foreach (['qty', 'price', 'size'] as $k) {
      if (trim((string) $this->get($k)->getValue()) !== '') {
        return FALSE;
      }
    }
    return TRUE;
  }

}
