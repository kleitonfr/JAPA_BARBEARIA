<?php

namespace App\Support;

class PhoneNormalizer
{
    public static function normalize(string $phone): string
    {
        $phoneWithoutMask = preg_replace('/[^\d]/', '', $phone);
        $phoneTheLastDigit = substr($phoneWithoutMask, -11);
        $phoneLength = strlen($phoneTheLastDigit);
        
        if($phoneLength !== 11) {
            throw new \InvalidArgumentException('O telefone deve ter 11 dígitos.');
        }

        if($phoneTheLastDigit[2] !== '9') {
            throw new \InvalidArgumentException('O nono dígito do telefone deve ser 9.');
        }

        return $phoneTheLastDigit;
    }
}