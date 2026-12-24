<?php

namespace Drupal\minhtriet\Plugin\Validation\Constraint;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * Kiểm tra mã sản phẩm.
 */
class MaSanPhamConstraintValidator extends ConstraintValidator {

  /**
   * {@inheritdoc}
   */
  public function validate($items, Constraint $constraint): void {
    $code = mb_strtoupper(trim((string) $items->value));
    if ($code === '') {
      return;
    }
    if (!preg_match('/^[A-Z0-9][A-Z0-9._\/-]{0,39}$/', $code)) {
      $this->context->addViolation('Mã sản phẩm chỉ gồm chữ không dấu, số và các dấu . - _ /, tối đa 40 ký tự.');
      return;
    }
    $other = \Drupal::service('minhtriet.importer')->find($code);
    if ($other && $other->id() != $items->getEntity()->id()) {
      $this->context->addViolation('Mã ' . $code . ' đã dùng cho sản phẩm "' . $other->label() . '".');
    }
  }

}
