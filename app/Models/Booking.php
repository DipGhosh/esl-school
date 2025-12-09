<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['user_id', 'course_schedules_id'];
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function schedule()
    {
        return $this->belongsTo(CourseSchedule::class, 'course_schedules_id');
    }
}

