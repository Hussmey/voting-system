<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterList extends Model
{
    use HasFactory;

        protected $fillable = ['name','number','logo_path'];

    public function surveys() {
        return $this->belongsToMany(Survey::class, 'survey_list', 'master_list_id', 'survey_id')
                    ->withTimestamps();
    }

    public function votes() {
        return $this->hasMany(Vote::class, 'master_list_id');
    }
}
