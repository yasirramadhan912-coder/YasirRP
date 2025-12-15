<?php

namespace App\Models;

use App\Models\Student; 
use App\Models\Teacher; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;


class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'location',
        'class',
        'visit_date',
        'visit_time',
        'status',
        'teacher_id',
        'notes',
    ];


    /**
     * 
     *
     * @var array
     */
    protected $casts = [
        'visit_date' => 'date',
    ];


    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

     public function getTimeAgoCustomAttribute()
    {
        $created = $this->created_at;
        $now = Carbon::now($created->timezone); 
        $diff = $created->diff($now); 

        $parts = [];

        if ($diff->y) {
            $parts[] = $diff->y . ' tahun';
        }
        if ($diff->m) {
            $parts[] = $diff->m . ' bulan';
        }
        if ($diff->d) {
            $parts[] = $diff->d . ' hari';
        }
        if ($diff->h) {
            $parts[] = $diff->h . ' jam';
        }
        if ($diff->i) {
            $parts[] = $diff->i . ' menit';
        }
        if (!$parts) {
            return 'baru saja';
        }
         $parts = array_slice($parts, 0, 2);

        return implode(' ', $parts) . ' yang lalu';
    }

}
