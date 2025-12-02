<?php

namespace App;

/**
 * Clasă simplă pentru operații matematice de bază
 */
class Calculator
{
    /**
     * Adună două numere
     */
    public function add(float $a, float $b): float
    {
        return $a + $b;
    }

    /**
     * Scade două numere
     */
    public function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    /**
     * Înmulțește două numere
     */
    public function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    /**
     * Împarte două numere
     * @throws \InvalidArgumentException dacă b este 0
     */
    public function divide(float $a, float $b): float
    {
        if ($b == 0) {
            throw new \InvalidArgumentException("Diviziunea la zero nu este permisă");
        }
        return $a / $b;
    }

    /**
     * Calculează puterea unui număr
     */
    public function power(float $base, float $exponent): float
    {
        return pow($base, $exponent);
    }
}

