<?php

declare(strict_types=1);

namespace Tests\CpfValidator;

use BernardinoSlv\CpfValidator\CpfValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CpfValidatorTest extends TestCase
{
    #[DataProvider('invalidCpfProvider')]
    public function test_is_valid_method_with_invalid_cpf(string $cpf): void 
    {
        $this->assertFalse(CpfValidator::isValid($cpf));
    }

    #[DataProvider("validCpfProvider")]
    public function test_is_valid_method(string $cpf): void
    {   
        $this->assertTrue(CpfValidator::isValid($cpf));
    }

    public static function validCpfProvider(): array 
    {
        return [
            ['529.982.247-25'],
            ['168.995.350-09'],
            ['111.444.777-35'],
            ['935.411.347-80'],
            ['286.255.878-87'],
            ['746.824.890-70'],
            ['398.475.120-06'],
            ['453.178.287-91'],
            ['601.424.850-04'],
            ['714.602.380-01'],
        ];
    }

    public static function invalidCpfProvider(): array 
    {
        return [
            ["000.000.000-00"],
            ["111.111.111-11"],
            ["222.222.222-22"],
            ["333.333.333-33"],
            ["444.444.444-44"],
            ["555.555.555-55"],
            ["666.666.666-66"],
            ["777.777.777-77"],
            ["888.888.888-88"],
            ["999.999.999-99"],
            ["123.456.789-00"],
            ["987.654.321-01"],
            ["111.222.333-44"],
            ["123.123.123-12"],
            ["999.888.777-66"],
        ];
    }
}