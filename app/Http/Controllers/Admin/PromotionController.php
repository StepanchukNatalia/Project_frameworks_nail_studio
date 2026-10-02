<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Promotion; use App\Services\FilterService; use Illuminate\Http\Request;
class PromotionController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(Promotion::query(),$r->all(),['name','description'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(Promotion::create($r->all()),201);}
 public function show(Promotion $promotion){return response()->json($promotion);}
 public function update(Request $r,Promotion $promotion){$promotion->update($r->all());return response()->json($promotion->fresh());}
 public function destroy(Promotion $promotion){$promotion->delete();return response()->noContent();}
}
