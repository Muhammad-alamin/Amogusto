<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Vat extends Model
{
    // Specify the fields that are mass assignable
    protected $fillable = [
        'tax_location',
        'tax_percentage',
    ];
}
