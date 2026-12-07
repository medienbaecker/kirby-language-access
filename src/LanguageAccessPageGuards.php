<?php

namespace Medienbaecker\LanguageAccess;

use Kirby\Cms\Language;
use Kirby\Guards\PageGuards;

class LanguageAccessPageGuards extends PageGuards
{
	protected const WRITE_ACTIONS = ['update', 'changeTitle', 'changeSlug'];

	public function ensureAvailable(string $action, bool $default = false): void
	{
		parent::ensureAvailable($action, $default);

		if (in_array($action, static::WRITE_ACTIONS)) {
			LanguageAccessGuard::enforce();
		}
	}

	protected function ensureAvailableIn(string $action, Language|string|null $language): void
	{
		parent::ensureAvailable($action);
		LanguageAccessGuard::enforce($language);
	}

	protected function ensureToChangeSlug(string $slug, string|null $languageCode = null, Language|null $language = null): void
	{
		$this->ensureAvailableIn('changeSlug', $language);
		$this->validators()->ensure('changeSlug', $slug, $languageCode, $language);
	}

	protected function ensureToChangeTitle(string $title, string|null $languageCode = null, Language|null $language = null): void
	{
		$this->ensureAvailableIn('changeTitle', $language);
		$this->validators()->ensure('changeTitle', $title, $languageCode, $language);
	}

	protected function ensureToUpdate(array $values, array $strings = [], string|null $languageCode = null): void
	{
		$this->ensureAvailableIn('update', $languageCode);
		$this->validators()->ensure('update', $values, $strings, $languageCode);
	}
}
