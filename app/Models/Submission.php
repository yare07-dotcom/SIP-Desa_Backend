<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Submission extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'service_id',
        'service_name',
        'service_short',
        'applicant_name',
        'nik',
        'alamat',
        'rt_scope',
        'rt_status',
        'rt_note',
        'keperluan',
        'date_label',
        'short_date',
        'letter_number',
        'status',
        'note',
        'revision_target_key',
        'signed_at',
        'signed_by',
        'esign_code',
        'downloaded',
    ];

    protected function casts(): array
    {
        return [
            'downloaded' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(SubmissionFile::class, 'submission_id');
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->user_id,
            'rtScope' => $this->rt_scope,
            'rtStatus' => $this->rt_status,
            'rtNote' => $this->rt_note ?? '',
            'serviceId' => $this->service_id,
            'serviceName' => $this->service_name,
            'serviceShort' => $this->service_short,
            'applicantName' => $this->applicant_name,
            'nik' => $this->nik,
            'alamat' => $this->alamat,
            'keperluan' => $this->keperluan,
            'dateLabel' => $this->date_label,
            'shortDate' => $this->short_date,
            'letterNumber' => $this->letter_number,
            'status' => $this->status,
            'note' => $this->note ?? '',
            'revisionTargetKey' => $this->revision_target_key,
            'signedAt' => $this->signed_at,
            'signedBy' => $this->signed_by,
            'esignCode' => $this->esign_code,
            'downloaded' => (bool) $this->downloaded,
            'files' => $this->files->map(fn (SubmissionFile $f) => [
                'key' => $f->key,
                'fileName' => $f->file_name,
                'size' => $f->size ?? '-',
                'type' => $f->mime_type ?? 'application/octet-stream',
                'previewUrl' => $f->file_path ? asset(Storage::url($f->file_path)) : null,
            ])->values()->all(),
        ];
    }
}
