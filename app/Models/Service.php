<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'service_name',
        'description',
        'availability',
        'price',
        'category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id',)->withTrashed();
    }
    public function consultations()
    {
        return $this->belongsToMany(Consultation::class, 'consultation_service')
            ->withTimestamps();
    }
}
