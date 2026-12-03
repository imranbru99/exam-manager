<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamManagerDiary extends Model
{
    protected $table = 'b0346_diary';

    protected $fillable = ['owner_name', 'location_name', 'entry_body', 'witness_name', 'attachment_ref', 'next_step'];

    protected $casts = [];
}
