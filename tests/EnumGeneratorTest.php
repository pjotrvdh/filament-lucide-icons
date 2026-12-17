<?php

declare(strict_types=1);

use Pjotrvdh\FilamentLucideIcons\Generator\EnumGenerator;

it('renders a sorted case for every icon name', function (): void {
    $enum = EnumGenerator::render(['file-x', 'a-arrow-down'], '2.0.65');

    expect($enum)
        ->toContain('Every icon of mallardduck/blade-lucide-icons 2.0.65.')
        ->toContain("{\n    case AArrowDown = 'a-arrow-down';\n    case FileX = 'file-x';\n\n");
});

it('rejects an icon name that is not a valid enum case', function (): void {
    EnumGenerator::render(['3d-box'], '2.0.65');
})->throws(RuntimeException::class, 'The icon name [3d-box] cannot be turned into an enum case.');

it('rejects an empty icon set', function (): void {
    EnumGenerator::render([], '2.0.65');
})->throws(RuntimeException::class, 'There are no icons to generate the enum for.');
