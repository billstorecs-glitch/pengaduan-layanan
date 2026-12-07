<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class FormOption extends Model
{
    public const TYPE_COMPLAINT_CATEGORY = 'complaint_category';
    public const TYPE_PAKTA_INTEREST = 'pakta_interest';

    protected $fillable = [
        'type',
        'name',
        'normalized_key',
    ];

    public static function normalizeName(string $name): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($name));

        return mb_strtolower($collapsed ?? trim($name));
    }

    public static function normalizedKey(string $name): string
    {
        return hash('sha256', self::normalizeName($name));
    }

    public static function ordered(string $type): Collection
    {
        return static::query()
            ->where('type', $type)
            ->orderByRaw('LOWER(name)')
            ->orderBy('name')
            ->get();
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }
}
