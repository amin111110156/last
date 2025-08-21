<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientFeedback extends Model
{
    protected $table = 'patient_feedbacks';

    protected $fillable = [
        'patient_crm_id',
        'rating',
        'comment',
        'feedback_type',
        'source',
        'followed_up',
    ];

    protected $casts = [
        'rating' => 'integer',
        'followed_up' => 'boolean',
    ];

    public function crm()
    {
        return $this->belongsTo(PatientCRM::class, 'patient_crm_id');
    }
}