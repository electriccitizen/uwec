<?php
namespace Drupal\citizen_custom\Hook;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\citizen_custom\Entity\ProfileNode;

final class EntityHooks{
	#[Hook('entity_bundle_info_alter')]
	public function bundleInfoAlter(array &$bundles): void{
		if(isset($bundles['node']['bios'])){
			$bundles['node']['bios']['class'] = ProfileNode::class;
		}
	}
}
