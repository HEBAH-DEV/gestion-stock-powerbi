<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::latest()->get();
         $role = 'admin';
        return view('divisions', compact('divisions','role'));
    }

    public function store(Request $request)
    {
        $request->validate(['nom' => 'required|string|max:255|unique:divisions']);
        
        Division::create($request->only('nom'));
        
        return back()->with('success', 'Division créée avec succès');
    }

    public function update(Request $request, Division $division)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:divisions,nom,'.$division->id
        ]);
        
        $division->update($request->only('nom'));
        
        return back()->with('success', 'Division mise à jour avec succès');
    }

    public function destroy(Division $division)
    {
        $division->delete();
        return back()->with('success', 'Division supprimée avec succès');
    }
}