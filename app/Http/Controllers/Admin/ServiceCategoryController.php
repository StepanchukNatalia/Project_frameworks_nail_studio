<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\ServiceCategory; use App\Services\FilterService; use Illuminate\Http\Request;
class ServiceCategoryController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(ServiceCategory::query(),$r->all(),['name','description'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(ServiceCategory::create($r->all()),201);}
 public function show(ServiceCategory $serviceCategory){return response()->json($serviceCategory);}
 public function update(Request $r,ServiceCategory $serviceCategory){$serviceCategory->update($r->all());return response()->json($serviceCategory->fresh());}
 public function destroy(ServiceCategory $serviceCategory){$serviceCategory->delete();return response()->noContent();}
}
