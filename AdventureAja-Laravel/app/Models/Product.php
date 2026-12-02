<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price_per_day',
        'stock',
        'image',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function getImageUrlAttribute(): string
    {
        $image = trim((string) $this->image);

        if ($image === '') {
            return asset('assets/tenda.png');
        }

        if (Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }

        if (Str::startsWith($image, 'products/')) {
            return Storage::disk('public')->url($image);
        }

        $name = basename(str_replace('\\', '/', $image));
        $legacyImages = [
            'tenda-3-layer.jpg' => 'assets/tenda.png',
            'tenda-3-layer.png' => 'assets/tenda.png',
            'carrier-60l.jpg' => 'assets/carrier.png',
            'carrier-60l.png' => 'assets/carrier.png',
            'sleeping-bag.jpg' => 'assets/sleeping-bag.png',
            'lampu-tenda.jpg' => 'assets/lampu.png',
            'lampu-tenda.png' => 'assets/lampu.png',
        ];

        if (isset($legacyImages[strtolower($name)])) {
            return asset($legacyImages[strtolower($name)]);
        }

        foreach (["uploads/products/{$name}", "uploads/{$name}", "assets/{$name}"] as $path) {
            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        return asset('assets/tenda.png');
    }
}
