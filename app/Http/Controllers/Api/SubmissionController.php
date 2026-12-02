<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Submission;
use App\Models\SubmissionFile;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Submission::with('files')->orderByDesc('created_at')->orderByDesc('id');

        if ($user && $user->role === 'warga') {
            $query->where('user_id', $user->id);
        } elseif ($user && $user->role === 'ketua_rt' && $user->rt_scope) {
            $query->where('rt_scope', $user->rt_scope);
        }

        $items = $query->get()->map(fn (Submission $sub) => $sub->toFrontendArray());

        return response()->json(['data' => $items]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'string', 'exists:services,id'],
            'applicant_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:32'],
            'alamat' => ['required', 'string', 'max:500'],
            'keperluan' => ['required', 'string'],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $user = $request->user();

        $year = Carbon::now()->year;
        $maxSeq = Submission::where('id', 'like', "REG-{$year}-%")
            ->pluck('id')
            ->reduce(function (int $max, string $id) use ($year) {
                if (preg_match("/REG-{$year}-(\\d+)/", $id, $m)) {
                    return max($max, (int) $m[1]);
                }
                return $max;
            }, 11);

        $nextSeq = $maxSeq + 1;
        $regId = sprintf('REG-%d-%03d', $year, $nextSeq);
        $docSeq = sprintf('%03d', $nextSeq + 10);

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $now = Carbon::now();
        $shortDate = $now->day . ' ' . $months[$now->month - 1];
        $dateLabel = $shortDate . ' ' . $now->year;

        $submission = Submission::create([
            'id' => $regId,
            'user_id' => $user?->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'service_short' => $service->short_name,
            'applicant_name' => $validated['applicant_name'],
            'nik' => $validated['nik'],
            'alamat' => $validated['alamat'],
            'rt_scope' => $user?->rt_scope,
            'rt_status' => 'Disetujui RT',
            'rt_note' => '',
            'keperluan' => $validated['keperluan'],
            'date_label' => $dateLabel,
            'short_date' => $shortDate,
            'letter_number' => "{$service->letter_code}/{$docSeq}/XI/{$year}",
            'status' => 'Diajukan',
            'note' => '',
            'downloaded' => false,
        ]);

        foreach ((array) $request->input('files', []) as $idx => $fileMeta) {
            $uploaded = $request->file("files.{$idx}.file");
            $filePath = null;
            $fileName = $fileMeta['file_name'] ?? 'berkas';
            $sizeLabel = '-';
            $mime = 'application/octet-stream';

            if ($uploaded) {
                $filePath = $uploaded->store("submissions/{$regId}", 'public');
                $fileName = $uploaded->getClientOriginalName();
                $sizeKb = max(1, (int) round($uploaded->getSize() / 1024));
                $sizeLabel = $sizeKb >= 1024
                    ? number_format($sizeKb / 1024, 1) . ' MB'
                    : $sizeKb . ' KB';
                $mime = $uploaded->getClientMimeType() ?: $mime;
            }

            SubmissionFile::create([
                'submission_id' => $submission->id,
                'key' => $fileMeta['key'] ?? 'Berkas',
                'file_name' => $fileName,
                'file_path' => $filePath,
                'size' => $sizeLabel,
                'mime_type' => $mime,
            ]);
        }

        $submission->load('files');

        return response()->json(['data' => $submission->toFrontendArray()], 201);
    }

    public function reuploadRevision(Request $request, string $id): JsonResponse
    {
        $submission = Submission::with('files')->findOrFail($id);
        $targetKey = $request->input('file_key', 'Berkas');
        $uploaded = $request->file('file');

        $filePath = null;
        $fileName = $request->input('file_name', 'revisi_berkas');
        $sizeLabel = '-';
        $mime = 'application/octet-stream';

        if ($uploaded) {
            $filePath = $uploaded->store("submissions/{$submission->id}", 'public');
            $fileName = $uploaded->getClientOriginalName();
            $sizeKb = max(1, (int) round($uploaded->getSize() / 1024));
            $sizeLabel = $sizeKb >= 1024
                ? number_format($sizeKb / 1024, 1) . ' MB'
                : $sizeKb . ' KB';
            $mime = $uploaded->getClientMimeType() ?: $mime;
        }

        SubmissionFile::updateOrCreate(
            ['submission_id' => $submission->id, 'key' => $targetKey],
            [
                'file_name' => $fileName,
                'file_path' => $filePath,
                'size' => $sizeLabel,
                'mime_type' => $mime,
            ]
        );

        $submission->update([
            'status' => 'Diajukan',
            'note' => '',
            'revision_target_key' => null,
        ]);

        $submission->load('files');

        return response()->json(['data' => $submission->toFrontendArray()]);
    }

    public function returnForRevision(Request $request, string $id): JsonResponse
    {
        $submission = Submission::with('files')->findOrFail($id);

        $validated = $request->validate([
            'catatan' => ['required', 'string'],
            'target_key' => ['nullable', 'string'],
        ]);

        $fallbackKey = $submission->files->first()?->key ?? 'Berkas Persyaratan';

        $submission->update([
            'status' => 'Perlu Perbaikan',
            'note' => trim($validated['catatan']),
            'revision_target_key' => $validated['target_key'] ?: $fallbackKey,
        ]);

        return response()->json(['data' => $submission->toFrontendArray()]);
    }

    public function verify(string $id): JsonResponse
    {
        $submission = Submission::with('files')->findOrFail($id);

        $submission->update([
            'status' => 'Terverifikasi',
            'note' => '',
        ]);

        return response()->json(['data' => $submission->toFrontendArray()]);
    }

    public function sign(Request $request, string $id): JsonResponse
    {
        $submission = Submission::with('files')->findOrFail($id);
        $now = Carbon::now('Asia/Jakarta');
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $dateLabel = $now->day . ' ' . $months[$now->month - 1] . ' ' . $now->year;

        $submission->update([
            'status' => 'Selesai',
            'signed_at' => $dateLabel . ' · ' . $now->format('H:i') . ' WIB',
            'signed_by' => $request->user()?->name ?: 'H. Hendra Wijaya',
            'esign_code' => 'ESIGN-SKM-' . $submission->id,
        ]);

        return response()->json(['data' => $submission->toFrontendArray()]);
    }
}
