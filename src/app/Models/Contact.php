<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    /**
     * 大量代入可能な属性（テーブル仕様書 [4] に基づく）
     */
    protected $fillable = [
        'category_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'detail',
    ];
    /**
     * カテゴリーとのリレーション（ER図 [2] に基づく）
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
