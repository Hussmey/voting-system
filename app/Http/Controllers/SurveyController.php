<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\MasterList;
use App\Models\MasterIndependent;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function index()
    {
        $surveys = Survey::all();
        return view('surveys.index', compact('surveys'));
    }

    public function create()
    {
        $lists = MasterList::all();
        $independents = MasterIndependent::all();
        return view('surveys.create', compact('lists', 'independents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'status'           => 'required|in:draft,open,closed',
            'max_independents' => 'required|integer|min:1|max:255',
            'lists'            => 'array',
            'independents'     => 'array',
        ]);

        $survey = Survey::create($request->only([
            'title','description','status','max_independents'
        ]));

        $survey->lists()->sync($request->input('lists', []));
        $survey->independents()->sync($request->input('independents', []));

        return redirect()->route('surveys.index')->with('success', 'تم إنشاء الاستطلاع بنجاح');
    }


    public function edit(Survey $survey)
    {
        $lists = MasterList::all();
        $independents = MasterIndependent::all();
        return view('surveys.edit', compact('survey', 'lists', 'independents'));
    }

    public function update(Request $request, Survey $survey)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'status'           => 'required|in:draft,open,closed',
            'max_independents' => 'required|integer|min:1|max:255',
            'lists'            => 'array',
            'independents'     => 'array',
        ]);

        $survey->update($request->only([
            'title','description','status','max_independents'
        ]));

        $survey->lists()->sync($request->input('lists', []));
        $survey->independents()->sync($request->input('independents', []));

        return redirect()->route('surveys.index')->with('success', 'تم تعديل الاستطلاع بنجاح');
    }

    public function destroy(Survey $survey)
    {
        $survey->delete();
        return redirect()->route('surveys.index')->with('success', 'تم حذف الاستطلاع بنجاح');
    }

    public function close(Survey $survey)
    {
        $survey->update(['status' => 'closed']);
        return back()->with('ok', 'تم إغلاق الاستطلاع بنجاح.');
    }

}

