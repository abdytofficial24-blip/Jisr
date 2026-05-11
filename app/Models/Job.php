<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $fillable = [
        'title',
        'company_name',
        'description',
        'location',
        'application_url',
        'salary_min',
        'salary_max',
        'job_type',
        'employment_type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'bool',
            'salary_min' => 'integer',
            'salary_max' => 'integer',
        ];
    }
}
