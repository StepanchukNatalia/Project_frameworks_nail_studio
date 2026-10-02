<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Master; use App\Services\FilterService; use Illuminate\Http\Request;
class MasterController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(Master::query(),$r->all(),['phone','bio'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(Master::create($r->all()),201);}
 public function show(Master $master){return response()->json($master);}
 public function update(Request $r,Master $master){$master->update($r->all());return response()->json($master->fresh());}
 public function destroy(Master $master){$master->delete();return response()->noContent();}
}
