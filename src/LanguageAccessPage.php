<?php

namespace Medienbaecker\LanguageAccess;

use Kirby\Cms\Page;

class LanguageAccessPage extends Page
{
	public function guards(): LanguageAccessPageGuards
	{
		return LanguageAccessPageGuards::for($this);
	}
}
