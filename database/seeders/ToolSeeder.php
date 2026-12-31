<?php

namespace Database\Seeders;

use App\Models\Tool;
use Illuminate\Database\Seeder;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['AH-001', 'SCA-3000-0001', 'DIGITAL SHOCK ABSORBER TESTER', 'Digital shock absorber tester', 'SN-1001', 'Stored', 'A320', 'Tool Store Rack 1-B', 'N/A', '2026-04-29', '2027-04-18', 'N/A', 'Certificate of conformance', 'N/A'],
            ['AH-015', 'KSQ-2001', 'TORQUE WRENCH 200NM', 'Torque wrench', 'SN-1015', 'Stored', 'B787', 'Tool Store Rack 2-B', 'N/A', '2026-03-15', '2027-03-15', 'N/A', 'Certificate of conformance', 'N/A'],
            ['AH-002', 'SCA-3000-0002', 'HYDRAULIC PRESSURE TESTER', 'Hydraulic pressure tester', 'SN-1002', 'Stored', 'A320', 'Tool Store Rack 1-A', 'N/A', '2026-05-10', '2027-05-10', 'N/A', 'Certificate of conformance', 'N/A'],
            ['AH-003', 'MUL-1002', 'MULTIMETER DIGITAL', 'Digital multimeter', 'SN-1003', 'In Use', 'A320', 'Tool Store Rack 1-C', 'N/A', '2026-06-01', '2027-06-01', 'N/A', 'Certificate of conformance', 'N/A'],
            ['AH-004', 'BOR-4001', 'BORESCOPE 4MM', 'Borescope', 'SN-1004', 'Stored', 'B737', 'Tool Store Rack 2-A', 'N/A', '2026-02-20', '2027-02-20', 'Annual', 'Certificate of conformance', 'N/A'],
            ['AH-005', 'JCK-5001', 'AIRCRAFT JACK 15T', 'Aircraft jack', 'SN-1005', 'Stored', 'A320', 'Hangar Bay 1', 'N/A', '2026-01-12', '2027-01-12', 'N/A', 'Certificate of conformance', 'N/A'],
            ['AH-006', 'TST-6001', 'PITOT STATIC TESTER', 'Pitot static tester', 'SN-1006', 'Stored', 'A320', 'Tool Store Rack 3-A', 'N/A', '2026-07-08', '2027-07-08', 'N/A', 'Certificate of conformance', 'N/A'],
            ['AH-007', 'CRP-7001', 'CRIMPING TOOL SET', 'Crimping tool set', 'SN-1007', 'Stored', 'General', 'Tool Store Rack 1-D', 'N/A', '2026-04-01', '2027-04-01', 'N/A', 'N/A', 'N/A'],
            ['AH-008', 'LFT-8001', 'ENGINE SLING', 'Engine sling', 'SN-1008', 'Stored', 'B787', 'Hangar Bay 2', 'N/A', '2026-05-22', '2027-05-22', 'N/A', 'Certificate of conformance', 'N/A'],
            ['AH-009', 'VIB-9001', 'VIBRATION ANALYSER', 'Vibration analyser', 'SN-1009', 'In Calibration', 'A320', 'Calibration Lab', 'N/A', '2026-08-14', '2027-08-14', 'N/A', 'Certificate of conformance', 'N/A'],
            ['AH-010', 'OIL-1001', 'OIL SAMPLING KIT', 'Oil sampling kit', 'SN-1010', 'Stored', 'General', 'Tool Store Rack 2-C', 'N/A', '2026-09-01', '2027-09-01', 'N/A', 'N/A', 'N/A'],
            ['AH-011', 'NIT-1101', 'NITROGEN CART', 'Nitrogen cart', 'SN-1011', 'Stored', 'A320', 'Ramp Store', 'N/A', '2026-03-30', '2027-03-30', 'N/A', 'Certificate of conformance', 'N/A'],
        ];

        foreach ($rows as [$toolNo, $control, $spec, $desc, $serial, $status, $app, $pos, $domain, $cal, $due, $periodic, $cert, $remarks]) {
            Tool::create([
                'station_code' => 'DAC', 'tool_no' => $toolNo, 'control_no' => $control,
                'specification' => $spec, 'part_description' => $desc, 'serial_no' => $serial,
                'status' => $status, 'application' => $app, 'position' => $pos, 'domain' => $domain,
                'calibration_date' => $cal, 'due_date' => $due,
                'periodic_maintenance' => $periodic, 'certificates' => $cert, 'remarks' => $remarks,
            ]);
        }
    }
}
