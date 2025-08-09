<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Http\Request;
use App\Models\Classification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Count today's letters
        $incoming = Letter::where('jenis', 'incoming')
            ->whereDate('created_at', Carbon::today('Asia/Jakarta'))
            ->count();

        $outgoing = Letter::where('jenis', 'outgoing')
            ->whereDate('created_at', Carbon::today('Asia/Jakarta'))
            ->count();

        // Get data for line chart (last 12 months)
        $lineChartData = $this->getLineChartData();

        // Get data for pie chart (letter types distribution)
        $pieChartData = $this->getPieChartData();

        // Get recent activities
        $activities = $this->getRecentActivities();

        return view('dashboard', compact(
            'incoming',
            'outgoing',
            'activities'
        ));
    }

    private function getLineChartData()
    {
        $data = [
            'categories' => [],
            'incoming' => [],
            'outgoing' => []
        ];

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthName = $month->format('M');

            $incomingCount = Letter::where('jenis', 'incoming')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();

            $outgoingCount = Letter::where('jenis', 'outgoing')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();

            $data['categories'][] = $monthName;
            $data['incoming'][] = $incomingCount;
            $data['outgoing'][] = $outgoingCount;
        }

        return $data;
    }

    private function getPieChartData()
    {
        // Ambil jumlah surat per klasifikasi beserta nama klasifikasinya sekaligus
        $types = DB::table('letters')
            ->join('classifications', 'letters.klasifikasi_kode', '=', 'classifications.kode')
            ->select(
                'letters.klasifikasi_kode',
                'classifications.nama as classification_name',
                DB::raw('count(*) as total')
            )
            ->groupBy('letters.klasifikasi_kode', 'classifications.nama')
            ->get();

        $labels = [];
        $data = [];

        foreach ($types as $type) {
            if ($type->total > 0) {
                $labels[] = $type->classification_name;
                $data[] = $type->total;
            }
        }

        // Hitung total semua surat
        $totalLetters = Letter::count();
        $sum = array_sum($data);

        // Tambahkan kategori "Lainnya" jika ada selisih
        if ($totalLetters > $sum) {
            $labels[] = 'Lainnya';
            $data[] = $totalLetters - $sum;
        }

        // Jika tidak ada data sama sekali
        if (empty($labels)) {
            return [
                'labels' => ['Tidak ada data'],
                'data' => [1],
                'colors' => ['#6b7280'],
            ];
        }

        // Pastikan jumlah warna cukup untuk semua label
        $baseColors = ['#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#f43f5e'];
        $colors = count($labels) <= count($baseColors)
            ? array_slice($baseColors, 0, count($labels))
            : array_merge($baseColors, $this->generateAdditionalColors(count($labels) - count($baseColors)));

        return [
            'labels' => $labels,
            'data' => $data,
            'colors' => $colors,
        ];
    }

    private function generateAdditionalColors($count)
    {
        $additionalColors = [];
        $colorVariations = ['#22d3ee', '#a855f7', '#d946ef', '#f472b6', '#fb7185'];

        for ($i = 0; $i < $count; $i++) {
            $additionalColors[] = $colorVariations[$i % count($colorVariations)];
        }

        return $additionalColors;
    }
    private function getRecentActivities()
    {
        $activities = Letter::with('classification')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($letter) {
                $icon = $this->getLetterIcon($letter->jenis);
                $color = $this->getLetterColor($letter->jenis);

                return [
                    'id' => $letter->id,
                    'title' => $letter->perihal,
                    'sender' => $letter->pengirim,
                    'date' => $letter->created_at->format('d M Y'),
                    'time_ago' => $letter->created_at->diffForHumans(),
                    'icon' => $icon,
                    'color' => $color,
                    'type' => $letter->jenis,
                    'status' => $this->getLetterStatus($letter),
                    'status_color' => $this->getStatusColor($letter)
                ];
            });

        return $activities;
    }

    private function getLetterIcon($jenisSurat)
    {
        $icons = [
            'Surat Permohonan Izin' => 'envelope',
            'Surat Pernyataan' => 'file-signature',
            'Surat Undangan Rapat' => 'calendar-check',
            'Surat Tugas' => 'tasks',
            'default' => 'envelope'
        ];

        return $icons[$jenisSurat] ?? $icons['default'];
    }

    private function getLetterColor($jenisSurat)
    {
        $colors = [
            'Surat Permohonan Izin' => 'blue',
            'Surat Pernyataan' => 'yellow',
            'Surat Undangan Rapat' => 'purple',
            'Surat Tugas' => 'red',
            'default' => 'gray'
        ];

        return $colors[$jenisSurat] ?? $colors['default'];
    }

    private function getLetterStatus($letter)
    {
        if ($letter->jenis === 'incoming') {
            return $letter->responded ? 'Dibalas' : 'Belum dibalas';
        } else {
            return 'Terkirim';
        }
    }

    private function getStatusColor($letter)
    {
        if ($letter->jenis === 'incoming') {
            return $letter->responded ? 'green' : 'yellow';
        } else {
            return 'green';
        }
    }
}
