<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
class User extends Authenticatable implements JWTSubject {
 use HasFactory; protected $fillable=['role_id','name','email','password','is_active']; protected $hidden=['password','remember_token'];
 protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean']; }
 public function role(){return $this->belongsTo(Role::class);} public function client(){return $this->hasOne(Client::class);} public function master(){return $this->hasOne(Master::class);}
 public function getJWTIdentifier(){return $this->getKey();} public function getJWTCustomClaims(){return ['role'=>$this->role?->name];}
}
