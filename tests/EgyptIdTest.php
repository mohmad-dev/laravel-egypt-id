<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Validator;
use MohmadDev\EgyptId\EgyptId;
use MohmadDev\EgyptId\Rules\EgyptNationalId;

it('parses valid 1900s and 2000s Egyptian national IDs', function (): void {
    $cairoMale = EgyptId::parse('29901150101234');
    expect($cairoMale->birthDate)->toBe('1999-01-15')
        ->and($cairoMale->century)->toBe(1900)
        ->and($cairoMale->governorateCode)->toBe('01')
        ->and($cairoMale->governorateAr)->toBe('القاهرة')
        ->and($cairoMale->governorateEn)->toBe('Cairo')
        ->and($cairoMale->gender)->toBe('male');

    $alexFemale = EgyptId::parse('30508200201241');
    expect($alexFemale->birthDate)->toBe('2005-08-20')
        ->and($alexFemale->century)->toBe(2000)
        ->and($alexFemale->governorateCode)->toBe('02')
        ->and($alexFemale->governorateAr)->toBe('الإسكندرية')
        ->and($alexFemale->gender)->toBe('female');
});

it('supports Eastern Arabic digits when parsing and validating', function (): void {
    $info = EgyptId::parse('٢٩٩٠١١٥٠١٠١٢٣٤');
    expect($info->id)->toBe('29901150101234')
        ->and($info->birthDate)->toBe('1999-01-15');
});

it('rejects invalid length, century, date, or unknown governorate', function (string $badId): void {
    expect(EgyptId::isValid($badId))->toBeFalse();
})->with([
    'too short' => '2990115010123',
    'invalid century' => '49901150101234',
    'feb 30 invalid date' => '29902300101234',
    'unknown governorate' => '29901159901234',
    'letters' => '2990115010abcd',
]);

it('integrates with Laravel Validator via EgyptNationalId rule', function (): void {
    $pass = Validator::make(['nid' => '29901150101234'], ['nid' => [new EgyptNationalId()]]);
    $fail = Validator::make(['nid' => '29902300101234'], ['nid' => [new EgyptNationalId()]]);

    expect($pass->passes())->toBeTrue()
        ->and($fail->fails())->toBeTrue();
});
