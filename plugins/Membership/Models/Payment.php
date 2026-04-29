<?php

namespace Plugins\Membership\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Plugins\Membership\Database\Factories\PaymentFactory;
use Plugins\Membership\Enums\PaymentStatus;

/**
 * @property int                             $id
 * @property int                             $user_id
 * @property int|null                        $membership_id
 * @property float                           $amount
 * @property string                          $proof
 * @property PaymentStatus                   $status
 * @property string|null                     $notes
 * @property int|null                        $reviewed_by
 * @property \Illuminate\Support\Carbon|null $reviewed_at
 * @property \Illuminate\Support\Carbon      $created_at
 * @property \Illuminate\Support\Carbon      $updated_at
 * @property-read User                       $user
 * @property-read Membership|null            $membership
 * @property-read User|null                  $reviewer
 */
class Payment extends Model
{
    /** @use HasFactory<PaymentFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'membership_id',
        'amount',
        'proof',
        'status',
        'notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'status'      => PaymentStatus::class,
            'amount'      => 'decimal:2',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function newFactory(): PaymentFactory
    {
        return PaymentFactory::new();
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Membership, $this> */
    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    /** @return BelongsTo<User, $this> */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public function isPending(): bool
    {
        return $this->status === PaymentStatus::Pending;
    }

    public function isApproved(): bool
    {
        return $this->status === PaymentStatus::Approved;
    }
}
