<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Review extends Model { use HasFactory; protected $table='reviews'; protected $fillable=['client_id','master_id','appointment_id','rating','comment','is_published'];
    protected function casts(): array { return ['is_active'=>'boolean','is_published'=>'boolean','is_day_off'=>'boolean','is_read'=>'boolean']; }
}
