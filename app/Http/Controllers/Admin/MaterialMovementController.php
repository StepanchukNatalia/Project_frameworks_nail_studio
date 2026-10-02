<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\MaterialMovement; use App\Services\FilterService; use Illuminate\Http\Request;
class MaterialMovementController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(MaterialMovement::query(),$r->all(),['note'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(MaterialMovement::create($r->all()),201);}
 public function show(MaterialMovement $materialMovement){return response()->json($materialMovement);}
 public function update(Request $r,MaterialMovement $materialMovement){$materialMovement->update($r->all());return response()->json($materialMovement->fresh());}
 public function destroy(MaterialMovement $materialMovement){$materialMovement->delete();return response()->noContent();}
}
