<?php

namespace Wissal\UrlShortener\Services;

class ShortCodeService
{
    public function generate(int $length = 6): string
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        $code = '';

        for ($i = 0; $i < $length; $i++) {
            $randomIndex = random_int(0, strlen($characters) - 1);
            $code .= $characters[$randomIndex];
        }

        return $code;
    }
}