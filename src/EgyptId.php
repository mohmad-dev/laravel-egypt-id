<?php

declare(strict_types=1);

namespace MohmadDev\EgyptId;

use DateTimeImmutable;
use InvalidArgumentException;
use MohmadDev\EgyptId\DTOs\EgyptIdInfo;

class EgyptId
{
    /** @var array<string, array{ar: string, en: string}> */
    private const GOVERNORATES = [
        '01' => ['ar' => 'القاهرة', 'en' => 'Cairo'],
        '02' => ['ar' => 'الإسكندرية', 'en' => 'Alexandria'],
        '03' => ['ar' => 'بورسعيد', 'en' => 'Port Said'],
        '04' => ['ar' => 'السويس', 'en' => 'Suez'],
        '11' => ['ar' => 'دمياط', 'en' => 'Damietta'],
        '12' => ['ar' => 'الدقهلية', 'en' => 'Dakahlia'],
        '13' => ['ar' => 'الشرقية', 'en' => 'Sharqia'],
        '14' => ['ar' => 'القليوبية', 'en' => 'Qalyubia'],
        '15' => ['ar' => 'كفر الشيخ', 'en' => 'Kafr El Sheikh'],
        '16' => ['ar' => 'الغربية', 'en' => 'Gharbia'],
        '17' => ['ar' => 'المنوفية', 'en' => 'Monufia'],
        '18' => ['ar' => 'البحيرة', 'en' => 'Beheira'],
        '19' => ['ar' => 'الإسماعيلية', 'en' => 'Ismailia'],
        '21' => ['ar' => 'الجيزة', 'en' => 'Giza'],
        '22' => ['ar' => 'بني سويف', 'en' => 'Beni Suef'],
        '23' => ['ar' => 'الفيوم', 'en' => 'Fayoum'],
        '24' => ['ar' => 'المنيا', 'en' => 'Minya'],
        '25' => ['ar' => 'أسيوط', 'en' => 'Assiut'],
        '26' => ['ar' => 'سوهاج', 'en' => 'Sohag'],
        '27' => ['ar' => 'قنا', 'en' => 'Qena'],
        '28' => ['ar' => 'أسوان', 'en' => 'Aswan'],
        '29' => ['ar' => 'الأقصر', 'en' => 'Luxor'],
        '31' => ['ar' => 'البحر الأحمر', 'en' => 'Red Sea'],
        '32' => ['ar' => 'الوادي الجديد', 'en' => 'New Valley'],
        '33' => ['ar' => 'مطروح', 'en' => 'Matrouh'],
        '34' => ['ar' => 'شمال سيناء', 'en' => 'North Sinai'],
        '35' => ['ar' => 'جنوب سيناء', 'en' => 'South Sinai'],
        '88' => ['ar' => 'خارج الجمهورية', 'en' => 'Outside Egypt'],
    ];

    /** @var array<string, string> */
    private const EASTERN_DIGITS = [
        '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
        '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
    ];

    public static function normalize(string $nationalId): string
    {
        return strtr(trim($nationalId), self::EASTERN_DIGITS);
    }

    public static function isValid(string $nationalId): bool
    {
        try {
            self::parse($nationalId);

            return true;
        } catch (InvalidArgumentException) {
            return false;
        }
    }

    public static function parse(string $nationalId, ?DateTimeImmutable $referenceDate = null): EgyptIdInfo
    {
        $id = self::normalize($nationalId);

        if (preg_match('/^[23]\d{13}$/', $id) !== 1) {
            throw new InvalidArgumentException('Egyptian National ID must be 14 digits starting with 2 or 3.');
        }

        $centuryDigit = (int) $id[0];
        $century = $centuryDigit === 2 ? 1900 : 2000;
        $year = $century + (int) substr($id, 1, 2);
        $month = (int) substr($id, 3, 2);
        $day = (int) substr($id, 5, 2);

        if (! checkdate($month, $day, $year)) {
            throw new InvalidArgumentException('Egyptian National ID contains an invalid birth date.');
        }

        $govCode = substr($id, 7, 2);
        $gov = self::GOVERNORATES[$govCode] ?? null;
        if ($gov === null) {
            throw new InvalidArgumentException("Unknown Egyptian governorate code [{$govCode}].");
        }

        $birthDate = sprintf('%04d-%02d-%02d', $year, $month, $day);
        $dob = new DateTimeImmutable($birthDate);
        $now = $referenceDate ?? new DateTimeImmutable('today');

        if ($dob > $now) {
            throw new InvalidArgumentException('Egyptian National ID birth date cannot be in the future.');
        }

        $genderDigit = (int) $id[12];
        $gender = ($genderDigit % 2 === 1) ? 'male' : 'female';

        return new EgyptIdInfo(
            id: $id,
            birthDate: $birthDate,
            century: $century,
            governorateCode: $govCode,
            governorateAr: $gov['ar'],
            governorateEn: $gov['en'],
            gender: $gender,
            age: $dob->diff($now)->y,
        );
    }
}
