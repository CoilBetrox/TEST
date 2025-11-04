<?php
namespace Modules\Booking\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class SpaceModel extends Model
{
    use HasUuids;
    
    protected $table = 'spaces';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['id', 'name', 'capacity', 'price_per_hour'];
}