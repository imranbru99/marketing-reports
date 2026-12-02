<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketReport extends Model
{
    protected $table = 'market_reports';

    protected $fillable = ['period', 'headline', 'decision', 'shared'];

    protected $casts = ['shared' => 'boolean'];
}
