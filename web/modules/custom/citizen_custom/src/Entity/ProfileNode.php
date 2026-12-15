<?php
namespace Drupal\citizen_custom\Entity;
use Drupal\node\Entity\Node;

class ProfileNode extends Node{
	// returns this profile's full name as a string.
	// this is an easy way to display all the name fields including prefix, suffix, and overrides.
	// so in twig you can just do `node.fullName`
	public function getFullName(): string{
		$parts = [];

		// prefix
		if(!$this->field_prefixes->isEmpty()){
			$parts[] = $this->field_prefixes->getString();
		}

		// first name
		if(!$this->field_first_override->isEmpty()){
			$parts[] = $this->field_first_override->getString();
		}else{
			if(!$this->field_first_name->isEmpty()){
				$parts[] = $this->field_first_name->getString();
			}
		}

		// middle
		if(!$this->field_middle_name->isEmpty()){
			$parts[] = $this->field_middle_name->getString();
		}

		// last
		if(!$this->field_last_override->isEmpty()){
			$parts[] = $this->field_last_override->getString();
		}else{
			if(!$this->field_last_name->isEmpty()){
				$parts[] = $this->field_last_name->getString();
			}
		}

		// suffix
		if(!$this->field_suffixes->isEmpty()){
			$parts[] = $this->field_suffixes->getString();
		}

		return implode(' ', $parts);
	}
}