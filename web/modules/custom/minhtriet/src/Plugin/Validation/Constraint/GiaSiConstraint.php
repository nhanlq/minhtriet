<?php

namespace Drupal\minhtriet\Plugin\Validation\Constraint;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Validation\Attribute\Constraint;
use Symfony\Component\Validator\Constraint as SymfonyConstraint;

/**
 * Kiểm tra bảng giá sỉ của sản phẩm.
 */
#[Constraint(
  id: 'MinhTrietGiaSi',
  label: new TranslatableMarkup('Bảng giá sỉ hợp lệ'),
)]
class GiaSiConstraint extends SymfonyConstraint {}
