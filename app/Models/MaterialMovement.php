<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class MaterialMovement extends Model { use HasFactory; protected $table='material_movements'; protected $fillable=['material_id','user_id','type','quantity','note'];
}
