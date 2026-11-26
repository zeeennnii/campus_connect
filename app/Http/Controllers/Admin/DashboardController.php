<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $roles = User::query()->select('role')->selectRaw('count(*) as total')->groupBy('role')->pluck('total', 'role');

        return view('admin.dashboard', [
            'stats' => [
                'users' => $roles->sum(),
                'events' => Event::count(),
                'upcoming' => Event::where('status', 'open')->where('event_date', '>=', today()->toDateString())->count(),
                'registrations' => DB::table('event_participants')->count(),
            ],
            'categoriesCount' => Category::count(),
            'topCategories' => Category::withCount('events')->has('events')->orderByDesc('events_count')->orderBy('name')->orderBy('id')->limit(5)->get(),
            'topLocations' => Location::withCount('events')->has('events')->orderByDesc('events_count')->orderBy('name')->orderBy('id')->limit(5)->get(),
            'topStudents' => User::where('role', 'student')->withCount('organizedEvents')->has('organizedEvents')->orderByDesc('organized_events_count')->orderBy('name')->orderBy('id')->limit(10)->get(),
            'roles' => $roles,

        ]);
    }
}
