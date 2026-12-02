<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceRequirement;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(): JsonResponse
    {
        $services = Service::with('requirements')
            ->orderBy('id')
            ->get()
            ->map(fn (Service $svc) => $svc->toFrontendArray());

        return response()->json(['data' => $services]);
    }

    public function updateRequirements(Request $request, string $id): JsonResponse
    {
        $service = Service::with('requirements')->findOrFail($id);

        $validated = $request->validate([
            'requirements' => ['required', 'array'],
            'requirements.*.label' => ['required', 'string', 'max:255'],
            'requirements.*.required' => ['boolean'],
            'active' => ['sometimes', 'boolean'],
        ]);

        if (array_key_exists('active', $validated)) {
            $service->active = $validated['active'];
        }

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $now = Carbon::now();
        $service->updated_at_label = $now->day . ' ' . $months[$now->month - 1];
        $service->save();

        ServiceRequirement::where('service_id', $service->id)->delete();

        foreach ($validated['requirements'] as $idx => $req) {
            ServiceRequirement::create([
                'req_key' => $req['id'] ?? ('req-' . ($idx + 1)),
                'service_id' => $service->id,
                'label' => $req['label'],
                'required' => (bool) ($req['required'] ?? true),
                'sort_order' => $idx,
            ]);
        }

        $service->load('requirements');

        return response()->json(['data' => $service->toFrontendArray()]);
    }
}
