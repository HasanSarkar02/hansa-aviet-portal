<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use Illuminate\Http\Request;

class ToolController extends Controller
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
        $q = Tool::where('station_code', $station['code']);
        if ($s = $request->input('q')) {
            $q->where(function ($w) use ($s) {
                $w->where('tool_no', 'like', "%$s%")->orWhere('part_description', 'like', "%$s%")
                    ->orWhere('serial_no', 'like', "%$s%")->orWhere('control_no', 'like', "%$s%");
            });
        }
        $rows = $q->orderBy('tool_no')->paginate(10)->withQueryString();

        return view('tools.index', ['station' => $station, 'rows' => $rows, 'q' => $request->input('q')]);
    }

    public function create(string $code)
    {
        return view('tools.form', ['station' => $this->station($code), 'row' => new Tool(['station_code' => $code])]);
    }

    public function store(Request $request, string $code)
    {
        $station = $this->station($code);
        $data = $this->validated($request);
        $data['station_code'] = $station['code'];
        Tool::create($data);

        return redirect("/stations/{$station['code']}/tools")->with('ok', 'Tool saved.');
    }

    public function edit(string $code, Tool $tool)
    {
        return view('tools.form', ['station' => $this->station($code), 'row' => $tool]);
    }

    public function update(Request $request, string $code, Tool $tool)
    {
        $tool->update($this->validated($request));

        return redirect("/stations/{$code}/tools")->with('ok', 'Tool updated.');
    }

    public function destroy(string $code, Tool $tool)
    {
        $tool->delete();

        return redirect("/stations/{$code}/tools")->with('ok', 'Tool deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'tool_no' => 'required|string|max:50', 'control_no' => 'nullable|string|max:100',
            'specification' => 'nullable|string|max:255', 'part_description' => 'nullable|string|max:255',
            'serial_no' => 'nullable|string|max:100', 'status' => 'nullable|string|max:50',
            'application' => 'nullable|string|max:100', 'position' => 'nullable|string|max:100',
            'domain' => 'nullable|string|max:100', 'calibration_date' => 'nullable|date',
            'due_date' => 'nullable|date', 'periodic_maintenance' => 'nullable|string|max:100',
            'certificates' => 'nullable|string|max:255', 'remarks' => 'nullable|string',
        ]);
    }
}
