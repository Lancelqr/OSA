<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisciplinaryCase extends Model
{
    protected $fillable = ['student_id', 'violation', 'severity', 'status', 'reported_at'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
