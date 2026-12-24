<?php

declare(strict_types=1);

namespace MohmadDev\EgyptId\DTOs;

final class EgyptIdInfo
{
    public function __construct(
        public readonly string $id,
        public readonly string $birthDate,
        public readonly int $century,
        public readonly string $governorateCode,
        public readonly string $governorateAr,
        public readonly string $governorateEn,
        public readonly string $gender,
        public readonly int $age,
    ) {
    }
}
