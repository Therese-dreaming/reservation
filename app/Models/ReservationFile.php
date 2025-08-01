<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'original_name',
        'file_name',
        'file_path',
        'file_type',
        'file_size'
    ];

    /**
     * Get the reservation that owns the file.
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Get the full file path
     */
    public function getFullPathAttribute()
    {
        return storage_path('app/public/' . $this->file_path);
    }

    /**
     * Get the file URL for download
     */
    public function getDownloadUrlAttribute()
    {
        return route('reservation.file.download', $this->id);
    }
}
