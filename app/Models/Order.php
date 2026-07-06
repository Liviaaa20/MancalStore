<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'kode_order',
        'customer_id',
        'product_type',
        'quantity',
        'size',
        'color',
        'material',
        'entry_date',
        'deadline',
        'status',
        'total_price',
        'dp_amount',
        'paid_amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'deadline' => 'date',
            'total_price' => 'decimal:2',
            'dp_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(OrderFile::class);
    }

    public static function statuses(): array
    {
        return [
            'menunggu' => 'Menunggu',
            'desain' => 'Desain',
            'produksi' => 'Produksi',
            'bordir' => 'Bordir',
            'finishing' => 'Finishing',
            'selesai' => 'Selesai',
            'diambil' => 'Diambil',
        ];
    }

    public static function statusOptions(): array
    {
        return array_keys(self::statuses());
    }

    public function statusLabel(): string
    {
        return self::statuses()[$this->status] ?? ucfirst($this->status);
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'menunggu' => 'gray',
            'desain' => 'blue',
            'produksi' => 'yellow',
            'bordir' => 'purple',
            'finishing' => 'orange',
            'selesai' => 'green',
            'diambil' => 'teal',
            default => 'gray',
        };
    }

    public function remainingPayment(): float
    {
        return max(0, (float) $this->total_price - (float) $this->paid_amount);
    }

    public function isLate(): bool
    {
        return $this->status !== 'selesai' && $this->status !== 'diambil' && $this->deadline < now()->toDateString();
    }

    public static function generateKodeOrder(): string
    {
        $year = date('Y');
        $lastOrder = static::whereYear('created_at', $year)
            ->orderByDesc('id')
            ->first();

        $number = ($lastOrder ? (int) substr($lastOrder->kode_order, -4) : 0) + 1;

        return 'MNC-'.$year.'-'.str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
