<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\WorkSchedule; use App\Services\FilterService; use Illuminate\Http\Request;
class WorkScheduleController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(WorkSchedule::query(),$r->all(),[])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(WorkSchedule::create($r->all()),201);}
 public function show(WorkSchedule $workSchedule){return response()->json($workSchedule);}
 public function update(Request $r,WorkSchedule $workSchedule){$workSchedule->update($r->all());return response()->json($workSchedule->fresh());}
 public function destroy(WorkSchedule $workSchedule){$workSchedule->delete();return response()->noContent();}
}
