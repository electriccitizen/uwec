<?php

namespace Drupal\citizen_custom\Plugin\Block;

use Drupal\Core\Block\Annotation\Block;
use Drupal\node\NodeInterface;
use Drupal\Core\Block\BlockBase;

/**
 * Provides a 'Social Share' block.
 *
 * @Block(
 *   id = "social_share",
 *   admin_label = @Translation("Social Share"),
 *   category = @Translation("Social Share"),
 * )
 */
class SocialShare extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    // Get the current node.
    $node = \Drupal::routeMatch()->getParameter('node');
    if($node instanceof NodeInterface){
      $base_url = $GLOBALS['base_url'];
      $full_url = $node->toUrl()->toString();
      $title = $node->getTitle();
      return [
        '#theme' => 'social_share_block',
        '#data' => [
          'url' => $full_url,
          'title' => $title,
          'base_url' => $base_url,
        ],
      ];
    }

    // we don't have a node, so render nothing.
    return [];
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheMaxAge() {
    // Disable caching.
    return 0;
  }
}
