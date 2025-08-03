<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'customer_id',
        'sale_date',
        'subtotal',
        'discount',
        'vat',
        'total',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'vat' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }


    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class)->withTrashed();
    }


    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'noteable');
    }
}
