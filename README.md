# Laravel Egypt ID

[![Tests](https://img.shields.io/github/actions/workflow/status/mohmad-dev/laravel-egypt-id/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/mohmad-dev/laravel-egypt-id/actions)
[![License](https://img.shields.io/packagist/l/mohmad-dev/laravel-egypt-id.svg?style=flat-square)](LICENSE)

Egyptian 14-digit National ID validator, parser (birth date, century, 27 governorates + outside Egypt, gender, age), and Laravel validation rule for Laravel 10, 11, and 12.

## Installation

```bash
composer require mohmad-dev/laravel-egypt-id
```

## Usage

```php
use MohmadDev\EgyptId\EgyptId;
use MohmadDev\EgyptId\Rules\EgyptNationalId;

$info = EgyptId::parse('29901150101234');
// $info->birthDate     => "1999-01-15"
// $info->governorateAr => "القاهرة"
// $info->governorateEn => "Cairo"
// $info->gender        => "male"
// $info->age           => int

$request->validate([
    'national_id' => ['required', new EgyptNationalId()],
]);
```

## Testing

```bash
composer test
```

## License

MIT © [mohmad-dev](https://github.com/mohmad-dev)
