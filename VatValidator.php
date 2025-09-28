<?php
class VatValidator
{
    public const STATUS_VALID = 'VALID';
    public const STATUS_INVALID = 'INVALID';
    public const STATUS_CORRECTED = 'CORRECTED';

    /* Validates Italian VAT numbers.
     * A valid VAT number starts with 'IT' followed by 11 digits.
     * If it starts with just 11 digits, it can be corrected by adding 'IT' prefix.
     * Any other format is considered invalid.
     */
    public static function validate($vatNumber)
    {
        $cleanVatNumber = trim($vatNumber);
        $result = [
            'original' => $cleanVatNumber,
            'status' => '', // 'VALID', 'CORRECTED', 'INVALID'
            'corrected' => null,
            'error' => null
        ];

        if (preg_match('/^IT\d{11}$/', $cleanVatNumber)) {
            $result['status'] = self::STATUS_VALID;
        } elseif (preg_match('/^\d{11}$/', $cleanVatNumber)) {
            $result['status'] = self::STATUS_CORRECTED;
            $result['corrected'] = "IT$cleanVatNumber";
        } else {
            $result['status'] = self::STATUS_INVALID;
            $result['error'] = self::getInvalidReason($cleanVatNumber);
        }

        return $result;
    }

    private static function getInvalidReason($vatNumber)
    {
        if (empty($vatNumber)) {
            return "VAT number is empty.";
        }

        if (strlen($vatNumber) > 13) {
            return "VAT number exceeds maximum length of 13 characters.";
        }

        if (strlen($vatNumber) < 11) {
            return "VAT number must be at least 11 digits long.";
        }

        if(!str_starts_with($vatNumber, 'IT') && strlen($vatNumber) != 11) {
            return "VAT number must start with 'IT' or be 11 digits long.";
        }
        
        if (!preg_match('/^IT\d{11}$/', $vatNumber) && !preg_match('/^\d{11}$/', $vatNumber)) {
            return "VAT number must start with 'IT' followed by 11 digits or just be 11 digits.";
        }

        return "Unknown format error.";
    }
}