<?php

declare(strict_types=1);

namespace Drupal\minh_router\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Returns responses for Minh router routes.
 */
final class MinhRouterController extends ControllerBase {

  /**
   * Builds the response.
   */
  public function home(): array {

    $build['content'] = [
      '#type' => 'item',
     '#theme' => 'minh_triet_frontpage',
    ];

    return $build;
  }

}
