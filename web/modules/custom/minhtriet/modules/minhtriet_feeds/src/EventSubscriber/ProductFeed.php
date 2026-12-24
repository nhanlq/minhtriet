<?php

namespace Drupal\minhtriet_feeds\EventSubscriber;

use Drupal\feeds\Event\FeedsEvents;
use Drupal\minhtriet\ProductImporter;
use Drupal\node\NodeInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Feeds lo tải file, đọc CSV và ghép theo mã. Lớp này điền các cột còn lại.
 */
class ProductFeed implements EventSubscriberInterface {

  public function __construct(protected ProductImporter $importer) {}

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    $events = [FeedsEvents::PARSE => ['clean', FeedsEvents::AFTER]];
    foreach (['PROCESS_ENTITY_PREVALIDATE', 'PROCESS_ENTITY_PRESAVE'] as $name) {
      if (defined(FeedsEvents::class . '::' . $name)) {
        $events[constant(FeedsEvents::class . '::' . $name)] = ['fill', 0];
        break;
      }
    }
    return $events;
  }

  /**
   * File từ Excel có ký tự BOM ở đầu nên tên cột đầu tiên có thể bị lệch. Mã được viết hoa để ghép đúng.
   */
  public function clean($event): void {
    if ($event->getFeed()->bundle() !== 'nhap_san_pham') {
      return;
    }
    $first = array_key_first(ProductImporter::COLUMNS);
    foreach ($event->getParserResult() as $item) {
      $code = $item->get($first) ?? $item->get("\xEF\xBB\xBF" . $first);
      if (is_string($code)) {
        $item->set($first, mb_strtoupper(ProductImporter::text($code)));
      }
    }
  }

  /**
   * Đưa các cột CSV vào sản phẩm trước khi Feeds kiểm tra và lưu.
   */
  public function fill($event): void {
    $node = $event->getEntity();
    if (!$node instanceof NodeInterface || $node->bundle() !== 'san_pham' || $event->getFeed()->bundle() !== 'nhap_san_pham') {
      return;
    }
    $item = $event->getItem();
    $row = [];
    foreach (array_keys(ProductImporter::COLUMNS) as $k) {
      $v = $item->get($k);
      if (is_array($v)) {
        $v = reset($v);
      }
      if ($v !== NULL && $v !== FALSE) {
        $row[$k] = (string) $v;
      }
    }
    foreach ($this->importer->apply($node, $row) as $warning) {
      \Drupal::messenger()->addWarning($node->label() . ': ' . $warning);
    }
  }

}
