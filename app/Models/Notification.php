<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Notification extends Model { use HasFactory; protected $table='notifications'; protected $fillable=['user_id','title','message','type','is_read','scheduled_at'];
    protected function casts(): array { return ['is_active'=>'boolean','is_published'=>'boolean','is_day_off'=>'boolean','is_read'=>'boolean']; }
}
