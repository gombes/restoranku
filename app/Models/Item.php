<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
	use SoftDeletes, HasFactory;
	
    protected $fillable = [
		'name',
	    'description',
	    'price',
	    'category_id',
	    'image',
	    'is_available',
	    'created_at',
	    'updated_at'];
	protected $dates = 'deleted_at';

	public function category(): BelongsTo
	{
		return $this->belongsTo(Category::class);
	}
	public function orderItems(): HasMany
	{
		return $this->hasMany(OrderItem::class);
	}
}
