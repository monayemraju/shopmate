<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Slug
{
    public static function make(string $name, string $table): string
    {
        $base = Str::slug($name) ?: 'item';
        $slug = $base;
        $n = 2;

        // একই slug আগে থেকে থাকলে শেষে -2, -3 জুড়ে দেবে
        while (DB::table($table)->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $n;
            $n++;
        }

        return $slug;
    }
}
