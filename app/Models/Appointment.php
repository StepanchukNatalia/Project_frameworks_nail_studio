<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Appointment extends Model { use HasFactory; protected $table='appointments'; protected $fillable=['client_id','master_id','appointment_at','status','total_price','notes'];
 public function services(){return $this->belongsToMany(Service::class,'appointment_services')->withPivot(['price','duration_minutes']);} public function client(){return $this->belongsTo(Client::class);} public function master(){return $this->belongsTo(Master::class);}

}

