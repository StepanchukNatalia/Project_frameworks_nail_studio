<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller; use App\Models\User; use Illuminate\Http\Request; use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
 public function login(Request $r){$c=$r->validate(['email'=>'required|email','password'=>'required']); if(!$token=auth('api')->attempt($c))return response()->json(['message'=>'Невірний email або пароль'],401); return $this->token($token);}
 public function me(){return response()->json(auth('api')->user()->load('role'));} public function logout(){auth('api')->logout();return response()->json(['message'=>'Вихід виконано']);} public function refresh(){return $this->token(auth('api')->refresh());}
 private function token($t){return response()->json(['access_token'=>$t,'token_type'=>'bearer','expires_in'=>auth('api')->factory()->getTTL()*60]);}
}
