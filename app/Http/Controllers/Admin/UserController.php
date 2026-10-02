<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\User; use App\Services\FilterService; use Illuminate\Http\Request;
class UserController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(User::query(),$r->all(),['name','email'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(User::create($r->all()),201);}
 public function show(User $user){return response()->json($user);}
 public function update(Request $r,User $user){$user->update($r->all());return response()->json($user->fresh());}
 public function destroy(User $user){$user->delete();return response()->noContent();}
}
