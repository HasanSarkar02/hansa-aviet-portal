<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        // First 10 rows exactly as shown in the Aviet video (Himalaya H9679).
        $first = [
            ['2026-10-30', '9N-ALW', '09:30', '09:30', '10:30', '11:18', '#0000027054', '1.48'],
            ['2026-10-26', '9N-ALX', '09:30', '09:30', '10:30', '10:55', '#0000027040', '1.01'],
            ['2026-10-25', '9N-ALW', '09:30', '09:30', '10:30', '10:42', '#0000027017', '1.11'],
            ['2026-10-24', '9N-ALW', '09:30', '09:30', '10:30', '10:47', '#0000026980', '0.53'],
            ['2026-10-23', '9N-ALW', '09:30', '09:30', '10:30', '11:48', '#0000027013', '0.52'],
            ['2026-10-21', '9N-ALX', '09:30', '09:30', '10:30', '11:20', '#0000027008', '0.41'],
            ['2026-10-19', '9N-ALW', '09:30', '09:30', '10:30', '10:41', '#0000026995', '0.53'],
            ['2026-10-18', '9N-ALW', '09:30', '09:30', '10:30', '11:00', '#0000026993', '1.09'],
            ['2026-10-17', '9N-ALW', '09:30', '09:30', '10:30', '10:48', '#0000027002', '1.33'],
            ['2026-10-16', '9N-ALW', '09:30', '09:30', '10:30', '11:00', '#0000027003', '1.09'],
        ];

        foreach ($first as [$date, $reg, $sta, $ata, $std, $atd, $tech, $cs]) {
            Activity::create([
                'station_code' => 'DAC', 'flight_date' => $date, 'flight_number' => 'H9679',
                'operator' => 'Himalaya Airlines', 'aircraft_reg' => $reg, 'aircraft_type' => 'A320',
                'sta_gmt' => $sta, 'ata_gmt' => $ata, 'std_gmt' => $std, 'atd_gmt' => $atd,
                'time_elapsed' => null, 'oil_uplift' => 'N/A', 'hyd_uplift' => 'N/A',
                'sector' => 'DAC–KTM', 'defects' => 'N/A', 'etops' => 'N/A',
                'daily_check' => 'Yes', 'weekly_check' => 'N/A', 'tech_log' => $tech,
                'extra_services' => 'N/A', 'cs_mh' => $cs, 'mex_mh' => 'N/A',
                'remarks' => 'Transit + Refueling',
            ]);
        }

        // Remaining 207 rows: same pattern, dates spread across Oct 2026.
        $techNo = 26990;
        for ($i = 10; $i < 217; $i++) {
            $day = 1 + ($i % 30);
            $reg = ($i % 3 === 0) ? '9N-ALX' : '9N-ALW';
            $atdMin = 35 + ($i % 45);
            Activity::create([
                'station_code' => 'DAC',
                'flight_date' => sprintf('2026-10-%02d', $day),
                'flight_number' => 'H9679',
                'operator' => 'Himalaya Airlines',
                'aircraft_reg' => $reg,
                'aircraft_type' => 'A320',
                'sta_gmt' => '09:30', 'ata_gmt' => '09:30', 'std_gmt' => '10:30',
                'atd_gmt' => sprintf('10:%02d', $atdMin),
                'time_elapsed' => null, 'oil_uplift' => 'N/A', 'hyd_uplift' => 'N/A',
                'sector' => 'DAC–KTM', 'defects' => 'N/A', 'etops' => 'N/A',
                'daily_check' => ($i % 5 === 0) ? 'Yes' : 'N/A',
                'weekly_check' => ($i % 7 === 0) ? 'Yes' : 'N/A',
                'tech_log' => '#00000' . $techNo--,
                'extra_services' => 'N/A',
                'cs_mh' => number_format(0.40 + (($i * 7) % 110) / 100, 2),
                'mex_mh' => 'N/A',
                'remarks' => 'Transit + Refueling',
            ]);
        }
    }
}
