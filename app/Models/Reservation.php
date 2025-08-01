<?php // Model kapag nag nag inquire ng reservation ang user

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'venue_id',
        'user_id',
        'start_time',
        'end_time',
        'capacity',
        'purpose',
        'status',
        'iosa_approved',
        'iosa_approved_at'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'iosa_approved' => 'boolean',
        'iosa_approved_at' => 'datetime'
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with Venue
    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }
    
    // Relationship with Equipment
    public function equipments()
    {
        return $this->belongsToMany(Equipment::class, 'equipment_reservation')
                    ->withPivot('quantity_requested')
                    ->withTimestamps();
    }

    // Relationship with Files
    public function files()
    {
        return $this->hasMany(ReservationFile::class);
    }
}