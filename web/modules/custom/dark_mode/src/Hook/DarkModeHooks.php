<?php

namespace Drupal\dark_mode\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hook implementations for dark_mode.
 */
class DarkModeHooks {

  /**
   * Implements hook_page_attachments().
   */
  #[Hook('page_attachments')]
  public function pageAttachments(array &$page) {
    $page['#attached']['library'][] = 'dark_mode/dark_mode';
    $page['#attached']['library'][] = 'dark_mode/login_buttons';

    // Overly complicated check for the after pride post.
    /** @var \Drupal\node\Entity\Node $node */
    $node = \Drupal::routeMatch()->getParameter('node');
    if ($node) {
      if ($node->id() == 42) {
        $page['#attached']['library'][] = 'dark_mode/grey-pride';
      }
    }
  }

}
