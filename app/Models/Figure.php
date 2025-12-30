<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Figure extends Model
{
    protected $fillable = [
        'uuid',
        'slug',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'series',
        'manufacturer',
        'category',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($figure) {
            if (empty($figure->uuid)) {
                $figure->uuid = (string) Str::uuid();
            }
            if (empty($figure->slug)) {
                $figure->slug = Str::slug($figure->name);
            }
        });

        static::updating(function ($figure) {
            if ($figure->isDirty('name')) {
                $figure->slug = Str::slug($figure->name);
            }
        });
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Helper untuk get categories
    public static function getCategories()
    {
        return [
            'Nendoroid' => 'Nendoroid',
            'Figma' => 'Figma',
            'Scale Figure' => 'Scale Figure',
            'Prize Figure' => 'Prize Figure',
            'Pop Up Parade' => 'Pop Up Parade',
            'Plushie' => 'Plushie',
        ];
    }
}
