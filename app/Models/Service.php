<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'kode',
        'slug',
        'name',
        'short_name',
        'letter_title',
        'letter_code',
        'description',
        'updated_at_label',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(ServiceRequirement::class, 'service_id')->orderBy('sort_order');
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'kode' => $this->kode,
            'slug' => $this->slug,
            'name' => $this->name,
            'shortName' => $this->short_name,
            'letterTitle' => $this->letter_title,
            'letterCode' => $this->letter_code,
            'description' => $this->description,
            'updatedAt' => $this->updated_at_label ?: $this->updated_at?->format('d M') ?? '',
            'active' => (bool) $this->active,
            'requirements' => $this->requirements->map(fn (ServiceRequirement $req) => [
                'id' => $req->req_key ?: 'req-' . $req->id,
                'label' => $req->label,
                'required' => (bool) $req->required,
            ])->values()->all(),
        ];
    }
}
