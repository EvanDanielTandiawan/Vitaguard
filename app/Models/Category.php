<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = ['category_name', 'description', 'image'];

    public function services()
    {
        return $this->hasmany(Service::class, 'category_id', 'id');
    }
}
