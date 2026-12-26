<?php

namespace App\Services\Sabteahval;

/**
 * Request body of the getEstelam3 / getEstelam3T services.
 * It mirrors the provider document and its curl sample: every field is always sent,
 * with '' as default, in a fixed order.
 */
class EstelamPayload
{
    use HasConsumerCredentialArgs;

    public function __construct(
        public ?string $arg0 = null, // service-client username (leave empty to fill from config)
        public ?string $arg1 = null, // service-client password
        public ?string $arg2 = null, // provider UserId
        public ?string $arg3 = null, // provider SerialId
        public ?string $nin = null,  // national ID — 10-character string with leading zeros
        public ?string $name = null,
        public ?string $family = null,
        public ?string $fatherName = null,
        public ?string $shenasnameSeri = null,
        public string|int|null $shenasnameNo = null,
        public string|int|null $shenasnameSerial = null,
        public ?string $birthDate = null, // 8 digits, Jalali, e.g. 13880608
        public string|int|null $gender = null,
        public ?string $officeName = null,
        public string|int|null $officeCode = null,
        public string|int|null $bookNo = null,
        public string|int|null $bookRow = null,
        public string|int|null $dateHasPostfix = null,
        public string|int|null $nameHasPerfix = null,
        public string|int|null $nameHasPostfix = null,
        public string|int|null $familyHasPerfix = null,
        public string|int|null $familyHasPostfix = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            arg0: $data['arg0'] ?? null,
            arg1: $data['arg1'] ?? null,
            arg2: $data['arg2'] ?? null,
            arg3: $data['arg3'] ?? null,
            nin: $data['nin'] ?? null,
            name: $data['name'] ?? null,
            family: $data['family'] ?? null,
            fatherName: $data['fatherName'] ?? null,
            shenasnameSeri: $data['shenasnameSeri'] ?? null,
            shenasnameNo: $data['shenasnameNo'] ?? null,
            shenasnameSerial: $data['shenasnameSerial'] ?? null,
            birthDate: $data['birthDate'] ?? null,
            gender: $data['gender'] ?? null,
            officeName: $data['officeName'] ?? null,
            officeCode: $data['officeCode'] ?? null,
            bookNo: $data['bookNo'] ?? null,
            bookRow: $data['bookRow'] ?? null,
            dateHasPostfix: $data['dateHasPostfix'] ?? null,
            nameHasPerfix: $data['nameHasPerfix'] ?? null,
            nameHasPostfix: $data['nameHasPostfix'] ?? null,
            familyHasPerfix: $data['familyHasPerfix'] ?? null,
            familyHasPostfix: $data['familyHasPostfix'] ?? null,
        );
    }

    /** Array sent as the JSON request body (order and defaults follow the provider's curl sample). */
    public function toArray(): array
    {
        return [
            'arg0'             => $this->resolveArg(0, $this->arg0),
            'arg1'             => $this->resolveArg(1, $this->arg1),
            'arg2'             => $this->resolveArg(2, $this->arg2),
            'arg3'             => $this->resolveArg(3, $this->arg3),
            'birthDate'        => $this->birthDate ?? '',
            'nin'              => $this->nin ?? '',
            'bookNo'           => $this->bookNo ?? '',
            'fatherName'       => $this->fatherName ?? '',
            'officeName'       => $this->officeName ?? '',
            'familyHasPostfix' => $this->familyHasPostfix ?? '',
            'gender'           => $this->gender ?? '',
            'officeCode'       => $this->officeCode ?? '',
            'shenasnameNo'     => $this->shenasnameNo ?? '',
            'bookRow'          => $this->bookRow ?? '',
            'dateHasPostfix'   => $this->dateHasPostfix ?? '',
            'nameHasPostfix'   => $this->nameHasPostfix ?? '',
            'shenasnameSerial' => $this->shenasnameSerial ?? '',
            'name'             => $this->name ?? '',
            'shenasnameSeri'   => $this->shenasnameSeri ?? '',
            'familyHasPerfix'  => $this->familyHasPerfix ?? '',
            'nameHasPerfix'    => $this->nameHasPerfix ?? '',
            'family'           => $this->family ?? '',
        ];
    }
}
