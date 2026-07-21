<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Member;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $member_id
 * @property int $doctor_id
 * @property string $schedule
 * @property string|null $status
 * @property string|null $notes
 */
class Consultation extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'member_id',
        'doctor_id',
        'schedule',
        'status',
        'notes'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'consultation_service')
            ->withTimestamps();
    }
    public function messages()
    {
        return $this->hasMany(ConsultationMessage::class)->orderBy('created_at');
    }
}
