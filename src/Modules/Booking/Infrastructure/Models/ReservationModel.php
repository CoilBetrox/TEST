<?php
namespace Modules\Booking\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationModel extends Model
{
    use HasUuids;
    
    protected $table = 'reservations';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'id', 
        'space_id', 
        'user_id', 
        'start_time', 
        'end_time', 
        'total_price', 
        'status'
    ];
    
    protected $casts = [
        'start_time' => 'datetime:Y-m-d H:i:s',
        'end_time' => 'datetime:Y-m-d H:i:s',
        'total_price' => 'decimal:2',
    ];
    
    public function space(): BelongsTo
    {
        return $this->belongsTo(SpaceModel::class, 'space_id');
    }
    
    public function scopeOverlapping($query, string $spaceId, \DateTimeInterface $start, \DateTimeInterface $end)
    {
        return $query->where('space_id', $spaceId)
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_time', [$start, $end])
                  ->orWhereBetween('end_time', [$start, $end])
                  ->orWhere(function ($q) use ($start, $end) {
                      $q->where('start_time', '<=', $start)
                        ->where('end_time', '>=', $end);
                  });
            })
            ->whereIn('status', ['pending', 'confirmed']);
    }
}