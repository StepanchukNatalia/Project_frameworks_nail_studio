<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class WorkSchedule extends Model { use HasFactory; protected $table='work_schedules'; protected $fillable=['master_id','work_date','start_time','end_time','is_day_off'];
    protected function casts(): array { return ['is_active'=>'boolean','is_published'=>'boolean','is_day_off'=>'boolean','is_read'=>'boolean']; }
}
