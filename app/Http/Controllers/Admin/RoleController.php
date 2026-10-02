<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Role; use App\Services\FilterService; use Illuminate\Http\Request;
class RoleController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(Role::query(),$r->all(),['name'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(Role::create($r->all()),201);}
 public function show(Role $role){return response()->json($role);}
 public function update(Request $r,Role $role){$role->update($r->all());return response()->json($role->fresh());}
 public function destroy(Role $role){$role->delete();return response()->noContent();}
}
