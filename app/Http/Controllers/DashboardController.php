<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $categoryJoins = DB::table('event_participants')
            ->join('events', 'events.id', '=', 'event_participants.event_id')
            ->join('categories', 'categories.id', '=', 'events.category_id')
            ->select('categories.id', 'categories.name')
            ->selectRaw('count(*) as joins_count')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('joins_count')
            ->orderBy('categories.name')
            ->get();

        $locationJoins = DB::table('event_participants')
            ->join('events', 'events.id', '=', 'event_participants.event_id')
            ->join('locations', 'locations.id', '=', 'events.location_id')
            ->select('locations.id', 'locations.name')
            ->selectRaw('count(*) as joins_count')
            ->groupBy('locations.id', 'locations.name')
            ->orderByDesc('joins_count')
            ->orderBy('locations.name')
            ->get();

        return view('student.dashboard', [
            'eventStatuses' => $user->organizedEvents()->select('status')->selectRaw('count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'topCategories' => $categoryJoins->where('joins_count', $categoryJoins->max('joins_count')),
            'topLocations' => $locationJoins->where('joins_count', $locationJoins->max('joins_count')),
            'createdCount' => $user->organizedEvents()->count(),
            'joinedCount' => $user->joinedEvents()->count(),
            'upcomingCount' => $user->joinedEvents()->where('status', 'open')->where('event_date', '>=', today())->count(),
            'categories' => Category::withCount('events')->orderBy('name')->get(),
        ]);
    }

    public function created(Request $request)
    {
        return view('student.events.created', [
            'events' => $request->user()->organizedEvents()
                ->with(['category', 'location'])
                ->withCount('participants')
                ->orderByDesc('event_date')
                ->paginate(12),
        ]);
    }

    public function joined(Request $request)
    {
        return view('student.events.joined', [
            'events' => $request->user()->joinedEvents()->with(['location', 'category'])->orderByDesc('event_date')->paginate(12),
        ]);
    }
}
