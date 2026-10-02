<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Material; use App\Services\FilterService; use Illuminate\Http\Request;
class MaterialController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(Material::query(),$r->all(),['name','unit'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(Material::create($r->all()),201);}
 public function show(Material $material){return response()->json($material);}
 public function update(Request $r,Material $material){$material->update($r->all());return response()->json($material->fresh());}
 public function destroy(Material $material){$material->delete();return response()->noContent();}
}
