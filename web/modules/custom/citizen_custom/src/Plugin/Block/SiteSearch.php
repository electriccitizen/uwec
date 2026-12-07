<?php
namespace Drupal\citizen_custom\Plugin\Block;
use Drupal\Core\Block\BlockBase;

/**
 * Provides the Site Search block.
 *
 * @Block(
 *    id = "citizen_custom_site_search",
 *    admin_label = @Translation("Site Search"),
 *   )
 */
class SiteSearch extends BlockBase{
	public function build(){
		// get the "query" GET param if it exists
		$query = \Drupal::request()->query->get('query');

		return [
			'#theme'=>'citizen_custom_site_search',
			'#query'=>$query,
			'#cache'=>[
				'contexts'=>['url.query_args:query'],
			],
		];
	}
}
