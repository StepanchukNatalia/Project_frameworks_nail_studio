<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\AppointmentService;
use App\Services\FilterService;
use Illuminate\Http\Request;
class AppointmentServiceController extends Controller {
 public function index(Request $r, FilterService $filters){return response()->json($filters->apply(AppointmentService::query(),$r->all(),[])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){$data=$r->validate(['appointment_id'=>'required|exists:appointments,id','service_id'=>'required|exists:services,id','price'=>'required|numeric|min:0','duration_minutes'=>'required|integer|min:1']);return response()->json(AppointmentService::create($data),201);}
 public function show(AppointmentService $appointmentService){return response()->json($appointmentService);}
 public function update(Request $r,AppointmentService $appointmentService){$data=$r->validate(['appointment_id'=>'sometimes|exists:appointments,id','service_id'=>'sometimes|exists:services,id','price'=>'sometimes|numeric|min:0','duration_minutes'=>'sometimes|integer|min:1']);$appointmentService->update($data);return response()->json($appointmentService->fresh());}
 public function destroy(AppointmentService $appointmentService){$appointmentService->delete();return response()->noContent();}
}
