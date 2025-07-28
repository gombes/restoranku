<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
	use SoftDeletes, HasFactory, Notifiable;
	
	protected $fillable = [
		'username',
		'password',
		'fullname',
		'email',
		'phone',
		'role_id',
		'created_at',
		'updated_at'
	];
	protected $dates = ['deleted_at'];
	
	public function role(): BelongsTo
	{
		return $this->belongsTo(Role::class);
	}
	
	public function orders(): HasMany
	{
		return $this->hasMany(Order::class);
	}
}
