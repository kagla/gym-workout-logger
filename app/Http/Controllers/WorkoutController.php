<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;

class WorkoutController extends Controller
{
    public function index()
    {
        $workouts = Workout::latest('date')->get();

        return view('workouts.index', compact('workouts'));
    }

    public function create()
    {
        return view('workouts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'exercise' => 'required|string|max:100',
            'sets' => 'required|integer|min:1',
            'weight' => 'required|numeric|min:0',
            'memo' => 'nullable|string',
        ]);

        Workout::create($validated);

        return redirect()->route('workouts.index')->with('success', '운동 기록이 추가되었습니다.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Workout $workout)
    {
        return view('workouts.edit', compact('workout'));
    }

    public function update(Request $request, Workout $workout)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'exercise' => 'required|string|max:100',
            'sets' => 'required|integer|min:1',
            'weight' => 'required|numeric|min:0',
            'memo' => 'nullable|string',
        ]);

        $workout->update($validated);

        return redirect()->route('workouts.index')->with('success', '운동 기록이 수정되었습니다.');
    }

    public function destroy(Workout $workout)
    {
        $workout->delete();

        return redirect()->route('workouts.index')->with('success', '운동 기록이 삭제되었습니다.');
    }
}
