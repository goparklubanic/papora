<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ccd_benchmark extends Model
{
    use SoftDeletes;

    // table name ccd_benchmarks, primary key id (uuid), autoincrement off
    protected $table = 'ccd_benchmarks';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];

    // Relationship
    // Ccd_benchmarks belongs to Ccd_indicators, ccd_indicators foreign key master_ik
    public function indikator()
    {
        return $this->belongsTo(Ccd_indicator::class, 'master_ik', 'master_ik');
    }
}
