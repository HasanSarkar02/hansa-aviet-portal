<?php

namespace App\Http\Controllers;

use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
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
        $q = Part::where('station_code', $station['code']);
        if ($s = $request->input('q')) {
            $q->where(function ($w) use ($s) {
                $w->where('part_no', 'like', "%$s%")->orWhere('part_description', 'like', "%$s%")
                    ->orWhere('certificate', 'like', "%$s%");
            });
        }
        $filters = [];
        $filterable = ['part_no', 'part_description', 'status', 'actual_qty', 'minimum_qty', 'due_date', 'position', 'serial_no', 'lot_batch_no', 'certificate', 'remarks'];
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
        $rows = $q->orderBy('part_no')->paginate($perPage)->withQueryString();

        return view('parts.index', ['station' => $station, 'rows' => $rows, 'q' => $request->input('q'), 'filters' => $filters, 'perPage' => $perPage]);
    }

    public function create(string $code)
    {
        return view('parts.form', ['station' => $this->station($code), 'row' => new Part(['station_code' => $code])]);
    }

    public function store(Request $request, string $code)
    {
        $station = $this->station($code);
        $data = $this->validated($request);
        $data['station_code'] = $station['code'];
        Part::create($data);

        return redirect("/stations/{$station['code']}/parts")->with('ok', 'Part saved.');
    }

    public function edit(string $code, Part $part)
    {
        return view('parts.form', ['station' => $this->station($code), 'row' => $part]);
    }

    public function update(Request $request, string $code, Part $part)
    {
        $part->update($this->validated($request));

        return redirect("/stations/{$code}/parts")->with('ok', 'Part updated.');
    }

    public function destroy(string $code, Part $part)
    {
        $part->delete();

        return redirect("/stations/{$code}/parts")->with('ok', 'Part deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'part_no' => 'required|string|max:100', 'part_description' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50', 'actual_qty' => 'nullable|integer',
            'minimum_qty' => 'nullable|integer', 'due_date' => 'nullable|date',
            'position' => 'nullable|string|max:100', 'serial_no' => 'nullable|string|max:100',
            'lot_batch_no' => 'nullable|string|max:100', 'certificate' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
        ]);
        // Demo: store only the uploaded file names, no real file storage.
        if ($request->hasFile('certificate1')) {
            $data['certificate1'] = $request->file('certificate1')->getClientOriginalName();
        }
        if ($request->hasFile('certificate2')) {
            $data['certificate2'] = $request->file('certificate2')->getClientOriginalName();
        }

        return $data;
    }
}
