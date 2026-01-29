<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title','content_html','pdf_path',
        'page_count','pdf_generated_at'
    ];
}
