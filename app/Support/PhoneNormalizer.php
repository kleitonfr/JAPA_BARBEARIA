<?php

namespace App\Support;

class PhoneNormalizer
{
    public static function normalize(string $phone): string
    {
        $phoneWithoutMask = preg_replace('/[^\d]/', '', $phone);

        if (strlen($phoneWithoutMask) > 11 && substr($phoneWithoutMask, 0, 2) === '55') {
            $CleanPhoneNumber = substr($phoneWithoutMask, 2);
        } else {
            $CleanPhoneNumber = $phoneWithoutMask;
        }

        return $CleanPhoneNumber;
    }
}
