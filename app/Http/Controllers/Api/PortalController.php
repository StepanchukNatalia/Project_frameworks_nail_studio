<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\{Appointment,Master,Service,Notification,WorkSchedule};
use App\Services\AppointmentService;
use Illuminate\Http\Request;
class PortalController extends Controller {
 public function catalog(){return response()->json(['services'=>Service::where('is_active',true)->with('category')->get(),'masters'=>Master::where('is_active',true)->with('user:id,name')->get()]);}
 public function clientAppointments(Request $r){$client=$r->user('api')->client;abort_unless($client,403);return response()->json(Appointment::with(['master.user:id,name','services'])->where('client_id',$client->id)->latest('appointment_at')->paginate(10));}
 public function book(Request $r, AppointmentService $service){$client=$r->user('api')->client;abort_unless($client,403);$data=$r->validate(['master_id'=>'required|exists:masters,id','appointment_at'=>'required|date|after:now','service_ids'=>'required|array|min:1','service_ids.*'=>'exists:services,id','notes'=>'nullable|string|max:1000']);$data['client_id']=$client->id;return response()->json($service->create($data),201);}
 public function masterAppointments(Request $r){$master=$r->user('api')->master;abort_unless($master,403);return response()->json(Appointment::with(['client.user:id,name,email','services'])->where('master_id',$master->id)->latest('appointment_at')->paginate(10));}
 public function setStatus(Request $r, Appointment $appointment){$master=$r->user('api')->master;abort_unless($master && $appointment->master_id===$master->id,403);$data=$r->validate(['status'=>'required|in:pending,confirmed,completed,cancelled']);$appointment->update($data);return response()->json($appointment->fresh());}
 public function schedule(Request $r){$master=$r->user('api')->master;abort_unless($master,403);return response()->json(WorkSchedule::where('master_id',$master->id)->orderBy('work_date')->paginate(10));}
 public function notifications(Request $r){return response()->json(Notification::where('user_id',$r->user('api')->id)->latest()->paginate(10));}
}
