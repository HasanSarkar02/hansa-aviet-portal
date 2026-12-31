<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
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
        $q = Activity::where('station_code', $station['code']);
        if ($s = $request->input('q')) {
            $q->where(function ($w) use ($s) {
                $w->where('flight_number', 'like', "%$s%")
                    ->orWhere('operator', 'like', "%$s%")
                    ->orWhere('aircraft_reg', 'like', "%$s%")
                    ->orWhere('tech_log', 'like', "%$s%")
                    ->orWhere('sector', 'like', "%$s%");
            });
        }
        $filters = [];
        $filterable = ['flight_date', 'flight_number', 'operator', 'aircraft_reg', 'aircraft_type', 'sta_gmt', 'ata_gmt', 'std_gmt', 'atd_gmt', 'time_elapsed', 'oil_uplift', 'hyd_uplift', 'sector', 'defects', 'etops', 'daily_check', 'weekly_check', 'tech_log', 'extra_services', 'cs_mh', 'mex_mh', 'remarks'];
        foreach ((array) $request->input('filter', []) as $col => $val) {
            if (! in_array($col, $filterable, true)) continue;
            $val = trim((string) $val);
            if ($val === '' || strtolower($val) === 'all') continue;
            $filters[$col] = $val;
            if ($col === 'flight_date') {
                $q->whereDate('flight_date', $val);
            } else {
                $q->where($col, 'like', "%$val%");
            }
        }
        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [10, 20, 50, 100], true)) $perPage = 10;
        $rows = $q->orderBy('flight_date', 'desc')->orderBy('id', 'desc')->paginate($perPage)->withQueryString();

        return view('activity.index', ['station' => $station, 'rows' => $rows, 'q' => $request->input('q'), 'filters' => $filters, 'perPage' => $perPage]);
    }

    public function export(string $code)
    {
        $station = $this->station($code);
        $rows = Activity::where('station_code', $station['code'])->orderBy('flight_date', 'desc')->get();
        $headers = ['Flight Date', 'Flight Number', 'Operator', 'Aircraft Reg', 'Aircraft Type', 'STA GMT', 'ATA GMT', 'STD GMT', 'ATD GMT', 'Time Elapsed', 'Oil Uplift', 'Hyd Uplift', 'Sector', 'Defects', 'ETOPS', 'Daily Check', 'Weekly Check', 'Tech Log', 'Extra Services', 'CS M/H', 'MEX M/H', 'Remarks'];
        $out = fopen('php://temp', 'r+');
        fputcsv($out, $headers);
        foreach ($rows as $r) {
            fputcsv($out, [$r->flight_date?->format('Y-m-d'), $r->flight_number, $r->operator, $r->aircraft_reg, $r->aircraft_type, $r->sta_gmt, $r->ata_gmt, $r->std_gmt, $r->atd_gmt, $r->time_elapsed, $r->oil_uplift, $r->hyd_uplift, $r->sector, $r->defects, $r->etops, $r->daily_check, $r->weekly_check, $r->tech_log, $r->extra_services, $r->cs_mh, $r->mex_mh, $r->remarks]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="dac-activity.csv"',
        ]);
    }

    public function create(string $code)
    {
        return view('activity.form', ['station' => $this->station($code), 'row' => new Activity(['station_code' => $code])]);
    }

    public function store(Request $request, string $code)
    {
        $station = $this->station($code);
        $data = $this->validated($request);
        $data['station_code'] = $station['code'];
        Activity::create($data);

        return redirect("/stations/{$station['code']}/activity")->with('ok', 'Activity saved.');
    }

    public function edit(string $code, Activity $activity)
    {
        return view('activity.form', ['station' => $this->station($code), 'row' => $activity]);
    }

    public function update(Request $request, string $code, Activity $activity)
    {
        $activity->update($this->validated($request));

        return redirect("/stations/{$code}/activity")->with('ok', 'Activity updated.');
    }

    public function destroy(string $code, Activity $activity)
    {
        $activity->delete();

        return redirect("/stations/{$code}/activity")->with('ok', 'Activity deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'flight_date' => 'required|date', 'flight_number' => 'nullable|string|max:50',
            'operator' => 'nullable|string|max:100', 'aircraft_reg' => 'nullable|string|max:50',
            'aircraft_type' => 'nullable|string|max:50', 'sta_gmt' => 'nullable|string|max:20',
            'ata_gmt' => 'nullable|string|max:20', 'std_gmt' => 'nullable|string|max:20',
            'atd_gmt' => 'nullable|string|max:20', 'time_elapsed' => 'nullable|string|max:20',
            'oil_uplift' => 'nullable|string|max:50', 'hyd_uplift' => 'nullable|string|max:50',
            'sector' => 'nullable|string|max:50', 'defects' => 'nullable|string|max:255',
            'etops' => 'nullable|string|max:50', 'daily_check' => 'nullable|string|max:50',
            'weekly_check' => 'nullable|string|max:50', 'tech_log' => 'nullable|string|max:50',
            'extra_services' => 'nullable|string|max:255', 'cs_mh' => 'nullable|string|max:20',
            'mex_mh' => 'nullable|string|max:20', 'remarks' => 'nullable|string',
        ]);
    }
}
