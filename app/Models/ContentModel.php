<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContentModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'content';
    protected $primaryKey = 'id_content';

    protected $fillable = [
        'title_content',
        'content',
        'image',
        'slug',
        'created_at',
        'updated_at',
        'deleted_at',
        'id_category_content',
        'created_by',
        'price',
    ];
    protected $dates = ['deleted_at'];
}
