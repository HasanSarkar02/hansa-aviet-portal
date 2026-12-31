<?php

namespace App\Http\Controllers;

class StationController extends Controller
{
    public static function stations(): array
    {
        return config('stations');
    }

    public static function find(string $code): ?array
    {
        foreach (self::stations() as $s) {
            if ($s['code'] === strtoupper($code)) {
                return $s;
            }
        }

        return null;
    }

    public function dashboard()
    {
        return view('dashboard.index');
    }

    public function index()
    {
        return view('stations.index', ['stations' => self::stations()]);
    }

    public function show(string $code)
    {
        $station = self::find($code);
        abort_if(! $station, 404);

        return view('stations.show', ['station' => $station]);
    }

    public function notInDemo(string $page)
    {
        return view('stations.not-in-demo', ['page' => ucfirst($page)]);
    }
}
