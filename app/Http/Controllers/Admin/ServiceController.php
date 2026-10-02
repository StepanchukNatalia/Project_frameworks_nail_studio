<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Service; use App\Services\FilterService; use Illuminate\Http\Request;
class ServiceController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(Service::query(),$r->all(),['name','description'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(Service::create($r->all()),201);}
 public function show(Service $service){return response()->json($service);}
 public function update(Request $r,Service $service){$service->update($r->all());return response()->json($service->fresh());}
 public function destroy(Service $service){$service->delete();return response()->noContent();}
}
