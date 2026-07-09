<?php

namespace App;

class Helpers
{
    public static function slugify(string $value): string
    {
        return strtolower(preg_replace('/[^a-z0-9]+/i', '-', $value));
    }
}
