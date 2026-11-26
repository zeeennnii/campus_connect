<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->query('role', 'student');
        abort_unless(in_array($role, ['student', 'admin'], true), 404);

        $data = $request->validate(['search' => ['nullable', 'string', 'max:150']]);
        $search = trim($data['search'] ?? '');
        $escapedSearch = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower($search));
        $pattern = '%'.$escapedSearch.'%';

        return view('admin.users.index', [
            'role' => $role,
            'search' => $search,
            'users' => User::where('role', $role)
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->whereRaw("LOWER(name) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(email) LIKE ? ESCAPE '!'", [$pattern])))
                ->orderBy('name')->orderBy('id')->paginate(20)->withQueryString(),
        ]);
    }

    public function create(string $role): View
    {
        return view('admin.users.create', ['role' => $role]);
    }

    public function store(Request $request, string $role): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = new User($data);
        $user->role = $role;
        $user->save();

        return redirect()->route('admin.users.index', ['role' => $role])->with('status', ucfirst($role).' added.');
    }

    public function show(User $user): View
    {
        return view('admin.users.show', ['managedUser' => $user]);
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['managedUser' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->fill($data);
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        $user->save();

        return redirect()->route('admin.users.index', ['role' => $user->role])->with('status', 'User updated.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $role = $user->role;

        if ($request->user()->is($user)) {
            return redirect()->route('admin.users.index', ['role' => $role])->withErrors(['delete' => 'You cannot delete your own account.']);
        }

        $photoPath = DB::transaction(function () use ($user) {
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($locked->organizedEvents()->exists()) {
                return false;
            }

            $photoPath = $locked->profile_photo_path;
            $locked->delete();

            return $photoPath;
        });

        if ($photoPath === false) {
            return redirect()->route('admin.users.index', ['role' => $role])->withErrors(['delete' => 'Cannot delete this user because they have organized events.']);
        }

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('admin.users.index', ['role' => $role])->with('status', 'User deleted.');
    }
}
