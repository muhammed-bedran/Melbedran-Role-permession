<?php

namespace Melbedran\RolePermession\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    protected $signature = 'melbedran-role-permession:install
                            {--layout= : Blade layout view or component to wrap the UI (e.g. layouts.admin)}
                            {--layout-type= : Layout type: extends or component}
                            {--section= : Content @section name when layout-type is extends}
                            {--title-section= : Title @section name when layout-type is extends (use "none" to disable)}
                            {--header-slot= : Optional header slot name when layout-type is component}
                            {--styles-stack= : Optional @push stack name for CSS styles}
                            {--migrate : Run migrations after publishing}
                            {--force : Overwrite existing published files}';

    protected $description = 'Install Melbedran-Role-permession (config, migrations, routes, controllers, views, lang, JS)';

    public function handle(): int
    {
        $force = (bool) $this->option('force');

        $this->components->info('Installing Melbedran-Role-permession...');

        $tags = [
            'role-permession-config',
            'role-permession-migrations',
            'role-permession-routes',
            'role-permession-controllers',
            'role-permession-views',
            'role-permession-lang',
            'role-permession-js',
        ];

        foreach ($tags as $tag) {
            $this->call('vendor:publish', [
                '--provider' => 'Melbedran\\RolePermession\\RolePermessionServiceProvider',
                '--tag' => $tag,
                '--force' => $force,
            ]);
        }

        $layoutSettings = $this->configureLayout();

        $this->publishMarker($layoutSettings);

        if ($this->option('migrate')) {
            $this->call('migrate', ['--force' => true]);
        }

        $prefix = trim((string) config('role-permession.ui.prefix', 'admin/roles'), '/');

        $this->newLine();
        $this->components->info('Melbedran-Role-permession installed.');
        $this->line('  Published into your app:');
        $this->line('    - config/role-permession.php');
        $this->line('    - routes/role-permession.php');
        $this->line('    - app/Http/Controllers/RolePermession/*');
        $this->line('    - resources/views/vendor/role-permession/*');
        $this->line('    - lang/vendor/role-permession/*');
        $this->line('    - resources/js/vendor/melbedran-role-permession/*');
        $this->line('    - database/migrations/*mrp_*');
        $this->line('  UI layout: '.$layoutSettings['layout'].' ('.$layoutSettings['layout_type'].')');
        $this->line('  1. Add HasRoles to your User model.');
        $this->line('  2. Ensure users.super_admin column exists (or change config).');
        $this->line('  3. Edit config/role-permession.php (abilities, ui.layout).');
        $this->line("  4. Open UI: /{$prefix}");
        if (! $this->option('migrate')) {
            $this->line('  5. Run: php artisan migrate');
        }
        $this->line('  Remove later with: php artisan melbedran-role-permession:uninstall');

        return self::SUCCESS;
    }

    /**
     * @return array{layout: string, layout_type: string, section: string, title_section: ?string, header_slot: ?string, styles_stack: ?string}
     */
    protected function configureLayout(): array
    {
        $defaultLayout = 'role-permession::layouts.ui';

        $layout = $this->option('layout');
        $layoutType = $this->option('layout-type');
        $section = $this->option('section');
        $titleSection = $this->option('title-section');
        $headerSlot = $this->option('header-slot');
        $stylesStack = $this->option('styles-stack');

        $hasExplicitOption = $layout !== null
            || $layoutType !== null
            || $section !== null
            || $titleSection !== null
            || $headerSlot !== null
            || $stylesStack !== null;

        if (! $hasExplicitOption && $this->input->isInteractive()) {
            $layout = (string) $this->ask(
                'Which Blade layout should the admin UI use? (e.g. layouts.admin, or press Enter for built-in)',
                $defaultLayout
            );

            $layout = trim($layout) !== '' ? trim($layout) : $defaultLayout;

            if ($layout !== $defaultLayout) {
                $layoutType = $this->choice(
                    'How does this layout work?',
                    ['extends', 'component'],
                    0
                );

                if ($layoutType === 'extends') {
                    $section = trim((string) $this->ask('Content @section name in your layout', 'content')) ?: 'content';
                    $askedTitle = trim((string) $this->ask('Title @section name in your layout (leave empty to disable)', 'title'));
                    $titleSection = $askedTitle !== '' ? $askedTitle : 'none';
                } else {
                    $askedSlot = trim((string) $this->ask('Header slot name (e.g. header, or leave empty to skip)', ''));
                    $headerSlot = $askedSlot !== '' ? $askedSlot : 'none';
                }
            }
        }

        $settings = [
            'layout' => is_string($layout) && trim($layout) !== '' ? trim($layout) : $defaultLayout,
            'layout_type' => in_array($layoutType, ['extends', 'component'], true) ? $layoutType : 'extends',
            'section' => is_string($section) && trim($section) !== '' ? trim($section) : 'content',
            'title_section' => $this->normalizeNullableOption($titleSection, 'title'),
            'header_slot' => $this->normalizeNullableOption($headerSlot, null),
            'styles_stack' => $this->normalizeNullableOption($stylesStack, null),
        ];

        $shouldUpdateConfig = $hasExplicitOption || $settings['layout'] !== $defaultLayout;

        if ($shouldUpdateConfig) {
            $this->writeLayoutConfig($settings);
        }

        return $settings;
    }

    protected function normalizeNullableOption(mixed $value, ?string $default): ?string
    {
        if ($value === null) {
            return $default;
        }

        $trimmed = trim((string) $value);
        if ($trimmed === '' || strtolower($trimmed) === 'none' || strtolower($trimmed) === 'null') {
            return null;
        }

        return $trimmed;
    }

    /**
     * @param  array{layout: string, layout_type: string, section: string, title_section: ?string, header_slot: ?string, styles_stack: ?string}  $settings
     */
    protected function writeLayoutConfig(array $settings): void
    {
        $configPath = config_path('role-permession.php');
        if (! File::exists($configPath)) {
            return;
        }

        $contents = File::get($configPath);

        foreach ($settings as $key => $value) {
            $formatted = $value === null
                ? 'null'
                : "'".str_replace(['\\', "'"], ['\\\\', "\\'"], $value)."'";

            $pattern = "/^([ \t]*['\"]".preg_quote($key, '/')."['\"]\s*=>\s*)(?:null|'[^']*'|\"[^\"]*\")/m";
            $contents = (string) preg_replace($pattern, '$1'.$formatted, $contents, 1);
        }

        File::put($configPath, $contents);
        $this->components->twoColumnDetail('UI layout configured', $settings['layout']);
    }

    /**
     * @param  array<string, mixed>  $layoutSettings
     */
    protected function publishMarker(array $layoutSettings): void
    {
        $path = storage_path('melbedran-role-permession');
        File::ensureDirectoryExists($path);

        File::put($path.'/installed.json', json_encode([
            'package' => 'melbedran/role-permession',
            'name' => 'Melbedran-Role-permession',
            'installed_at' => now()->toIso8601String(),
            'ui' => $layoutSettings,
            'published' => [
                'config' => config_path('role-permession.php'),
                'routes' => base_path('routes/role-permession.php'),
                'controllers' => app_path('Http/Controllers/RolePermession'),
                'js' => resource_path('js/vendor/melbedran-role-permession'),
                'views' => resource_path('views/vendor/role-permession'),
                'lang' => $this->laravel->langPath('vendor/role-permession'),
                'migrations_tag' => 'role-permession-migrations',
            ],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
