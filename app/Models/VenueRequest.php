<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenueRequest extends Model
{
    use HasFactory;

    protected $table = 'reservations'; // Change to your actual table name
    protected $fillable = [
        'title', 'purpose', 'venue_id', 'start_time', 'end_time', 'status', 'user_id', 'capacity'
    ];
    
    // Define relationship with Venue model
    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }
    
    // Define relationship with User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Find suitable venues based on capacity
     * 
     * @param int $capacity
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function findSuitableVenues($capacity)
    {
        return Venue::where('capacity', '>=', $capacity)
                    ->where('status', 'available')
                    ->orderBy('capacity', 'asc')
                    ->get();
    }
    
    /**
     * Find optimal venues based on capacity (not too large)
     * 
     * @param int $capacity
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function findOptimalVenues($capacity)
    {
        return Venue::where('capacity', '>=', $capacity)
                    ->where('capacity', '<=', $capacity * 1.5)
                    ->where('status', 'available')
                    ->orderBy('capacity', 'asc')
                    ->get();
    }
}