<?php

namespace App\Http\Controllers;

use App\Models\SportsTeam;
use Illuminate\Http\Request;

class SportsTeamController extends Controller
{
    public function index()
    {
        $teams = SportsTeam::all();
        return view('sports.index', compact('teams'));
    }

    public function create()
    {
        return view('sports.create');
    }

    public function store(Request $request)
    {
        SportsTeam::create($request->all());
        return redirect()->route('sports.index');
    }

    public function edit(SportsTeam $sport)
    {
        return view('sports.edit', compact('sport'));
    }

    public function update(Request $request, SportsTeam $sport)
    {
        $sport->update($request->all());
        return redirect()->route('sports.index');
    }

    public function destroy(SportsTeam $sport)
    {
        $sport->delete();
        return redirect()->route('sports.index');
    }
}
