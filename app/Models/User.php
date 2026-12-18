<?php
namespace App\Models;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable=['name','prenom','nom','email','password'];
    protected $hidden=['password','remember_token','two_factor_secret'];
    protected function casts():array{return ['email_verified_at'=>'datetime','password'=>'hashed','two_factor_enabled'=>'boolean','two_factor_confirmed_at'=>'datetime'];}
    public function backupCodes(){return $this->hasMany(BackupCode::class);}
    public function loginLogs(){return $this->hasMany(LoginLog::class);}
}
