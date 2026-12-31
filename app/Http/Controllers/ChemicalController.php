<?php

namespace App\Http\Controllers;

use App\Models\Chemical;
use Illuminate\Http\Request;

class ChemicalController extends Controller
{
    private function station(string $code): array
    {
        $station = StationController::find($code);
        abort_if(! $station, 404);

        return $station;
    }

    public function index(Request $request, string $code)
    {
        $station = $this->station($code);
        $q = Chemical::where('station_code', $station['code']);
        if ($s = $request->input('q')) {
            $q->where(function ($w) use ($s) {
                $w->where('control_no', 'like', "%$s%")->orWhere('part_description', 'like', "%$s%")
                    ->orWhere('vendor', 'like', "%$s%")->orWhere('lot_batch_no', 'like', "%$s%");
            });
        }
        $filters = [];
        $filterable = ['control_no', 'specification', 'part_description', 'status', 'serial_no', 'lot_batch_no', 'applicable', 'quantity', 'use_date', 'vendor', 'position', 'msds'];
        foreach ((array) $request->input('filter', []) as $col => $val) {
            if (! in_array($col, $filterable, true)) continue;
            $val = trim((string) $val);
            if ($val === '' || strtolower($val) === 'all') continue;
            $filters[$col] = $val;
            if (str_ends_with($col, '_date')) {
                $q->whereDate($col, $val);
            } else {
                $q->where($col, 'like', "%$val%");
            }
        }
        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [10, 20, 50, 100], true)) $perPage = 10;
        $rows = $q->orderBy('control_no')->paginate($perPage)->withQueryString();

        return view('chemicals.index', ['station' => $station, 'rows' => $rows, 'q' => $request->input('q'), 'filters' => $filters, 'perPage' => $perPage]);
    }

    public function create(string $code)
    {
        return view('chemicals.form', ['station' => $this->station($code), 'row' => new Chemical(['station_code' => $code])]);
    }

    public function store(Request $request, string $code)
    {
        $station = $this->station($code);
        $data = $this->validated($request);
        $data['station_code'] = $station['code'];
        Chemical::create($data);

        return redirect("/stations/{$station['code']}/chemicals")->with('ok', 'Chemical saved.');
    }

    public function edit(string $code, Chemical $chemical)
    {
        return view('chemicals.form', ['station' => $this->station($code), 'row' => $chemical]);
    }

    public function update(Request $request, string $code, Chemical $chemical)
    {
        $chemical->update($this->validated($request));

        return redirect("/stations/{$code}/chemicals")->with('ok', 'Chemical updated.');
    }

    public function destroy(string $code, Chemical $chemical)
    {
        $chemical->delete();

        return redirect("/stations/{$code}/chemicals")->with('ok', 'Chemical deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'control_no' => 'nullable|string|max:50', 'specification' => 'nullable|string|max:255',
            'part_description' => 'nullable|string|max:255', 'status' => 'nullable|string|max:50',
            'serial_no' => 'nullable|string|max:100', 'lot_batch_no' => 'nullable|string|max:100',
            'applicable' => 'nullable|string|max:100', 'quantity' => 'nullable|string|max:50',
            'use_date' => 'nullable|date', 'vendor' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100', 'msds' => 'nullable|string|max:255',
        ]);
    }
}
