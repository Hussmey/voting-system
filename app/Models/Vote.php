<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = [
    'survey_id','master_list_id','cookie_uuid','ip','user_agent','cast_at',
    'gender','age_range','residency',
    ];

    protected $casts = ['cast_at'=>'datetime'];

    public function survey(){ return $this->belongsTo(Survey::class); }

    public function list(){ return $this->belongsTo(MasterList::class, 'master_list_id'); }

    public function independents(){
        return $this->belongsToMany(MasterIndependent::class, 'vote_independent', 'vote_id', 'master_independent_id');
    }
}
