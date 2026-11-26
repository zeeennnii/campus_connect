<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['search' => ['nullable', 'string', 'max:150']]);
        $search = trim($data['search'] ?? '');
        $escapedSearch = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($search));

        return view('admin.locations.index', [
            'locations' => Location::withCount('events')
                ->when($search !== '', fn ($query) => $query->whereRaw("LOWER(name) LIKE ? ESCAPE '!'", ['%'.$escapedSearch.'%']))
                ->orderBy('name')
                ->get(),
            'search' => $search,
        ]);
    }

    public function store(LocationRequest $request)
    {
        Location::create($request->validated());

        return redirect()
            ->route('admin.locations.index')
            ->with('status', 'Location added successfully.');
    }

    public function edit(Location $location)
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(LocationRequest $request, Location $location)
    {
        $location->update($request->validated());

        return redirect()
            ->route('admin.locations.index')
            ->with('status', 'Location updated successfully.');
    }

    public function destroy(Location $location)
    {
        if ($location->events()->exists()) {
            return back()->withErrors([
                'delete' => 'Cannot delete this location because it still has events.',
            ]);
        }

        $location->delete();

        return redirect()
            ->route('admin.locations.index')
            ->with('status', 'Location deleted successfully.');
    }
}
