<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Submission;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function index(): JsonResponse
    {
        $services = Service::orderBy('id')->get();
        $counts = Submission::selectRaw('service_id, count(*) as total')
            ->groupBy('service_id')
            ->pluck('total', 'service_id');

        $baseline = [
            'domisili' => ['okt' => 12, 'nov' => 9],
            'sktm' => ['okt' => 5, 'nov' => 4],
            'ktp-kk' => ['okt' => 9, 'nov' => 7],
            'sku' => ['okt' => 6, 'nov' => 4],
        ];

        $chart = $services->map(function (Service $svc) use ($counts, $baseline) {
            $base = $baseline[$svc->slug] ?? ['okt' => 0, 'nov' => 0];
            $liveTotal = (int) ($counts[$svc->id] ?? 0);

            return [
                'key' => $svc->slug,
                'label' => $svc->short_name,
                'okt' => $base['okt'],
                'nov' => max($base['nov'], $liveTotal),
            ];
        })->values()->all();

        return response()->json(['chart' => $chart]);
    }
}
