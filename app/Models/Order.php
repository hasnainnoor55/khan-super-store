<?php

namespace App\Models;

use App\Models\Concerns\StoreHelpers;
use App\Support\WhatsApp;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory, StoreHelpers;

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_PREPARING = 'preparing';
    public const STATUS_OUT_FOR_DELIVERY = 'out_for_delivery';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    /** status value => label shown to users */
    public const STATUSES = [
        self::STATUS_PENDING => 'Pending',
        self::STATUS_CONFIRMED => 'Confirmed',
        self::STATUS_PREPARING => 'Preparing',
        self::STATUS_OUT_FOR_DELIVERY => 'Out for Delivery',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    /** Normal order journey (used for the timeline and "next status" button). */
    public const FLOW = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_PREPARING,
        self::STATUS_OUT_FOR_DELIVERY,
        self::STATUS_COMPLETED,
    ];

    /** status value => Bootstrap color name */
    public const STATUS_COLORS = [
        self::STATUS_PENDING => 'warning',
        self::STATUS_CONFIRMED => 'info',
        self::STATUS_PREPARING => 'primary',
        self::STATUS_OUT_FOR_DELIVERY => 'secondary',
        self::STATUS_COMPLETED => 'success',
        self::STATUS_CANCELLED => 'danger',
    ];

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'phone',
        'email',
        'address',
        'area',
        'city',
        'notes',
        'subtotal',
        'delivery_charge',
        'total',
        'payment_method',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'delivery_charge' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    /** Use /my-orders/{order_number} instead of the numeric id */
    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    /* ---------------- Relationships ---------------- */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /* ---------------- Scopes ---------------- */

    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /* ---------------- Helpers ---------------- */

    /**
     * Generates the next unique order number, e.g. KSS-20260930-0001.
     * Call this inside a DB transaction (OrderService does that).
     * The UNIQUE index on order_number is the final safety net.
     */
    public static function generateOrderNumber(): string
    {
        $prefix = 'KSS-' . now()->format('Ymd') . '-';

        $last = static::where('order_number', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('order_number')
            ->value('order_number');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    /** The next status in the normal flow, or null if there is none. */
    public function nextStatus(): ?string
    {
        $index = array_search($this->status, self::FLOW, true);

        if ($index === false || $index === count(self::FLOW) - 1) {
            return null;
        }

        return self::FLOW[$index + 1];
    }

    /** Statuses this order can still move to (forward only; cancelling is separate). */
    public function forwardStatuses(): array
    {
        $index = array_search($this->status, self::FLOW, true);

        return $index === false ? [] : array_slice(self::FLOW, $index + 1);
    }

    /** Completed or cancelled orders cannot change any more. */
    public function isFinal(): bool
    {
        return in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_CANCELLED], true);
    }

    /* ---------------- WhatsApp ---------------- */

    /** The text the customer sends to the store after ordering. */
    public function whatsappMessage(): string
    {
        return WhatsApp::orderMessage($this);
    }

    /** "Order on WhatsApp": opens the store's WhatsApp with the order details ready. */
    public function whatsappUrl(): string
    {
        return WhatsApp::url(WhatsApp::orderMessage($this));
    }

    /** For the admin: opens a chat with the CUSTOMER (the text matches the order's status). */
    public function customerWhatsappUrl(?string $text = null): ?string
    {
        $number = WhatsApp::normalizePhone($this->phone);

        return $number ? WhatsApp::url($text ?? WhatsApp::customerMessage($this), $number) : null;
    }

    /* ---------------- Accessors ---------------- */

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => self::STATUSES[$this->status] ?? ucfirst($this->status));
    }

    protected function statusColor(): Attribute
    {
        return Attribute::get(fn () => self::STATUS_COLORS[$this->status] ?? 'secondary');
    }

    protected function formattedSubtotal(): Attribute
    {
        return Attribute::get(fn () => $this->formatMoney($this->subtotal));
    }

    protected function formattedDeliveryCharge(): Attribute
    {
        return Attribute::get(fn () => (float) $this->delivery_charge > 0
            ? $this->formatMoney($this->delivery_charge)
            : 'Free');
    }

    protected function formattedTotal(): Attribute
    {
        return Attribute::get(fn () => $this->formatMoney($this->total));
    }
}