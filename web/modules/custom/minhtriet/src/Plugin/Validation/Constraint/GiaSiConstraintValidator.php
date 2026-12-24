<?php

namespace Drupal\minhtriet\Plugin\Validation\Constraint;

use Drupal\minhtriet\Catalog;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * Báo lỗi nhập giá sỉ ngay tại ô bị sai.
 */
class GiaSiConstraintValidator extends ConstraintValidator {

  /**
   * {@inheritdoc}
   */
  public function validate($items, Constraint $constraint): void {
    $node = $items->getEntity();
    $variants = Catalog::variants($node);
    $names = array_column($variants, 'name');
    $rows = [];
    foreach ($items as $i => $item) {
      if ($item->isEmpty()) {
        continue;
      }
      $qty = (int) $item->qty;
      $price = (int) $item->price;
      $size = trim((string) $item->size);
      if ($qty < 2 || $qty > Catalog::MAX_QTY) {
        $this->fail($i, 'qty', 'Giá sỉ: số lượng phải từ 2 đến ' . Catalog::MAX_QTY . '.');
        continue;
      }
      if ($price < 1) {
        $this->fail($i, 'price', "Giá sỉ: chưa nhập giá cho mức từ $qty.");
        continue;
      }
      if ($size !== '' && !in_array($size, $names, TRUE)) {
        $this->fail($i, 'size', $names === [''] ? 'Giá sỉ: sản phẩm này không có size, hãy bỏ trống ô Size.' : "Giá sỉ: không có size \"$size\". Các size đang có: " . implode(', ', $names) . '.');
        continue;
      }
      if ($size === '' && count($variants) > 1) {
        $this->fail($i, 'size', 'Giá sỉ: sản phẩm có nhiều size, hãy ghi rõ size cho từng mức giá.');
        continue;
      }
      $v = $variants[$size === '' ? 0 : array_search($size, $names, TRUE)];
      if ($v['price'] === NULL) {
        $this->fail($i, 'price', 'Giá sỉ: hãy nhập giá bán lẻ của sản phẩm trước.');
        continue;
      }
      if ($price >= $v['price']) {
        $this->fail($i, 'price', "Giá sỉ mức từ $qty phải thấp hơn giá bán lẻ " . Catalog::vnd($v['price']) . '.');
        continue;
      }
      if (isset($rows[$v['name']][$qty])) {
        $this->fail($i, 'qty', "Giá sỉ: mức từ $qty bị nhập hai lần.");
        continue;
      }
      $rows[$v['name']][$qty] = [$price, $i];
    }
    foreach ($rows as $tiers) {
      ksort($tiers);
      $last = NULL;
      foreach ($tiers as $qty => [$price, $i]) {
        if ($last !== NULL && $price >= $last) {
          $this->fail($i, 'price', "Giá sỉ: mua từ $qty phải rẻ hơn mức số lượng thấp hơn (" . Catalog::vnd($last) . ').');
        }
        $last = $price;
      }
    }
  }

  /**
   * Thêm một lỗi.
   */
  private function fail(int $delta, string $key, string $message): void {
    $this->context->buildViolation($message)->atPath($delta . '.' . $key)->addViolation();
  }

}
