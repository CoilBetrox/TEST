<?php
namespace Modules\Booking\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ReservationModel extends Model
{
    use HasUuids;
    
    protected $table = 'reservations';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['id', 'space_id', 'user_id', 'start_time', 'end_time', 'total_price', 'status'];
    
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];
}