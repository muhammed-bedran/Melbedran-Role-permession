<?php

namespace Melbedran\RolePermession\Facades;

use Illuminate\Support\Facades\Facade;
use Melbedran\RolePermession\Support\AbilityManager;

/**
 * @method static array catalog()
 * @method static array codes()
 * @method static string label(string $code, ?string $locale = null)
 * @method static string groupLabel(string $groupKey, ?string $locale = null)
 * @method static array translatedCatalog(?string $locale = null)
 * @method static array groupedCatalog(?string $locale = null)
 * @method static bool userAllows(?\Illuminate\Contracts\Auth\Authenticatable $user, string $ability)
 * @method static array resolveForUser(?\Illuminate\Contracts\Auth\Authenticatable $user)
 * @method static array inertiaAuth(\Illuminate\Http\Request $request, ?callable $userMapper = null)
 * @method static array filterNav(array $items, ?\Illuminate\Contracts\Auth\Authenticatable $user)
 * @method static void registerGates()
 *
 * @see AbilityManager
 */
class RolePermession extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AbilityManager::class;
    }
}
