<?php

namespace Melbedran\RolePermession\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Lang;

class AbilityManager
{
    /**
     * @return array<string, string|array<string, string>>
     */
    public function catalog(): array
    {
        return Config::get('role-permession.abilities', []);
    }

    /**
     * @return list<string>
     */
    public function codes(): array
    {
        return array_keys($this->catalog());
    }

    public function label(string $code, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $fallback = Config::get('app.fallback_locale', 'en');
        $entry = $this->catalog()[$code] ?? null;

        if (is_array($entry) && ! empty($entry[$locale]) && is_string($entry[$locale])) {
            return $entry[$locale];
        }

        $translated = $this->lookupAbilityTranslation($code, $locale);
        if ($translated !== null) {
            return $translated;
        }

        if (is_string($entry) && $entry !== '') {
            if (Lang::has($entry, $locale)) {
                $fromKey = Lang::get($entry, [], $locale);
                if (is_string($fromKey) && $fromKey !== '') {
                    return $fromKey;
                }
            }

            return $entry;
        }

        if (is_array($entry)) {
            if (! empty($entry[$fallback]) && is_string($entry[$fallback])) {
                return $entry[$fallback];
            }

            foreach ($entry as $value) {
                if (is_string($value) && $value !== '') {
                    return $value;
                }
            }
        }

        if ($fallback !== $locale) {
            $fallbackTranslated = $this->lookupAbilityTranslation($code, $fallback);
            if ($fallbackTranslated !== null) {
                return $fallbackTranslated;
            }
        }

        return $code;
    }

    public function groupLabel(string $groupKey, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $fallback = Config::get('app.fallback_locale', 'en');
        $lowerKey = strtolower($groupKey);

        $configured = Config::get('role-permession.ability_groups', []);
        if (is_array($configured)) {
            $entry = $configured[$lowerKey] ?? $configured[$groupKey] ?? null;

            if (is_array($entry) && ! empty($entry[$locale]) && is_string($entry[$locale])) {
                return $entry[$locale];
            }
        } else {
            $entry = null;
        }

        $langGroups = Lang::get('role-permession::abilities.groups', [], $locale);
        if (is_array($langGroups)) {
            $fromLang = $langGroups[$lowerKey] ?? $langGroups[$groupKey] ?? null;
            if (is_string($fromLang) && $fromLang !== '') {
                return $fromLang;
            }
        }

        if (is_string($entry) && $entry !== '') {
            if (Lang::has($entry, $locale)) {
                $fromKey = Lang::get($entry, [], $locale);
                if (is_string($fromKey) && $fromKey !== '') {
                    return $fromKey;
                }
            }

            return $entry;
        }

        if (is_array($entry)) {
            if (! empty($entry[$fallback]) && is_string($entry[$fallback])) {
                return $entry[$fallback];
            }

            foreach ($entry as $value) {
                if (is_string($value) && $value !== '') {
                    return $value;
                }
            }
        }

        if ($fallback !== $locale) {
            $fallbackGroups = Lang::get('role-permession::abilities.groups', [], $fallback);
            if (is_array($fallbackGroups)) {
                $fromFallback = $fallbackGroups[$lowerKey] ?? $fallbackGroups[$groupKey] ?? null;
                if (is_string($fromFallback) && $fromFallback !== '') {
                    return $fromFallback;
                }
            }
        }

        return str($groupKey)->headline()->toString();
    }

    /**
     * @return array<string, string>
     */
    public function translatedCatalog(?string $locale = null): array
    {
        $translated = [];

        foreach ($this->codes() as $code) {
            $translated[$code] = $this->label($code, $locale);
        }

        return $translated;
    }

    /**
     * @return array<string, array<string, string>>
     */
    public function groupedCatalog(?string $locale = null): array
    {
        $grouped = [];

        foreach ($this->codes() as $code) {
            $groupKey = str_contains($code, '.')
                ? str($code)->before('.')->lower()->toString()
                : 'general';

            $groupLabel = $this->groupLabel($groupKey, $locale);
            $grouped[$groupLabel][$code] = $this->label($code, $locale);
        }

        return $grouped;
    }

    protected function lookupAbilityTranslation(string $code, string $locale): ?string
    {
        $lang = Lang::get('role-permession::abilities', [], $locale);
        if (! is_array($lang)) {
            return null;
        }

        $items = $lang['items'] ?? null;
        if (is_array($items)) {
            if (isset($items[$code]) && is_string($items[$code]) && $items[$code] !== '') {
                return $items[$code];
            }

            $nestedItem = Arr::get($items, $code);
            if (is_string($nestedItem) && $nestedItem !== '') {
                return $nestedItem;
            }
        }

        if (isset($lang[$code]) && is_string($lang[$code]) && $lang[$code] !== '') {
            return $lang[$code];
        }

        $nested = Arr::get($lang, $code);
        if (is_string($nested) && $nested !== '') {
            return $nested;
        }

        return null;
    }

    public function userAllows(?Authenticatable $user, string $ability): bool
    {
        if (! $user) {
            return false;
        }

        if (method_exists($user, 'isRolePermessionSuperAdmin') && $user->isRolePermessionSuperAdmin()) {
            return true;
        }

        $column = Config::get('role-permession.super_admin_column');
        if ($column && data_get($user, $column)) {
            return true;
        }

        if (method_exists($user, 'hasAbility')) {
            return (bool) $user->hasAbility($ability);
        }

        return Gate::forUser($user)->allows($ability);
    }

    /**
     * @return list<string>
     */
    public function resolveForUser(?Authenticatable $user): array
    {
        if (! $user) {
            return [];
        }

        if (method_exists($user, 'allowedAbilities')) {
            return $user->allowedAbilities();
        }

        $codes = $this->codes();
        $column = Config::get('role-permession.super_admin_column');

        if ($column && data_get($user, $column)) {
            return $codes;
        }

        return array_values(array_filter(
            $codes,
            fn (string $code) => $this->userAllows($user, $code)
        ));
    }

    /**
     * @param  callable|null  $userMapper
     * @return array{user: mixed, abilities: list<string>}
     */
    public function inertiaAuth(Request $request, ?callable $userMapper = null): array
    {
        $user = $request->user();

        return [
            'user' => $user
                ? ($userMapper ? $userMapper($user) : $user)
                : null,
            'abilities' => $this->resolveForUser($user),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    public function filterNav(array $items, ?Authenticatable $user): array
    {
        if (! $user) {
            return [];
        }

        return collect($items)->filter(function (array $item) use ($user) {
            if (! isset($item['ability'])) {
                return true;
            }

            return Gate::forUser($user)->any(Arr::wrap($item['ability']));
        })->map(function (array $item) use ($user) {
            if (isset($item['children']) && is_array($item['children'])) {
                $item['children'] = $this->filterNav($item['children'], $user);
            }

            return $item;
        })->values()->all();
    }

    public function registerGates(): void
    {
        $column = Config::get('role-permession.super_admin_column');

        Gate::before(function ($user, $ability) use ($column) {
            if ($column && $user && data_get($user, $column)) {
                return true;
            }

            return null;
        });

        foreach ($this->catalog() as $code => $label) {
            Gate::define($code, function ($user) use ($code) {
                if (! $user || ! method_exists($user, 'hasAbility')) {
                    return false;
                }

                return $user->hasAbility($code);
            });
        }
    }
}
