<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\Vote;
use App\Services\StatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class VotingDashboardController extends Controller
{
    public function show(Survey $survey, StatsService $stats)
    {
        $payload = $this->buildDashboardData($survey, $stats);
        return view('dashboard-voting.show', array_merge(['survey' => $survey], $payload));
    }

    public function hourly(Request $request, Survey $survey)
    {
        $hours = (int) $request->integer('hours', 24);
        if (!in_array($hours, [6,12,18,24], true)) $hours = 24;
        [$labels, $series] = $this->makeHourlySeries($survey, $hours);

        return response()->json([
            'labels' => $labels,
            'series' => $series,
        ]);
    }

    public function stats(Survey $survey, StatsService $stats)
    {
        $payload = $this->buildDashboardData($survey, $stats);

        array_walk($payload, function (&$v) {
            if ($v instanceof \Illuminate\Support\Collection) {
                $v = $v->toArray();
            }
        });

        return response()->json($payload);
    }

    private function buildDashboardData(Survey $survey, StatsService $stats): array
    {
        $data        = $stats->forSurvey($survey->id);
        $totalVotes  = (int) ($data['total'] ?? 0);

        $totalVoters = 5110;
        $percentage  = $totalVoters > 0 ? round(($totalVotes / $totalVoters) * 100, 2) : 0.0;

        $oneHourAgo    = Carbon::now()->subHour();
        $prevTotal     = Vote::where('survey_id', $survey->id)
                            ->where('cast_at', '<=', $oneHourAgo)
                            ->count();
        $prevPercent   = $totalVoters > 0 ? round(($prevTotal / $totalVoters) * 100, 2) : 0.0;
        $percentDelta  = round($percentage - $prevPercent, 2);
        $percentageColorClass = $percentDelta > 0
            ? 'text-green-500'
            : ($percentDelta < 0 ? 'text-red-500' : 'text-slate-500');

        $now           = Carbon::now();
        $last10From    = $now->copy()->subMinutes(10);
        $prev10From    = $now->copy()->subMinutes(20);
        $prev10To      = $now->copy()->subMinutes(10);

        $votesLast10Min = Vote::where('survey_id', $survey->id)
            ->whereBetween('cast_at', [$last10From, $now])
            ->count();

        $votesPrev10Min = Vote::where('survey_id', $survey->id)
            ->whereBetween('cast_at', [$prev10From, $prev10To])
            ->count();

        $last10Delta      = $votesLast10Min - $votesPrev10Min;
        $last10DeltaClass = $last10Delta > 0 ? 'text-green-500' : ($last10Delta < 0 ? 'text-red-500' : 'text-slate-500');

        $surveyLists = $survey->lists()
            ->select('master_lists.id', 'master_lists.name', 'master_lists.number', 'master_lists.logo_path')
            ->orderBy('master_lists.number')
            ->get();

        $rows = DB::table('votes')
            ->select('master_list_id', 'gender', DB::raw('COUNT(*) as c'))
            ->where('survey_id', $survey->id)
            ->whereNotNull('master_list_id')
            ->groupBy('master_list_id', 'gender')
            ->get();

        $map = [];
        foreach ($rows as $r) {
            $ml = (int) $r->master_list_id;
            $g  = $r->gender === 'female' ? 'female' : 'male';
            $map[$ml][$g] = (int) $r->c;
        }

        $listsGenderCats = [];
        $listMaleData    = [];
        $listFemaleData  = [];
        foreach ($surveyLists as $l) {
            $listsGenderCats[] = "{$l->name} — رقم {$l->number}";
            $listMaleData[]    = $map[$l->id]['male']   ?? 0;
            $listFemaleData[]  = $map[$l->id]['female'] ?? 0;
        }

        [$hourLabels, $hourSeries] = $this->makeHourlySeries($survey, 24);

        $ageBuckets = [
            'lt18'  => 'أقل من 18',
            '18_30' => '18–30',
            '30_45' => '30–45',
            '45_65' => '45–65',
            'gt60'  => 'أكثر من 60',
        ];

        $ageRows = DB::table('votes')
            ->select(
                'age_range',
                DB::raw("SUM(CASE WHEN gender='male' THEN 1 ELSE 0 END)  as male"),
                DB::raw("SUM(CASE WHEN gender='female' THEN 1 ELSE 0 END) as female"),
                DB::raw('COUNT(*) as total')
            )
            ->where('survey_id', $survey->id)
            ->groupBy('age_range')
            ->get()
            ->keyBy('age_range');

        $ageCats   = array_values($ageBuckets);
        $ageMale   = [];
        $ageFemale = [];
        $ageTotal  = [];
        foreach ($ageBuckets as $key => $label) {
            $row         = $ageRows[$key] ?? null;
            $ageMale[]   = $row ? (int)$row->male   : 0;
            $ageFemale[] = $row ? (int)$row->female : 0;
            $ageTotal[]  = $row ? (int)$row->total  : 0;
        }

        $sortedLists = ($data['lists'] ?? collect())->sortByDesc('votes');

        $residencyCounts = DB::table('votes')
            ->select('residency', DB::raw('COUNT(*) as total'))
            ->where('survey_id', $survey->id)
            ->groupBy('residency')
            ->pluck('total', 'residency');

        $totalResidencyVotes = $residencyCounts->sum();

        $residencyLabels = [
            'y_y' => 'أنا من يفرن وأسكن يفرن',
            'y_n' => 'أنا من يفرن وأسكن خارج يفرن',
            'n_y' => 'أنا لست من يفرن وأسكن يفرن',
            'n_n' => 'أنا لست من يفرن ولا أسكن يفرن',
        ];
        $residencyColors = [
            'y_y' => 'bg-custom-500',
            'y_n' => 'bg-yellow-500',
            'n_y' => 'bg-green-500',
            'n_n' => 'bg-slate-500',
        ];
        $residencyOrder       = ['y_y','y_n','n_y','n_n'];
        $residencyLabelsMap   = $residencyLabels;
        $residencyDonutLabels = array_map(fn($k)=> $residencyLabelsMap[$k], $residencyOrder);
        $residencyDonutSeries = array_map(fn($k)=> (int)($residencyCounts[$k] ?? 0), $residencyOrder);

        $genderCounts = DB::table('votes')
            ->select('gender', DB::raw('COUNT(*) as total'))
            ->where('survey_id', $survey->id)
            ->groupBy('gender')
            ->pluck('total', 'gender');

        $genderOrder       = ['male','female'];
        $genderDonutLabels = ['ذكور','إناث'];
        $genderDonutSeries = array_map(fn($k)=> (int)($genderCounts[$k] ?? 0), $genderOrder);

        $ageDonutLabels = $ageCats;
        $ageDonutSeries = $ageTotal;

        $pickTop = function(array $labels, array $series): array {
            if (empty($series)) return ['لا توجد بيانات', 0];
            $maxVal = max($series);
            $idxs   = array_keys($series, $maxVal, true);
            $i      = $idxs[0] ?? 0;
            return [$labels[$i] ?? 'غير معروف', (int)($series[$i] ?? 0)];
        };
        [$topResidencyLabel, $topResidencyValue] = $pickTop($residencyDonutLabels, $residencyDonutSeries);
        [$topGenderLabel,    $topGenderValue]    = $pickTop($genderDonutLabels,    $genderDonutSeries);
        [$topAgeLabel,       $topAgeValue]       = $pickTop($ageDonutLabels,       $ageDonutSeries);

        $combinedLabels = [
            "الإقامة: {$topResidencyLabel}",
            "الجنس: {$topGenderLabel}",
            "العمر: {$topAgeLabel}",
        ];
        $combinedSeries = [$topResidencyValue, $topGenderValue, $topAgeValue];
        $combinedColors = ['#3b82f6', '#eab308', '#22c55e'];

        return [
            'total'               => $totalVotes,
            'totalVoters'         => $totalVoters,
            'percentage'          => $percentage,
            'percentDelta'        => $percentDelta,
            'percentageColorClass'=> $percentageColorClass,

            'votesLast10Min'      => $votesLast10Min,
            'last10Delta'         => $last10Delta,
            'last10DeltaClass'    => $last10DeltaClass,

            'lists'               => ($data['lists'] ?? collect())->values(),
            'sortedLists'         => $sortedLists->values(),
            'independents'        => ($data['independents'] ?? collect())->values(),

            'hourLabels'          => $hourLabels,
            'hourSeries'          => $hourSeries,

            'listsGenderCats'     => $listsGenderCats,
            'listMaleData'        => $listMaleData,
            'listFemaleData'      => $listFemaleData,

            'ageCats'             => $ageCats,
            'ageMale'             => $ageMale,
            'ageFemale'           => $ageFemale,
            'ageTotal'            => $ageTotal,

            'residencyCounts'     => $residencyCounts,
            'totalResidencyVotes' => $totalResidencyVotes,
            'residencyLabels'     => $residencyLabels,
            'residencyColors'     => $residencyColors,


            'combinedLabels'      => $combinedLabels,
            'combinedSeries'      => $combinedSeries,
            'combinedColors'      => $combinedColors,
        ];
    }

    private function makeHourlySeries(Survey $survey, int $hours): array
    {
        $now   = Carbon::now()->startOfHour();
        $start = $now->copy()->subHours($hours - 1);

        $surveyStart = optional($survey->created_at)->copy()->startOfHour() ?? $now;
        if ($start->lt($surveyStart)) $start = $surveyStart->copy();

        $rows = DB::table('votes')
            ->selectRaw('DATE_FORMAT(cast_at, "%Y-%m-%d %H:00:00") as h, COUNT(*) as c')
            ->where('survey_id', $survey->id)
            ->whereBetween('cast_at', [$start, $now->copy()->endOfHour()])
            ->groupBy('h')
            ->orderBy('h')
            ->pluck('c', 'h');

        $labels = [];
        $values = [];
        $cursor = $start->copy();
        while ($cursor->lte($now)) {
            $key = $cursor->format('Y-m-d H:00:00');
            $labels[] = $cursor->format('H:i');
            $values[] = (int) ($rows[$key] ?? 0);
            $cursor->addHour();
        }
        return [$labels, $values];
    }
}
