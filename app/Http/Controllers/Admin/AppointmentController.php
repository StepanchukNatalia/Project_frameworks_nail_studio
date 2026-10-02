<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Appointment; use App\Services\FilterService; use Illuminate\Http\Request;
class AppointmentController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(Appointment::query(),$r->all(),['notes'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(Appointment::create($r->all()),201);}
 public function show(Appointment $appointment){return response()->json($appointment);}
 public function update(Request $r,Appointment $appointment){$appointment->update($r->all());return response()->json($appointment->fresh());}
 public function destroy(Appointment $appointment){$appointment->delete();return response()->noContent();}
}
