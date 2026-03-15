<?php

namespace App\Http\Controllers;

use App\Events\VoteCast;
use App\Models\Survey;
use App\Models\Vote;
use App\Services\StatsService;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function show(Survey $survey)
    {
        abort_unless($survey->status === 'open', 403, 'الاستطلاع غير مفتوح الآن.');

        $cookieName   = 'survey_' . $survey->id . '_uuid';
        $cookieUuid   = request()->cookie($cookieName);
        $alreadyVoted = false;

        if ($cookieUuid) {
            $alreadyVoted = Vote::where('survey_id', $survey->id)
                ->where('cookie_uuid', $cookieUuid)
                ->exists();
        }

        $justVoted = session()->has('ok');

        if ($alreadyVoted || $justVoted) {
            return view('surveys.show', [
                'survey'       => $survey,
                'alreadyVoted' => $alreadyVoted,
                'justVoted'    => $justVoted,
            ]);
        }

        $lists = $survey->lists()->orderBy('number')->get();
        $inds  = $survey->independents()->orderBy('number')->get();

        return view('surveys.show', compact('survey', 'lists', 'inds') + [
            'alreadyVoted' => false,
            'justVoted'    => false,
        ]);
    }

    public function store(Request $request, Survey $survey, StatsService $stats)
    {
        abort_unless($survey->status === 'open', 403, 'الاستطلاع غير مفتوح الآن.');

        $data = $request->validate([
            'gender'          => ['required', 'in:male,female'],
            'age_range'       => ['required', 'in:lt18,18_30,30_45,45_65,gt60'],
            'residency'       => ['required', 'in:y_y,y_n,n_y,n_n'],
            'master_list_id'  => ['nullable', 'integer', 'exists:master_lists,id'],
            'independent_id'  => ['nullable', 'integer', 'exists:master_independents,id'],
        ]);

        $cookieName = 'survey_' . $survey->id . '_uuid';
        $cookieUuid = $request->cookie($cookieName);
        abort_unless($cookieUuid, 400, 'Cookie missing');

        $already = Vote::where('survey_id', $survey->id)
            ->where('cookie_uuid', $cookieUuid)
            ->exists();
        abort_if($already, 409, 'لقد قمت بالتصويت بالفعل في هذا الاستطلاع.');

        if (!empty($data['master_list_id'])) {
            $validList = $survey->lists()
                ->where('master_lists.id', $data['master_list_id'])
                ->exists();
            abort_unless($validList, 422, 'هذه القائمة ليست ضمن هذا الاستطلاع.');
        }

        $indId = $data['independent_id'] ?? null;
        if (!empty($indId)) {
            $validInd = $survey->independents()
                ->where('master_independents.id', $indId)
                ->exists();
            abort_unless($validInd, 422, 'هذا المستقل ليس ضمن هذا الاستطلاع.');
        }

        $vote = Vote::create([
            'survey_id'      => $survey->id,
            'master_list_id' => $data['master_list_id'] ?? null,
            'cookie_uuid'    => $cookieUuid,
            'ip'             => $request->ip(),
            'user_agent'     => substr($request->userAgent(), 0, 1000),
            'gender'         => $data['gender'],
            'age_range'      => $data['age_range'],
            'residency'      => $data['residency'],
        ]);

        if (!empty($indId)) {
            $vote->independents()->attach([$indId]);
        }

        event(new VoteCast($survey->id, $stats->forSurvey($survey->id)));

        return back()->with('ok', 'تم تسجيل صوتك. شكرًا لمشاركتك!');
    }


        public function welcome(Survey $survey)
    {
        $ip = request()->ip();
        $hasByIp = Vote::where('survey_id', $survey->id)
            ->where('ip', $ip)
            ->exists();

        $cookieName   = 'survey_' . $survey->id . '_uuid';
        $cookieUuid   = request()->cookie($cookieName);
        $hasByCookie  = $cookieUuid
            ? Vote::where('survey_id', $survey->id)
                ->where('cookie_uuid', $cookieUuid)
                ->exists()
            : false;

        $alreadyVoted = $hasByIp || $hasByCookie;

        return view('vote.welcome', [
            'survey'       => $survey,
            'alreadyVoted' => $alreadyVoted,
        ]);
    }

}
