<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PdfDownload extends Model
{
    protected $fillable = [
        'name',
        'email',
        'mobile',
        'product_slug',
        'pdf_name',
        'ip_address',
    ];
}
