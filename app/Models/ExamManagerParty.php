<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamManagerParty extends Model
{
    protected $table = 'b0346_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'account_name', 'window_end'];

    protected $casts = ['enrolled_on' => 'date', 'window_end' => 'datetime'];
}
