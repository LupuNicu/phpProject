<?php

namespace App;

/**
 * Clasă pentru operații pe string-uri
 */
class StringHelper
{
    /**
     * Inversează un string
     */
    public function reverse(string $str): string
    {
        return strrev($str);
    }

    /**
     * Convertește un string la majuscule
     */
    public function toUpperCase(string $str): string
    {
        return strtoupper($str);
    }

    /**
     * Convertește un string la minuscule
     */
    public function toLowerCase(string $str): string
    {
        return strtolower($str);
    }

    /**
     * Verifică dacă un string este palindrom
     */
    public function isPalindrome(string $str): bool
    {
        $cleaned = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $str));
        return $cleaned === strrev($cleaned);
    }

    /**
     * Numără cuvintele dintr-un string
     */
    public function wordCount(string $str): int
    {
        return str_word_count($str);
    }
}

