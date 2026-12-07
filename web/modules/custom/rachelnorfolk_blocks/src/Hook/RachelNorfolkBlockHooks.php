<?php

namespace Drupal\rachelnorfolk_blocks\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hook implementations for rachelnorfolk_blocks.
 */
class RachelNorfolkBlockHooks {

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme($existing, $type, $theme, $path): array {
    return [
      'links_block' => [
        'variables' => [
          'data' => [],
        ],
      ],
    ];
  }

}
