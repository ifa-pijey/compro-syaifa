<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;


    protected $fillable = [
        'company_name',
        'about',
        'background_image',
        'logo',
        'address',
        'phone',
        'email',
    ];
}
