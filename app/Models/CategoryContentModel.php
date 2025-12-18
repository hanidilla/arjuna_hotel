<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoryContentModel extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'category_content';
    protected $primaryKey = 'id_category_content';
    protected $fillable = [
        'name_category_content',
        'id_category_content',
        'created_at',
        'deleted_at',
        'updated_at'
    ];
    protected $dates = ['deleted_at'];
}
