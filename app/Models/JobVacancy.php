<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'location',
        'company',
        'salary',
        'job_type',
        'logo',
    ];

    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}
