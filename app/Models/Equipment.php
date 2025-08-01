<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipments';

    protected $fillable = [
        'name',
        'description',
        'total_quantity',
        'category',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the reservations that use this equipment.
     */
    public function reservations()
    {
        return $this->belongsToMany(Reservation::class, 'equipment_reservation')
                    ->withPivot('quantity_requested')
                    ->withTimestamps();
    }

    /**
     * Get the available quantity for a specific date range
     */
    public function getAvailableQuantityForDateRange($startDate, $endDate)
    {
        // Get all reservations that overlap with the given date range
        $conflictingReservations = $this->reservations()
            ->where(function($query) use ($startDate, $endDate) {
                $query->where(function($q) use ($startDate, $endDate) {
                    $q->where('start_time', '<=', $endDate)
                      ->where('end_time', '>=', $startDate);
                });
            })
            ->where('status', '!=', 'rejected')
            ->get();

        // Calculate how much equipment is already reserved
        $reservedQuantity = $conflictingReservations->sum('pivot.quantity_requested');

        return max(0, $this->total_quantity - $reservedQuantity);
    }

    /**
     * Check if equipment is available for the given quantity and date range
     */
    public function isAvailableForQuantity($quantity, $startDate, $endDate)
    {
        return $this->getAvailableQuantityForDateRange($startDate, $endDate) >= $quantity;
    }
}
