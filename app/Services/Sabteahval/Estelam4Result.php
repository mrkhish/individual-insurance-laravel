<?php

namespace App\Services\Sabteahval;

/** Parsed getEstelam4 response (never logged, it contains personal data). */
final class Estelam4Result
{
    public function __construct(
        public readonly string $nin,
        public readonly ?string $name,
        public readonly ?string $family,
        public readonly ?string $fatherName,
        public readonly ?int $gender,          // 0 = female, 1 = male (per the service document table)
        public readonly ?string $birthDate,    // YYYYMMDD
        public readonly ?int $deathStatus,     // 0 = alive, 1 = deceased
        public readonly ?string $shenasnameNo,
        public readonly ?string $officeCode,
        public readonly ?string $zipcode,
        public readonly array $exceptions,     // list of exception codes/messages
        public readonly ?string $traceId,
    ) {}

    public function isDeceased(): bool { return $this->deathStatus === 1; }
    public function hasExceptions(): bool { return $this->exceptions !== []; }
    public function genderLabel(): ?string
    {
        return match ($this->gender) { 0 => 'زن', 1 => 'مرد', default => null };
    }

    /** Only the fields the front end needs */
    public function toPublicArray(): array
    {
        return [
            'name'        => $this->name,
            'family'      => $this->family,
            'father_name' => $this->fatherName,
            'gender'      => $this->genderLabel(),
            'birth_date'  => $this->birthDate,
        ];
    }
}
