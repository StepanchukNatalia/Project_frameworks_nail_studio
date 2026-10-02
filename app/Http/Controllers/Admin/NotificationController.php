<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\Notification; use App\Services\FilterService; use Illuminate\Http\Request;
class NotificationController extends Controller {
 public function index(Request $r,FilterService $filters){return response()->json($filters->apply(Notification::query(),$r->all(),['title','message'])->latest()->paginate($r->integer('per_page',10))->withQueryString());}
 public function store(Request $r){return response()->json(Notification::create($r->all()),201);}
 public function show(Notification $notification){return response()->json($notification);}
 public function update(Request $r,Notification $notification){$notification->update($r->all());return response()->json($notification->fresh());}
 public function destroy(Notification $notification){$notification->delete();return response()->noContent();}
}
