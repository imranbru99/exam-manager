<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamManagerRecord extends Model
{
    protected $table = 'b0346_record';

    protected $fillable = ['student_code', 'course_name', 'fee_balance', 'quantity_count', 'external_ref', 'condition_note'];

    protected $casts = ['fee_balance' => 'decimal:2'];
}
