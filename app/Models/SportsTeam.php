<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SportsTeam extends Model
{
    protected $fillable = ['sport', 'division', 'coach', 'members', 'status'];
}
