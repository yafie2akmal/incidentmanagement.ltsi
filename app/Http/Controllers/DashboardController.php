<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\KnownError;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function public()
    {
        return view('dashboard.public', $this->getDashboardData(true));
    }

    public function index()
    {
        return view('dashboard.index', $this->getDashboardData());
    }

    private function getDashboardData(bool $isPublic = false): array
    {
        // === KONFIGURASI TAHUN (2025 & 2026) ===
        $startDate = Carbon::create(2025, 1, 1)->startOfDay();
        $endDate = Carbon::create(2026, 12, 31)->endOfDay();

        // Ambil semua insiden dalam rentang waktu tersebut
        $incidents = Incident::whereBetween('created_at', [$startDate, $endDate])->get();

        // Buat daftar bulan (Jan 2025 - Dec 2026) sebagai sumbu X (Labels)
        $timeLabels = [];
        $monthsKey = [];
        for ($year = 2025; $year <= 2026; $year++) {
            for ($month = 1; $month <= 12; $month++) {
                $key = sprintf('%04d-%02d', $year, $month);
                $monthsKey[] = $key;
                $timeLabels[] = Carbon::create($year, $month, 1)->format('M Y');
            }
        }

        // Struktur awal untuk dataset grafik
        $createdPriorityData = [
            'Critical' => array_fill(0, 24, 0),
            'High'     => array_fill(0, 24, 0),
            'Medium'   => array_fill(0, 24, 0),
            'Low'      => array_fill(0, 24, 0),
        ];

        $mttrData = [
            'Critical' => array_fill(0, 24, []),
            'High'     => array_fill(0, 24, []),
            'Medium'   => array_fill(0, 24, []),
            'Low'      => array_fill(0, 24, []),
        ];

        // (Opsional) Jika ada kolom 'channel', tambahkan array init di sini
        $channelData = [
            'Email' => array_fill(0, 24, 0),
            'Phone' => array_fill(0, 24, 0),
            'Self-service' => array_fill(0, 24, 0),
            'Virtual Agent' => array_fill(0, 24, 0),
            'Walk-in' => array_fill(0, 24, 0),
        ];

        // Kelompokkan data yang ditarik dari DB
        foreach ($incidents as $incident) {
            $monthIndex = array_search($incident->created_at->format('Y-m'), $monthsKey);
            
            if ($monthIndex !== false) {
                // 1. Hitung Incidents Created (by priority)
                if (isset($createdPriorityData[$incident->priority])) {
                    $createdPriorityData[$incident->priority][$monthIndex]++;
                }

                // 2. Hitung MTTR (Hanya untuk yang statusnya Resolved / Closed)
                if (in_array($incident->state, ['Resolved', 'Closed'])) {
                    $endTime = $incident->closed_at ? Carbon::parse($incident->closed_at) : $incident->updated_at;
                    $daysToResolve = $incident->created_at->diffInDays($endTime);

                    if (isset($mttrData[$incident->priority])) {
                        $mttrData[$incident->priority][$monthIndex][] = $daysToResolve;
                    }
                }

                // 3. Hitung Incidents by channel 
                $channel = $incident->channel ?? 'Self-service'; 
                if (isset($channelData[$channel])) {
                    $channelData[$channel][$monthIndex]++;
                }
            }
        }

        // Hitung Rata-rata (Mean) untuk MTTR
        $mttrAverages = [];
        foreach ($mttrData as $priority => $months) {
            foreach ($months as $index => $durations) {
                $mttrAverages[$priority][$index] = count($durations) > 0 ? round(array_sum($durations) / count($durations), 1) : 0;
            }
        }

        // === INTEGRASI KEDB & INCIDENTS (DENGAN FITUR SEARCH) ===
        $kedbQuery = KnownError::query();

        // Tangkap parameter 'search_kedb' menggunakan global helper request()
        if (request()->filled('search_kedb')) {
            $search = request('search_kedb');
            $kedbQuery->where(function ($q) use ($search) {
                $q->where('error_code', 'LIKE', "%{$search}%")
                  ->orWhere('title', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%")
                  ->orWhere('subcategory', 'LIKE', "%{$search}%")
                  ->orWhere('root_cause', 'LIKE', "%{$search}%");
            });
            // Jika sedang mencari, tampilkan semua hasil tanpa limit
            $recentKEDBs = $kedbQuery->latest()->get();
        } else {
            // Mengambil 5 KEDB terbaru jika tidak ada pencarian (tampilan awal default)
            $recentKEDBs = $kedbQuery->latest()->limit(5)->get();
        }

        // Mapping/Mencocokkan insiden ke KEDB yang memiliki kategori DAN subkategori yang sama
        $integratedData = $recentKEDBs->map(function ($kedb) {
            $kedb->related_incidents = Incident::select('incident_number', 'short_description', 'state', 'created_at')
                ->where('category', $kedb->category)       // Syarat relasi 1: Kategori sama
                ->where('subcategory', $kedb->subcategory) // Syarat relasi 2: Subkategori sama 
                ->latest()
                ->limit(5) // Ambil maksimal 5 insiden per KEDB
                ->get();
            
            return $kedb;
        });

        // Kembalikan semua data
        return [
            // === CORE STATS LAMA ===
            'totalIncidents' => Incident::count(),
            'newIncidents' => Incident::where('state', 'New')->count(),
            'inProgressIncidents' => Incident::where('state', 'In Progress')->count(),
            'resolvedIncidents' => Incident::where('state', 'Resolved')->count(),
            'closedIncidents' => Incident::where('state', 'Closed')->count(), 
            
            'age_1_5' => Incident::whereBetween('created_at', [now()->subDays(5), now()->subDays(1)])->count(),
            'age_5_10' => Incident::whereBetween('created_at', [now()->subDays(10), now()->subDays(5)])->count(),
            'age_11_30' => Incident::whereBetween('created_at', [now()->subDays(30), now()->subDays(11)])->count(),
            'age_31_90' => Incident::whereBetween('created_at', [now()->subDays(90), now()->subDays(31)])->count(),
            'age_90_plus' => Incident::where('created_at', '<', now()->subDays(90))->count(),

            'p1Count' => Incident::where('priority', 'P1')->count(),
            'p2Count' => Incident::where('priority', 'P2')->count(),
            'p3Count' => Incident::where('priority', 'P3')->count(),

            'softwareCount' => Incident::where('category', 'Software')->count(),
            'hardwareCount' => Incident::where('category', 'Hardware')->count(),
            'networkCount' => Incident::where('category', 'Network')->count(),
            'accountCount' => Incident::where('category', 'Account')->count(),

            // === DATA REKAPITULASI ACCORDION KEDB ===
            'integratedData' => $integratedData,

            // === DATA CHART (TIME SERIES 2025-2026) ===
            'dynamicChartData' => [
                'labels' => $timeLabels,
                'createdPriority' => $createdPriorityData,
                'mttr' => $mttrAverages,
                'channel' => $channelData
            ]
        ];
    }
}