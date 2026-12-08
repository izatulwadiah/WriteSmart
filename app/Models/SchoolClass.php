<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $fillable = [
        'name',
        'code',
        'form_level',
    ];

    protected function casts(): array
    {
        return [
            'form_level' => 'integer',
        ];
    }

    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'school_class_id')
            ->where('role', 'student');
    }
}
