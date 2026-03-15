<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class StatsService
{
    public function forSurvey(int $surveyId): array
    {
        // أصوات القوائم
        $lists = DB::table('master_lists as ml')
            ->join('survey_list as sl', 'sl.master_list_id', '=', 'ml.id')
            ->leftJoin('votes as v', function ($join) use ($surveyId) {
                $join->on('v.master_list_id', '=', 'ml.id')
                     ->where('v.survey_id', '=', $surveyId);
            })
            ->where('sl.survey_id', $surveyId)
            ->groupBy('ml.id','ml.name','ml.number','ml.logo_path')
            ->select('ml.id','ml.name','ml.number','ml.logo_path', DB::raw('COUNT(v.id) as votes'))
            ->orderByDesc('votes')
            ->get();

        // أصوات المستقلين
        $inds = DB::table('master_independents as mi')
            ->join('survey_independent as si', 'si.master_independent_id', '=', 'mi.id')
            ->leftJoin('vote_independent as vi', 'vi.master_independent_id', '=', 'mi.id')
            ->leftJoin('votes as v', function ($join) use ($surveyId) {
                $join->on('v.id', '=', 'vi.vote_id')->where('v.survey_id', '=', $surveyId);
            })
            ->where('si.survey_id', $surveyId)
            ->groupBy('mi.id','mi.name','mi.number','mi.photo_path')
            ->select('mi.id','mi.name','mi.number','mi.photo_path', DB::raw('COUNT(v.id) as votes'))
            ->orderByDesc('votes')
            ->get();

        $totalVotes = DB::table('votes')->where('survey_id',$surveyId)->count();

        return [
            'total' => $totalVotes,
            'lists' => $lists,
            'independents' => $inds,
        ];
    }
}
