<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','password','role','major','class'];
    protected $hidden   = ['password','remember_token'];
    protected function casts(): array {
        return ['email_verified_at'=>'datetime','password'=>'hashed'];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isGuru():  bool { return $this->role === 'guru'; }
    public function isSiswa(): bool { return $this->role === 'siswa'; }

    public function submissions() { return $this->hasMany(Submission::class); }
    public function tasksCreated() { return $this->hasMany(Task::class, 'created_by'); }
}
