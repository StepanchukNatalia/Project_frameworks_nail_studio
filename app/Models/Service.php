<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Service extends Model { use HasFactory; protected $table='services'; protected $fillable=['service_category_id','name','description','duration_minutes','price','is_active'];
 public function category(){return $this->belongsTo(ServiceCategory::class,'service_category_id');}
    protected function casts(): array { return ['is_active'=>'boolean','is_published'=>'boolean','is_day_off'=>'boolean','is_read'=>'boolean']; }
}
