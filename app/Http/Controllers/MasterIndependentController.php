<?php

namespace App\Http\Controllers;

use App\Models\MasterIndependent;
use Illuminate\Http\Request;

class MasterIndependentController extends Controller
{
    public function index()
    {
        $independents = MasterIndependent::all();
        return view('master_independents.index', compact('independents'));
    }

    public function create()
    {
        return view('master_independents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'number' => 'required|integer|unique:master_independents,number',
            'photo'  => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'number']);
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('photos', 'public');
        }

        MasterIndependent::create($data);
        return redirect()->route('master-independents.index')->with('success', 'تمت إضافة المستقل بنجاح');
    }

    public function edit(MasterIndependent $masterIndependent)
    {
        return view('master_independents.edit', compact('masterIndependent'));
    }

    public function update(Request $request, MasterIndependent $masterIndependent)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'number' => 'required|integer|unique:master_independents,number,'.$masterIndependent->id,
            'photo'  => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'number']);
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('photos', 'public');
        }

        $masterIndependent->update($data);
        return redirect()->route('master-independents.index')->with('success', 'تم تعديل المستقل بنجاح');
    }

    public function destroy(MasterIndependent $masterIndependent)
    {
        $masterIndependent->delete();
        return redirect()->route('master-independents.index')->with('success', 'تم حذف المستقل بنجاح');
    }
}
