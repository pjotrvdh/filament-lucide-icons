<div class="filament-hidden">
<h1>Lucide icons for Filament</h1>
<p><img src="https://raw.githubusercontent.com/pjotrvdh/filament-lucide-icons/5.x/art/banner.jpg" alt="Lucide Icons: every Lucide icon as an enum for Filament, always up to date"></p>
<p>
<a href="https://packagist.org/packages/pjotrvdh/filament-lucide-icons"><img src="https://img.shields.io/packagist/v/pjotrvdh/filament-lucide-icons.svg?style=flat-square" alt="Latest Version on Packagist"></a>
<a href="https://github.com/pjotrvdh/filament-lucide-icons/actions/workflows/tests.yml"><img src="https://img.shields.io/github/actions/workflow/status/pjotrvdh/filament-lucide-icons/tests.yml?branch=5.x&amp;label=tests&amp;style=flat-square" alt="Tests"></a>
<a href="https://packagist.org/packages/pjotrvdh/filament-lucide-icons"><img src="https://img.shields.io/packagist/dt/pjotrvdh/filament-lucide-icons.svg?style=flat-square" alt="Total Downloads"></a>
</p>
</div>

A `LucideIcon` enum with every [Lucide](https://lucide.dev) icon, for use anywhere Filament accepts an icon.

The icons come from [mallardduck/blade-lucide-icons](https://github.com/mallardduck/blade-lucide-icons), the Laravel package listed on [lucide.dev/packages](https://lucide.dev/packages). Every 6 hours a workflow checks for a new version of it. When there is one, the enum is regenerated and released with the same version number, so a `composer update` always gets you the latest icons.

## Installation

```bash
composer require pjotrvdh/filament-lucide-icons
```

## Usage

```php
use Filament\Actions\Action;
use Pjotrvdh\FilamentLucideIcons\Enums\LucideIcon;

Action::make('download')
    ->icon(LucideIcon::CloudDownload);
```

The case names are the icon names on [lucide.dev/icons](https://lucide.dev/icons) in StudlyCase: `file-x` is `LucideIcon::FileX`. In Blade, use the icon name with the `lucide-` prefix, such as `<x-lucide-file-x />` or `icon="lucide-file-x"`.

## Versioning

Each release has the version of mallardduck/blade-lucide-icons its icons come from, and requires at least that version. A fix to this package itself gets a fourth number, such as `2.0.65.1`. The [releases](https://github.com/pjotrvdh/filament-lucide-icons/releases) list the icons that were added or removed.

## Development

```bash
composer generate  # regenerate src/Enums/LucideIcon.php from the installed icon set
composer test
composer analyse
```

## Security Vulnerabilities

Please review [our security policy](.github/SECURITY.md) on how to report security vulnerabilities.

## Credits

- [Pjotr van der Horst](https://github.com/pjotrvdh)
- [mallardduck/blade-lucide-icons](https://github.com/mallardduck/blade-lucide-icons) and [Lucide](https://lucide.dev)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
