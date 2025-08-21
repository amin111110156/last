<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientReminder extends Model
{
    protected $table = 'patient_reminders';

    protected $fillable = [
        'patient_crm_id',
        'title',
        'description',
        'reminder_date',
        'reminder_time',
        'status',
        'type',
        'priority',
    ];

    protected $casts = [
        'reminder_date' => 'date',
        'reminder_time' => 'datetime',
    ];

    public function crm()
    {
        return $this->belongsTo(PatientCRM::class, 'patient_crm_id');
    }
}