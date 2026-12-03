<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamManagerCrew extends Model
{
    protected $table = 'b0346_crew';

    protected $fillable = ['station_name', 'review_on', 'overtime_ok', 'badge_code', 'language_name', 'shift_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
