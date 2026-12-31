<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        // First 10 rows exactly as shown in the Aviet screenshot (Himalaya H9679, DAC-KTM).
        // Columns are date, reg, STA, ATA, STD, ATD, tech log, CS M/H (H:MM, as Aviet shows it).
        $first = [
            ['2026-10-30', '9N-ALW', '09:30', '09:30', '10:30', '11:18', '#0000027054', '1:48'],
            ['2026-10-26', '9N-ALV', '09:30', '09:50', '10:30', '10:55', '#0000027046', '1:05'],
            ['2026-10-25', '9N-ALW', '09:30', '09:31', '10:30', '10:42', '#0000027017', '1:11'],
            ['2026-10-24', '9N-ALV', '09:30', '09:36', '10:30', '10:31', '#0000026980', '0:55'],
            ['2026-10-23', '9N-ALW', '09:30', '10:22', '10:30', '11:14', '#0000027013', '0:52'],
            ['2026-10-21', '9N-ALW', '09:30', '10:39', '10:30', '11:20', '#0000027008', '0:41'],
            ['2026-10-19', '9N-ALM', '09:30', '09:48', '10:30', '10:41', '#0000026995', '0:53'],
            ['2026-10-18', '9N-ALM', '09:30', '09:22', '10:30', '11:01', '#0000026993', '1:39'],
            ['2026-10-17', '9N-ALW', '09:30', '09:07', '10:30', '10:40', '#0000027002', '1:33'],
            ['2026-10-16', '9N-ALW', '09:30', '09:18', '10:30', '10:46', '#0000026960', '1:28'],
        ];

        foreach ($first as [$date, $reg, $sta, $ata, $std, $atd, $tech, $cs]) {
            Activity::create([
                'station_code' => 'DAC', 'flight_date' => $date, 'flight_number' => 'H9679',
                'operator' => 'Himalaya Airlines', 'aircraft_reg' => $reg, 'aircraft_type' => 'A320',
                'sta_gmt' => $sta, 'ata_gmt' => $ata, 'std_gmt' => $std, 'atd_gmt' => $atd,
                'time_elapsed' => 'N/A', 'oil_uplift' => 'N/A', 'hyd_uplift' => 'N/A',
                'sector' => 'DAC–KTM', 'defects' => 'N/A', 'etops' => 'N/A',
                'daily_check' => 'N/A', 'weekly_check' => 'N/A', 'tech_log' => $tech,
                'extra_services' => 'N/A', 'cs_mh' => $cs, 'mex_mh' => 'N/A',
                'remarks' => 'Transit + Refueling',
            ]);
        }

        // Remaining 207 rows: Oct 1-15 only, so the 10 curated rows above stay on page 1
        // (ordered by flight_date desc). All times are built from total minutes, so no
        // minute value can exceed 59 (the old code made ATD 10:64, 10:79, ...).
        $techNo = 26950;
        for ($i = 10; $i < 217; $i++) {
            $day = 1 + ($i % 15);
            $reg = ($i % 3 === 0) ? '9N-ALX' : (($i % 3 === 1) ? '9N-ALW' : '9N-ALM');
            $ataMin = 570 + ($i % 55); // 09:30 + 0-54 min
            $atdMin = 630 + 10 + ($i % 45); // 10:30 + 10-54 min
            $csMin = 40 + (($i * 7) % 70);
            Activity::create([
                'station_code' => 'DAC',
                'flight_date' => sprintf('2026-10-%02d', $day),
                'flight_number' => 'H9679',
                'operator' => 'Himalaya Airlines',
                'aircraft_reg' => $reg,
                'aircraft_type' => 'A320',
                'sta_gmt' => '09:30',
                'ata_gmt' => sprintf('%02d:%02d', intdiv($ataMin, 60), $ataMin % 60),
                'std_gmt' => '10:30',
                'atd_gmt' => sprintf('%02d:%02d', intdiv($atdMin, 60), $atdMin % 60),
                'time_elapsed' => 'N/A', 'oil_uplift' => 'N/A', 'hyd_uplift' => 'N/A',
                'sector' => 'DAC–KTM', 'defects' => 'N/A', 'etops' => 'N/A',
                'daily_check' => 'N/A', 'weekly_check' => 'N/A',
                'tech_log' => '#00000' . $techNo--,
                'extra_services' => 'N/A',
                'cs_mh' => sprintf('%d:%02d', intdiv($csMin, 60), $csMin % 60),
                'mex_mh' => 'N/A',
                'remarks' => 'Transit + Refueling',
            ]);
        }
    }
}
