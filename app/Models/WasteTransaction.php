<?php

namespace App\Models;

use Database\Factories\WasteTransactionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteTransaction extends Model
{
    /** @use HasFactory<WasteTransactionFactory> */
    use HasFactory;

    public const TYPE_IN = 'in';

    public const TYPE_OUT = 'out';

    public const TYPE_ADJUSTMENT = 'adjustment';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'waste_inventory_id',
        'transaction_type',
        'weight_kg',
        'transaction_date',
        'festronik_manifest_no',
        'transporter_name',
        'notes',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    /**
     * @return BelongsTo<WasteInventory, $this>
     */
    public function wasteInventory(): BelongsTo
    {
        return $this->belongsTo(WasteInventory::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
