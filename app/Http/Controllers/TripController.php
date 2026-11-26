<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TripController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

    $plannedTrips = Trip::where('user_id', $user->id)
        ->where('is_completed', false)
        ->latest()
        ->get();

    $completedCount = Trip::where('user_id', $user->id)
        ->where('is_completed', true)
        ->count();

    $totalBudget = (float) $user->budget;
    $plannedCosts = (float) $plannedTrips->sum('budget_limit');
    $remainingBudget = $totalBudget - $plannedCosts;

    return view('dashboard', compact(
        'plannedTrips',
        'completedCount',
        'totalBudget',
        'plannedCosts',
        'remainingBudget'
    ));
    }

    public function index()
    {
        $trips = Trip::where('user_id', Auth::id())->latest()->get();
        return view('trips.index', compact('trips'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'budget_limit' => 'required|numeric|min:0',
        ]);

        $validated['user_id'] = Auth::id();
        Trip::create($validated);

        return redirect()->route('trips.index')->with('success', 'Cesta byla vytvořena.');
    }

    public function show(Trip $trip)
    {
        abort_if($trip->user_id !== Auth::id(), 403);
        $trip->load('expenses');
        return view('trips.show', compact('trip'));
    }

    public function storeExpense(Request $request, Trip $trip)
    {
        abort_if($trip->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'spent_at' => 'required|date',
        ]);

        $trip->expenses()->create($validated);

        return back()->with('success', 'Výdaj byl přidán.');
    }
}
