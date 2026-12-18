<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BackupCode extends Model { protected $fillable = ['code_hash', 'used_at']; protected $casts = ['used_at' => 'datetime']; public function user() { return $this->belongsTo(User::class); } }
