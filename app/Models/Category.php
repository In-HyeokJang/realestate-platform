<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * 대량 할당 가능한 속성
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'order',
        'is_active' //tetes
    ];

    /**
     * 형변환할 속성
     */
    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    /**
     * 카테고리에 속한 매물들
     */
    public function properties()
    {
        return $this->hasMany(Property::class);
    }
}
