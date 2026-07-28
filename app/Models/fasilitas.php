<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class fasilitas extends Model
{
    public const CATEGORY_ORDER = [
        'Fasilitas Kamar',
        'Fasilitas Umum',
        'Fasilitas Kamar Mandi',
        'Keamanan',
        'Parkiran & Transportasi',
        'Utilitas',
        'Layanan Tambahan',
        'Lingkungan & Akses',
        'Aturan Kost',
    ];

    protected $fillable = [
        'name',
        'category',
    ];

    public static function orderedOptions()
    {
        return static::all()
            ->sortBy(function ($facility) {
                $categoryIndex = array_search($facility->category, self::CATEGORY_ORDER, true);
                $categoryIndex = $categoryIndex === false ? 99 : $categoryIndex;

                return sprintf('%02d-%s', $categoryIndex, $facility->name);
            })
            ->values();
    }

    public function kost()
    {
        return $this->belongsTo(Kost::class);
    }

    public function kosts()
    {
        return $this->belongsToMany(Kost::class, 'fasilitas_kost');
    }
}
