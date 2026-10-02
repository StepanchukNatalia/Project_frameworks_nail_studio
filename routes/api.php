<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController,PortalController};
Route::post('/login',[AuthController::class,'login']);
Route::get('/catalog',[PortalController::class,'catalog']);
Route::middleware('auth:api')->group(function(){
 Route::get('/me',[AuthController::class,'me']); Route::post('/logout',[AuthController::class,'logout']); Route::post('/refresh',[AuthController::class,'refresh']); Route::get('/notifications',[PortalController::class,'notifications']);
 Route::middleware('role:client')->prefix('client')->group(function(){Route::get('/appointments',[PortalController::class,'clientAppointments']);Route::post('/appointments',[PortalController::class,'book']);});
 Route::middleware('role:master')->prefix('master')->group(function(){Route::get('/appointments',[PortalController::class,'masterAppointments']);Route::patch('/appointments/{appointment}/status',[PortalController::class,'setStatus']);Route::get('/schedule',[PortalController::class,'schedule']);});
 Route::middleware('role:admin')->prefix('admin')->group(function(){
  Route::apiResources([
   'roles'=>App\Http\Controllers\Admin\RoleController::class,'users'=>App\Http\Controllers\Admin\UserController::class,'clients'=>App\Http\Controllers\Admin\ClientController::class,'masters'=>App\Http\Controllers\Admin\MasterController::class,
   'service-categories'=>App\Http\Controllers\Admin\ServiceCategoryController::class,'services'=>App\Http\Controllers\Admin\ServiceController::class,'appointments'=>App\Http\Controllers\Admin\AppointmentController::class,'appointment-services'=>App\Http\Controllers\Admin\AppointmentServiceController::class,'work-schedules'=>App\Http\Controllers\Admin\WorkScheduleController::class,
   'reviews'=>App\Http\Controllers\Admin\ReviewController::class,'promotions'=>App\Http\Controllers\Admin\PromotionController::class,'materials'=>App\Http\Controllers\Admin\MaterialController::class,'material-movements'=>App\Http\Controllers\Admin\MaterialMovementController::class,'notifications'=>App\Http\Controllers\Admin\NotificationController::class
  ]);
 });
});
