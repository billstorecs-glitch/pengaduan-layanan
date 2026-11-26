<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Pengaduan extends Model
{
    protected $fillable = [
        'nama',
        'jabatan',
        'instansi',
        'email',
        'alamat',
        'kategori',
        'kritik',
        'saran',
        'signature',
        'tempat_tanggal',
        'status',
        'kepala_id',
        'jawaban',
        'dijawab_at',
    ];

    protected $casts = [
        'dijawab_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Pengaduan $pengaduan): void {
            $pengaduan->setAttribute('status', $pengaduan->workflowStatus());
        });
    }

    public function getStatusAttribute($value): string
    {
        return $this->workflowStatus();
    }

    public function statusForRole(string $role): string
    {
        $status = $this->workflowStatus();

        return $role === 'kepala' && $status === 'diproses'
            ? 'baru'
            : $status;
    }

    public function scopeForWorkflowStatus(Builder $query, string $status): Builder
    {
        return match ($status) {
            'baru' => $query->whereNull('kepala_id'),
            'diproses' => $query
                ->whereNotNull('kepala_id')
                ->where(function (Builder $query): void {
                    $query->whereNull('jawaban')
                        ->orWhereRaw("TRIM(COALESCE(jawaban, '')) = ''");
                }),
            'selesai' => $query
                ->whereNotNull('kepala_id')
                ->whereNotNull('jawaban')
                ->whereRaw("TRIM(jawaban) <> ''"),
            default => $query->whereRaw('1 = 0'),
        };
    }

    private function workflowStatus(): string
    {
        if (!$this->kepala_id) {
            return 'baru';
        }

        return trim((string) $this->jawaban) === '' ? 'diproses' : 'selesai';
    }

    public function kepala(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kepala_id');
    }
}