<?php

use Composer\InstalledVersions;
use Filament\Support\Enums\IconSize;
use Pjotrvdh\FilamentLucideIcons\Enums\LucideIcon;

it('resolves every case to an icon of the installed Lucide icon set', function (): void {
    $iconDirectory = InstalledVersions::getInstallPath('mallardduck/blade-lucide-icons') . '/resources/svg/icons';

    $missing = array_filter(
        LucideIcon::cases(),
        static fn (LucideIcon $icon): bool => ! is_file(sprintf('%s/%s.svg', $iconDirectory, $icon->value)),
    );

    expect($missing)->toBe([]);
});

it('returns the blade icon name for every size', function (IconSize $size): void {
    expect(LucideIcon::FileX->getIconForSize($size))->toBe('lucide-file-x');
})->with(IconSize::cases());
