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
        $request->validate([
            'predmet' => 'required|string',
            'ocena' => 'required|integer|min:1|max:5',
            'profesor' => 'required|string'
        ]);

        Ocena::create([
            'predmet' => $request->predmet,
            'ocena' => $request->ocena,
            'profesor' => $request->profesor
        ]);

        return redirect('/ocene');
    }
}
