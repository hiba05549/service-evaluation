<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'travail',
        'temps',
        'service',
        'comment',
    ];

    protected $casts = [
        'travail' => 'integer',
        'service' => 'integer',
    ];
}