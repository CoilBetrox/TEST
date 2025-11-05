<?php
namespace Modules\Booking\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpaceModel extends Model
{
    use HasUuids;
    
    protected $table = 'spaces';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'id', 
        'name', 
        'capacity', 
        'price_per_hour',
        'is_active'
    ];
    
    protected $casts = [
        'price_per_hour' => 'decimal:2',
        'is_active' => 'boolean',
        'capacity' => 'integer',
    ];
    
    protected $attributes = [
        'is_active' => true,
    ];
    
    public function reservations(): HasMany
    {
        return $this->hasMany(ReservationModel::class, 'space_id');
    }
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function isAvailable(\DateTimeInterface $start, \DateTimeInterface $end): bool
    {
        return !$this->reservations()
            ->overlapping($start, $end)
            ->exists();
    }
}