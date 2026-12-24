<?php

namespace Drupal\minhtriet\EventSubscriber;

use Drupal\Core\Cache\CacheableRedirectResponse;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Url;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Trang danh mục mặc định của Drupal chuyển sang trang có bộ lọc.
 */
class TermRedirect implements EventSubscriberInterface {

  public function __construct(protected RouteMatchInterface $match) {}

  /**
   * Chuyển hướng.
   */
  public function onRequest(RequestEvent $event): void {
    if ($this->match->getRouteName() !== 'entity.taxonomy_term.canonical') {
      return;
    }
    $term = $this->match->getParameter('taxonomy_term');
    if (is_object($term) && $term->bundle() === 'danh_muc_sp') {
      $slug = $term->get('field_dm_ma')->value ?: 'dm-' . $term->id();
      $url = Url::fromRoute('minhtriet.list', [], ['query' => ['cat' => $slug]])->toString(TRUE);
      $response = new CacheableRedirectResponse($url->getGeneratedUrl(), 302);
      $response->addCacheableDependency($term);
      $response->addCacheableDependency($url);
      $event->setResponse($response);
    }
  }

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents(): array {
    return [KernelEvents::REQUEST => ['onRequest', 20]];
  }

}
