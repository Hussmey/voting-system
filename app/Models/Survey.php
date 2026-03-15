<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    protected $fillable = [
        'title','description','status','max_independents','starts_at','ends_at'
    ];
    protected $casts = ['starts_at'=>'datetime','ends_at'=>'datetime'];

    public function lists() {
        return $this->belongsToMany(MasterList::class, 'survey_list', 'survey_id', 'master_list_id')
                    ->withTimestamps();
    }

    public function independents() {
        return $this->belongsToMany(MasterIndependent::class, 'survey_independent', 'survey_id', 'master_independent_id')
                    ->withTimestamps();
    }

    public function votes() { return $this->hasMany(Vote::class); }
}
