<?php

namespace Tests\Unit;

use App\Support\Countries;
use PHPUnit\Framework\TestCase;

class CountriesTest extends TestCase
{
    public function test_names_fit_the_nationality_column_and_include_common_countries(): void
    {
        $names = Countries::names();

        $this->assertGreaterThanOrEqual(190, count($names));
        $this->assertContains('España', $names);
        $this->assertContains('República Dominicana', $names);

        foreach ($names as $name) {
            $this->assertLessThanOrEqual(Countries::MAX_LENGTH, mb_strlen($name));
        }
    }

    public function test_code_accepts_an_iso_code_or_a_spanish_name(): void
    {
        $this->assertSame('ES', Countries::code('ES'));
        $this->assertSame('ES', Countries::code('España'));
        $this->assertSame('ES', Countries::code('espana'));
        $this->assertSame('DO', Countries::code('República Dominicana'));
        $this->assertNull(Countries::code('Marte'));
        $this->assertNull(Countries::code(''));
    }
}
