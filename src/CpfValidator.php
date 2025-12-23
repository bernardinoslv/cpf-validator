<?php

declare(strict_types=1);

namespace BernardinoSlv\CpfValidator;

class CpfValidator
{   
    public static function isValid(string $cpf): bool 
    {
        $cpf = preg_replace("/\D/", "", $cpf);
        if (preg_match("/(\\d)\\1{10,}/", $cpf)) {
            return false;
        } elseif (strlen($cpf) !== 11) {
            return false;
        } else if (!self::firstDigitIsValid($cpf) || !self::secondaryDigitIsValid($cpf)) {
            return false;
        }
        return true;
    }

    protected static function firstDigitIsvalid(string $cpf): bool 
    {
        $sum = 0;

        for ($index = 10; $index >= 2; $index--) {
            $sum += substr($cpf, 10 - $index, 1) * ($index);
        }
        $restDivision = $sum % 11;
        $div1 = intval(substr($cpf, 9, 1));
        if ($restDivision <= 1 && $div1 === 0) {
            return true;
        } else if ($restDivision > 1 && $div1 === (11 - $restDivision)) {
            return true;
        }
        return false;
    }

    protected static function secondaryDigitIsValid(string $cpf): bool 
    {
        $sum = 0;

        for ($index = 11; $index >= 2; $index--) {
            $sum += substr($cpf, 11 - $index, 1) * ($index);
        }
        $restDivision = $sum % 11;
        $div2 = intval(substr($cpf, 10, 1));
        if ($restDivision <= 1 && $div2 == 0) {
            return true;
        } else if ($restDivision > 1 && $div2 === (11 - $restDivision)) {
            return true;
        }
        return false;
    }
}