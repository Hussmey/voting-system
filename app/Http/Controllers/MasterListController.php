<?php

namespace App\Http\Controllers;

use App\Models\MasterList;
use Illuminate\Http\Request;

class MasterListController extends Controller
{
    public function index()
    {
        $lists = MasterList::all();
        return view('master_lists.index', compact('lists'));
    }

    public function create()
    {
        return view('master_lists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'number' => 'required|integer|unique:master_lists,number',
            'logo'   => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'number']);
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        MasterList::create($data);
        return redirect()->route('master-lists.index')->with('success', 'تمت إضافة القائمة بنجاح');
    }

    public function edit(MasterList $masterList)
    {
        return view('master_lists.edit', compact('masterList'));
    }

    public function update(Request $request, MasterList $masterList)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'number' => 'required|integer|unique:master_lists,number,'.$masterList->id,
            'logo'   => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'number']);
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $masterList->update($data);
        return redirect()->route('master-lists.index')->with('success', 'تم تعديل القائمة بنجاح');
    }

    public function destroy(MasterList $masterList)
    {
        $masterList->delete();
        return redirect()->route('master-lists.index')->with('success', 'تم حذف القائمة بنجاح');
    }
}
