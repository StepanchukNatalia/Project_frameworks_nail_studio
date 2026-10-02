<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Master extends Model { use HasFactory; protected $table='masters'; protected $fillable=['user_id','phone','bio','experience_years','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean','is_published'=>'boolean','is_day_off'=>'boolean','is_read'=>'boolean']; }
 public function user(){return $this->belongsTo(User::class);}
}
