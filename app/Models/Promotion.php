<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Promotion extends Model { use HasFactory; protected $table='promotions'; protected $fillable=['name','description','discount_percent','starts_at','ends_at','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean','is_published'=>'boolean','is_day_off'=>'boolean','is_read'=>'boolean']; }
}
