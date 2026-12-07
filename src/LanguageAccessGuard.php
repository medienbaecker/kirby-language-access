<?php

namespace Medienbaecker\LanguageAccess;

use Kirby\Cms\Language;
use Kirby\Exception\PermissionException;

class LanguageAccessGuard
{
	public static function canEditLanguage(): bool
	{
		try {
			static::enforce();
			return true;
		} catch (PermissionException) {
			return false;
		}
	}

	public static function enforce(Language|string|null $language = null): void
	{
		$kirby = kirby();
		if (!$kirby->multilang()) return;

		$user = $kirby->user();
		if (!$user) return;
		if ($user->role()->permissions()->for(
			'medienbaecker.language-access', 'editAll'
		)) return;

		$language = Language::ensure($language ?? 'current');

		$fieldName = $kirby->option(
			'medienbaecker.language-access.fieldName', 'languages'
		);
		$allowed = $user->content()->get($fieldName)->split(',');

		if ($language->isDefault() || !in_array($language->code(), $allowed)) {
			throw new PermissionException(
				'You are not allowed to edit ' . $language->name(),
			);
		}
	}
}
