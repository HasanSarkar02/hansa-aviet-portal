<?php

namespace Database\Seeders;

use App\Models\Part;
use Illuminate\Database\Seeder;

class PartSeeder extends Seeder
{
    public function run(): void
    {
        $first = [
            ['3041-10528AC', 'O-Ring', 'Serviceable', 6, null, '2027-10-31', 'Bonded Store Rack 1-4-3', null, null, 'Authorized Release Certificate (8130-3)', 'Customer Property'],
            ['01840-307', 'Upper Separator Assy/Basket', 'Serviceable', 1, 1, null, 'Bonded Store Rack 1-4-1', null, null, 'Authorized Release Certificate (8130-3)', null],
            ['01896-303', 'Lower Separator Assy', 'Serviceable', 1, 1, null, 'Bonded Store Rack 1-4-2', null, null, 'Authorized Release Certificate (8130-3)', null],
            ['1-698-29', 'PACK SENSOR', 'Serviceable', 2, 1, null, 'Bonded Store Rack 2-1-1', null, null, 'Authorized Release Certificate (8130-3)', null],
            ['10-1-873-043-2', 'IGNITION EXCITER', 'Serviceable', 1, 1, null, 'Bonded Store Rack 2-1-2', null, null, 'Authorized Release Certificate (8130-3)', null],
            ['10204-119', "O'Ring", 'Serviceable', 8, 2, null, 'Bonded Store Rack 1-4-4', null, null, 'Authorized Release Certificate (8130-3)', null],
            ['10237-1', 'COLLAR', 'Serviceable', 5, 2, null, 'Bonded Store Rack 2-2-1', null, null, 'Authorized Release Certificate (8130-3)', null],
            ['107462-1', 'BLEED AIR REGULATOR', 'Serviceable', 1, 1, null, 'Bonded Store Rack 2-2-2', null, null, 'Authorized Release Certificate (8130-3)', null],
            ['126-38-9', 'Connector-Circular', 'Serviceable', 3, 1, null, 'Bonded Store Rack 2-3-1', null, null, 'Authorized Release Certificate (8130-3)', null],
        ];

        foreach ($first as [$no, $desc, $status, $qty, $min, $due, $pos, $serial, $lot, $cert, $remarks]) {
            Part::create([
                'station_code' => 'DAC', 'part_no' => $no, 'part_description' => $desc,
                'status' => $status, 'actual_qty' => $qty, 'minimum_qty' => $min,
                'due_date' => $due, 'position' => $pos, 'serial_no' => $serial,
                'lot_batch_no' => $lot, 'certificate' => $cert, 'remarks' => $remarks,
            ]);
        }

        $descs = ['O-Ring', 'Seal', 'Bolt Set', 'Washer', 'Filter Element', 'Sensor', 'Valve', 'Gasket', 'Connector', 'Bracket', 'Hose Assembly', 'Lamp', 'Fuse', 'Relay', 'Bearing'];
        for ($i = 9; $i < 208; $i++) {
            Part::create([
                'station_code' => 'DAC',
                'part_no' => sprintf('%05d-%03d', 20000 + $i, $i),
                'part_description' => $descs[$i % count($descs)],
                'status' => ($i % 9 === 0) ? 'Unserviceable' : 'Serviceable',
                'actual_qty' => 1 + ($i % 9),
                'minimum_qty' => 1,
                'due_date' => ($i % 4 === 0) ? '2027-10-31' : null,
                'position' => 'Bonded Store Rack ' . (1 + ($i % 3)) . '-' . (1 + ($i % 5)) . '-' . (1 + ($i % 4)),
                'serial_no' => null,
                'lot_batch_no' => 'LOT-' . (1000 + $i),
                'certificate' => 'Authorized Release Certificate (8130-3)',
                'remarks' => null,
            ]);
        }
    }
}
