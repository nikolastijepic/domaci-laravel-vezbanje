<?php

namespace App\Http\Controllers;

use App\Models\Ocena;
use Illuminate\Http\Request;

class OceneController extends Controller
{
    public function index()
    {
        $ocene = Ocena::all();
        return view('ocene', compact('ocene'));
    }
    public function create()
    {
        return view('dodaj-ocenu');
    }
    public function dodajOcenu(Request $request)
    {
        $validated = $request->validate([
            'predmet' => 'required|string|min:3|max:100',
            'ocena' => 'required|integer|min:1|max:5',
            'profesor' => 'required|string|min:3|max:100',
        ]);

        Ocena::create($validated);

        return redirect('/ocene');
    }
}
