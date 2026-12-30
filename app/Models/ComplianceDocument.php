<?php

namespace App\Models;

use Database\Factories\ComplianceDocumentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ComplianceDocument extends Model
{
    /** @use HasFactory<ComplianceDocumentFactory> */
    use HasFactory, SoftDeletes;

    public const GROUP_PERIZINAN = 'perizinan';

    public const GROUP_ISO = 'iso';

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_AKAN_BERAKHIR = 'akan_berakhir';

    public const STATUS_KEDALUWARSA = 'kedaluwarsa';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'doc_group',
        'doc_code',
        'title',
        'registration_number',
        'issuer',
        'issue_date',
        'valid_until_date',
        'valid_until_label',
        'status',
        'summary',
        'file_path',
        'uploaded_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'valid_until_date' => 'date',
        ];
    }

    /**
     * @param  Builder<ComplianceDocument>  $query
     * @return Builder<ComplianceDocument>
     */
    public function scopePerizinan(Builder $query): Builder
    {
        return $query->where('doc_group', self::GROUP_PERIZINAN);
    }

    /**
     * @param  Builder<ComplianceDocument>  $query
     * @return Builder<ComplianceDocument>
     */
    public function scopeIso(Builder $query): Builder
    {
        return $query->where('doc_group', self::GROUP_ISO);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
