<?php

namespace App\Services\Sabteahval;

/**
 * Output of the getEstelam3 service. The "raw" field keeps the whole "return" node so that any
 * field not explicitly modeled here is still reachable.
 */
class EstelamResult
{
    public function __construct(
        public readonly bool $result,
        public readonly string $message,
        public readonly ?string $exceptionMessageRaw,
        public readonly ?int $nin,
        public readonly ?string $name,
        public readonly ?string $family,
        public readonly ?string $fatherName,
        public readonly ?string $birthDate,
        public readonly ?int $gender,
        public readonly ?int $deathStatus,
        public readonly ?string $deathDate,
        public readonly ?string $conversationId,
        public readonly array $raw,
    ) {
    }

    public static function fromReturnNode(array $return): self
    {
        return new self(
            result: filter_var($return['Result'] ?? $return['result'] ?? false, FILTER_VALIDATE_BOOLEAN),
            message: $return['Message'] ?? $return['message'] ?? '',
            exceptionMessageRaw: $return['exceptionMessage'] ?? null,
            nin: isset($return['nin']) ? (int) $return['nin'] : null,
            name: $return['name'] ?? null,
            family: $return['family'] ?? null,
            fatherName: $return['fatherName'] ?? null,
            birthDate: isset($return['birthDate']) ? (string) $return['birthDate'] : null,
            gender: isset($return['gender']) ? (int) $return['gender'] : null,
            deathStatus: isset($return['deathStatus']) ? (int) $return['deathStatus'] : null,
            deathDate: $return['deathDate'] ?? null,
            conversationId: $return['conversationId'] ?? null,
            raw: $return,
        );
    }

    /**
     * NOTE: in observed getEstelam3 replies a living person has deathStatus = 1 and no deathDate,
     * so this method must not be used to decide whether someone is deceased.
     * NationalIdInquiryController checks deathDate and unexpected status values instead.
     */
    public function isDeceased(): bool
    {
        return $this->deathStatus === 1;
    }

    /**
     * Decodes the JSON list of exception messages (martyr / suspended / cancelled / marked IDs).
     * Each item is an associative array, e.g. ['martyr' => ['code' => '32', 'message' => '...']]
     *
     * @return array<int, array<string, mixed>>
     */
    public function exceptions(): array
    {
        if (empty($this->exceptionMessageRaw)) {
            return [];
        }

        $decoded = json_decode($this->exceptionMessageRaw, true);

        return is_array($decoded) ? $decoded : [];
    }

    public function hasExceptions(): bool
    {
        return $this->exceptions() !== [];
    }

    /**
     * name / family / fatherName / officeName are documented as UTF-8 byte arrays,
     * which appear as base64 in JSON. These helpers return the readable (Persian) text.
     */
    public function nameDecoded(): ?string
    {
        return $this->decodeBase64Utf8($this->name);
    }

    public function familyDecoded(): ?string
    {
        return $this->decodeBase64Utf8($this->family);
    }

    public function fatherNameDecoded(): ?string
    {
        return $this->decodeBase64Utf8($this->fatherName);
    }

    public function officeNameDecoded(): ?string
    {
        return $this->decodeBase64Utf8($this->raw['officeName'] ?? null);
    }

    /** Extra fields available in the raw reply but not modeled in the constructor. */
    public function shenasnameNo(): ?string
    {
        return isset($this->raw['shenasnameNo']) ? (string) $this->raw['shenasnameNo'] : null;
    }

    public function shenasnameSerial(): ?string
    {
        // The provider document spells it both "shenasnameSerial" and "ShenasnameSerial"
        $value = $this->raw['shenasnameSerial'] ?? $this->raw['ShenasnameSerial'] ?? null;

        return $value !== null ? (string) $value : null;
    }

    public function officeCode(): ?string
    {
        return isset($this->raw['officeCode']) ? (string) $this->raw['officeCode'] : null;
    }

    public function bookNo(): ?string
    {
        return isset($this->raw['bookNo']) ? (string) $this->raw['bookNo'] : null;
    }

    public function bookRow(): ?string
    {
        return isset($this->raw['bookRow']) ? (string) $this->raw['bookRow'] : null;
    }

    protected function decodeBase64Utf8(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        $decoded = base64_decode($value, true);

        // If it is not valid base64 (e.g. it was already plain text), return the original value
        return $decoded === false ? $value : $decoded;
    }
}
