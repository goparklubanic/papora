<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ccd_indicator extends Model
{
    use SoftDeletes;

    // table name ccd_indicators, primary key master_id, autoincrement off
    protected $table = 'ccd_indicators';
    protected $primaryKey = 'master_ik';
    public $incrementing = false;
    protected $guarded = [];
    protected $keyType = 'string';

    // Relationship
    // Ccd_indicators belongs to Ccd_descs, ccd_descs foreign key master_id
    public function deskripsi()
    {
        return $this->belongsTo(Ccd_desc::class, 'master_id');
    }

    public function budget(){
        return $this->hasOne(Ccd_budget::class,'master_ik');
    }

    public function benchmarks(){
        return $this->hasMany(Ccd_benchmark::class,'master_ik');
    }
}
