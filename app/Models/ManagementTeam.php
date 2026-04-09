<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManagementTeam extends Model
{
    use HasFactory;

    protected $table = 'management_team';

    protected $fillable = [
        'name',
        'designation',
        'image',
        'linkedin_url',
        'instagram_url',
		 'status' 
    ];
}
