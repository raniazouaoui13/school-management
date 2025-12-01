<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Teacher;
use App\Models\Student;

class Classe extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'teacher_id'];

    /**
     * Un professeur donne une classe
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Une classe contient plusieurs élèves
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }
}
