<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = ['subject','task_name','description','is_active','created_by'];
    protected $casts = ['is_active' => 'boolean'];

    public function creator()     { return $this->belongsTo(User::class, 'created_by'); }
    public function submissions() { return $this->hasMany(Submission::class); }

    public static function subjects(): array
    {
        return ['RPL','TKJ','DKV','English','Diniyah'];
    }

    // Latest submission for a specific student
    public function latestSubmissionFor(int $userId): ?Submission
    {
        return $this->submissions()
            ->where('user_id', $userId)
            ->latest()
            ->first();
    }

    public function submissionCountFor(int $userId): int
    {
        return $this->submissions()->where('user_id', $userId)->count();
    }
}
