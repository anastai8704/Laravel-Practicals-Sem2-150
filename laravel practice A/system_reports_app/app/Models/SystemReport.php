<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_type',
        'created_by'
    ];
}
