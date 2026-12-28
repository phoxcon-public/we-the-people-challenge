<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAssessmentSubmission extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function Assessment()
    {
        return $this->belongsTo(Assessment::class);
    }
}
