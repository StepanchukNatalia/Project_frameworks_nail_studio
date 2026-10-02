<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Client extends Model { use HasFactory; protected $table='clients'; protected $fillable=['user_id','phone','birth_date','notes'];
 public function user(){return $this->belongsTo(User::class);}
}
