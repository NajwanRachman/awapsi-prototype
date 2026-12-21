<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Pilihan jumlah data per halaman yang diizinkan di seluruh modul.
     *
     * @var array<int, int>
     */
    protected const ALLOWED_PER_PAGE = [5, 10, 15, 25, 50, 100];

    protected function resolvePerPage(Request $request, int $default = 10, string $param = 'per_page'): int
    {
        $value = (int) $request->input($param, $default);

        return in_array($value, self::ALLOWED_PER_PAGE, true) ? $value : $default;
    }

    protected function resolveSearch(Request $request, string $param = 'q'): ?string
    {
        $value = $request->string($param)->trim()->value();

        return $value !== '' ? $value : null;
    }
}
