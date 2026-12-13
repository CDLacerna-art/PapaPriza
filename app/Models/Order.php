<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    /**
     * Statuses that keep an order in the customer-facing active queue.
     *
     * @var list<string>
     */
    public const ACTIVE_STATUSES = ['Pending', 'Preparing', 'Cooking', 'Delivery'];

    /**
     * The next status an administrator may set in the order lifecycle.
     *
     * @var array<string, list<string>>
     */
    public const ADMIN_STATUS_TRANSITIONS = [
        'Pending' => ['Preparing'],
        'Preparing' => ['Cooking'],
        'Cooking' => ['Delivery'],
        'Delivery' => ['Completed'],
    ];

    protected $fillable = [
        'user_id',
        'customer_name',
        'email',
        'address',
        'pizza_name',
        'pizza_price',
        'message',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
