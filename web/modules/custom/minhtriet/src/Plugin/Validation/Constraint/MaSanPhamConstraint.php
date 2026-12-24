<?php

namespace Drupal\minhtriet\Plugin\Validation\Constraint;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Validation\Attribute\Constraint;
use Symfony\Component\Validator\Constraint as SymfonyConstraint;

/**
 * Mã sản phẩm đúng dạng và không trùng.
 */
#[Constraint(
  id: 'MinhTrietMaSanPham',
  label: new TranslatableMarkup('Mã sản phẩm hợp lệ'),
)]
class MaSanPhamConstraint extends SymfonyConstraint {}
