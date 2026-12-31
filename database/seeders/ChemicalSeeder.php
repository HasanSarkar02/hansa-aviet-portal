<?php

namespace Database\Seeders;

use App\Models\Chemical;
use Illuminate\Database\Seeder;

class ChemicalSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['CHM-001', 'EYE WASH', 'Eye Irrigation Fluid', 'Serviceable', 'SN-C001', 'LOT-2026-001', 'A320 / B737', '12', '2026-10-01', 'Aviation Supplies Ltd', 'Bonded Store Rack 1-1-1', 'MSDS-EYE-001.pdf'],
            ['CHM-002', 'INSECTICIDE', 'Aircraft Insecticide Spray 400ml', 'Serviceable', 'SN-C002', 'LOT-2026-002', 'All Types', '24', '2026-10-02', 'AeroChem Trading', 'Bonded Store Rack 1-1-2', 'MSDS-INS-002.pdf'],
            ['CHM-003', 'HAND WASH', 'Hand Wash', 'Serviceable', 'SN-C003', 'LOT-2026-003', 'General', '30', '2026-10-03', 'Aviation Supplies Ltd', 'Store Shelf A', 'MSDS-HW-003.pdf'],
            ['CHM-004', 'HYD FLUID', 'AEROSHELL FLUID 41', 'Serviceable', 'SN-C004', 'LOT-2026-004', 'A320', '8', '2026-10-05', 'Shell Aviation', 'Bonded Store Rack 1-2-1', 'MSDS-AER-004.pdf'],
            ['CHM-005', 'PETROLEUM', 'Petroleum Jelly', 'Serviceable', 'SN-C005', 'LOT-2026-005', 'General', '10', '2026-10-06', 'AeroChem Trading', 'Store Shelf B', 'MSDS-PET-005.pdf'],
            ['CHM-006', 'CLEANER', 'Aircraft Surface Cleaner', 'Serviceable', 'SN-C006', 'LOT-2026-006', 'All Types', '18', '2026-10-07', 'Aviation Supplies Ltd', 'Store Shelf A', 'MSDS-CLN-006.pdf'],
            ['CHM-007', 'LUBRICANT', 'Aeroshell Grease 33', 'Serviceable', 'SN-C007', 'LOT-2026-007', 'A320', '6', '2026-10-08', 'Shell Aviation', 'Bonded Store Rack 1-2-2', 'MSDS-GRS-007.pdf'],
            ['CHM-008', 'SEALANT', 'Fuel Tank Sealant', 'Serviceable', 'SN-C008', 'LOT-2026-008', 'B737', '4', '2026-10-09', 'AeroChem Trading', 'Bonded Store Rack 1-3-1', 'MSDS-SEA-008.pdf'],
            ['CHM-009', 'ADHESIVE', 'Structural Adhesive', 'Serviceable', 'SN-C009', 'LOT-2026-009', 'A320', '5', '2026-10-10', 'Aviation Supplies Ltd', 'Bonded Store Rack 1-3-2', 'MSDS-ADH-009.pdf'],
            ['CHM-010', 'SOLVENT', 'Cleaning Solvent', 'Serviceable', 'SN-C010', 'LOT-2026-010', 'General', '15', '2026-10-11', 'AeroChem Trading', 'Store Shelf C', 'MSDS-SOL-010.pdf'],
            ['CHM-011', 'PAINT', 'Touch-up Paint White', 'Serviceable', 'SN-C011', 'LOT-2026-011', 'All Types', '9', '2026-10-12', 'Aviation Supplies Ltd', 'Store Shelf C', 'MSDS-PNT-011.pdf'],
            ['CHM-012', 'DE-ICER', 'De-icing Fluid Type I', 'Serviceable', 'SN-C012', 'LOT-2026-012', 'All Types', '7', '2026-10-13', 'Shell Aviation', 'Bonded Store Rack 1-4-1', 'MSDS-DEI-012.pdf'],
            ['CHM-013', 'OIL', 'Engine Oil 2197', 'Serviceable', 'SN-C013', 'LOT-2026-013', 'B787', '11', '2026-10-14', 'Shell Aviation', 'Bonded Store Rack 1-4-2', 'MSDS-OIL-013.pdf'],
            ['CHM-014', 'DISINFECT', 'Cabin Disinfectant Spray', 'Serviceable', 'SN-C014', 'LOT-2026-014', 'All Types', '20', '2026-10-15', 'Aviation Supplies Ltd', 'Store Shelf B', 'MSDS-DIS-014.pdf'],
            ['CHM-015', 'GREASE', 'Wheel Bearing Grease', 'Serviceable', 'SN-C015', 'LOT-2026-015', 'A320', '13', '2026-10-16', 'AeroChem Trading', 'Bonded Store Rack 1-5-1', 'MSDS-GRE-015.pdf'],
        ];

        foreach ($rows as [$control, $spec, $desc, $status, $serial, $lot, $app, $qty, $use, $vendor, $pos, $msds]) {
            Chemical::create([
                'station_code' => 'DAC', 'control_no' => $control, 'specification' => $spec,
                'part_description' => $desc, 'status' => $status, 'serial_no' => $serial,
                'lot_batch_no' => $lot, 'applicable' => $app, 'quantity' => $qty,
                'use_date' => $use, 'vendor' => $vendor, 'position' => $pos, 'msds' => $msds,
            ]);
        }
    }
}
