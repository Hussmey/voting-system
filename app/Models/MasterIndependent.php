<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterIndependent extends Model
{
    protected $fillable = ['name','number','photo_path'];

    public function surveys() {
        return $this->belongsToMany(Survey::class, 'survey_independent', 'master_independent_id', 'survey_id')
                    ->withTimestamps();
    }

    public function votes() {
        return $this->belongsToMany(Vote::class, 'vote_independent', 'master_independent_id', 'vote_id');
    }
}
