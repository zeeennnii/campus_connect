<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['search' => ['nullable', 'string', 'max:150']]);
        $search = trim($data['search'] ?? '');
        $escapedSearch = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($search));

        return view('admin.categories.index', [
            'categories' => Category::withCount('events')
                ->when($search !== '', fn ($query) => $query->whereRaw("LOWER(name) LIKE ? ESCAPE '!'", ['%'.$escapedSearch.'%']))
                ->orderBy('name')
                ->get(),
            'search' => $search,
        ]);
    }

    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());

        return back()->with('status', 'Category added.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', ['category' => $category]);
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('status', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        // Friendly message first. The RESTRICT foreign key is the backup lock.
        if ($category->events()->exists()) {
            return back()->withErrors(['delete' => 'Cannot delete: this category still has events.']);
        }

        $category->delete();

        return back()->with('status', 'Category deleted.');
    }
}
