<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'description',
        'address',
        'city',
        'district',
        'neighborhood',
        'zipcode',
        'transaction_type',
        'sale_price',
        'jeonse_price',
        'monthly_price',
        'monthly_deposit',
        'area_sqm',
        'area_pyeong',
        'rooms',
        'bathrooms',
        'floor',
        'total_floors',
        'year_built',
        'parking_available',
        'elevator_available',
        'additional_options',
        'status',
        'is_featured',
        'view_count'
    ];

    protected $casts = [
        'sale_price' => 'decimal:0',
        'jeonse_price' => 'decimal:0',
        'monthly_price' => 'decimal:0',
        'monthly_deposit' => 'decimal:0',
        'area_sqm' => 'decimal:2',
        'area_pyeong' => 'decimal:2',
        'rooms' => 'integer',
        'bathrooms' => 'integer',
        'floor' => 'integer',
        'total_floors' => 'integer',
        'year_built' => 'integer',
        'parking_available' => 'boolean',
        'elevator_available' => 'boolean',
        'is_featured' => 'boolean',
        'view_count' => 'integer',
        'additional_options' => 'array'
    ];

    /**
     * 카테고리 관계
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * 등록자 관계
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 매물 이미지들
     */
    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    /**
     * 관심 등록한 사용자들
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * 문의들
     */
    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }
}
