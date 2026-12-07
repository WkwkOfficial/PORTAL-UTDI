<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('id')->get();
        $query = User::with('category')
            ->orderByRaw("CASE WHEN role = ? THEN 0 ELSE 1 END", [User::ROLE_SUPER_ADMIN])
            ->orderBy('category_id')
            ->orderBy('name');

        if ($request->filled('division')) {
            if ($request->division === 'super_admin') {
                $query->where('role', User::ROLE_SUPER_ADMIN);
            } else {
                $query->where('role', User::ROLE_DIVISION_ADMIN)
                    ->where('category_id', $request->division);
            }
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $accounts = $query->get();

        return view('admin.users.index', compact('accounts', 'categories'));
    }

    public function create()
    {
        return view('admin.users.form', [
            'account' => new User(['role' => User::ROLE_DIVISION_ADMIN]),
            'categories' => Category::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateAccount($request);
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Akun admin divisi berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', [
            'account' => $user,
            'categories' => Category::orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        if ($user->id === $request->user()->id && $request->input('role') !== User::ROLE_SUPER_ADMIN) {
            return back()
                ->withErrors(['role' => 'Anda tidak dapat menurunkan peran akun Super Admin yang sedang dipakai.'])
                ->withInput();
        }

        $data = $this->validateAccount($request, $user);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data akun admin berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang aktif login.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun admin berhasil dihapus.');
    }

    private function validateAccount(Request $request, ?User $existingUser = null): array
    {
        $role = $request->input('role');

        $passwordRules = $existingUser
            ? ['nullable', 'confirmed', Password::min(8)]
            : ['required', 'confirmed', Password::min(8)];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($existingUser?->id),
            ],
            'role' => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_DIVISION_ADMIN])],
            'category_id' => [
                Rule::requiredIf($role === User::ROLE_DIVISION_ADMIN),
                'nullable',
                'exists:categories,id',
            ],
            'password' => $passwordRules,
        ], [
            'name.required' => 'Nama akun wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'role.required' => 'Peran akses wajib dipilih.',
            'category_id.required' => 'Divisi wajib dipilih untuk Admin Divisi.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        if ($validated['role'] === User::ROLE_SUPER_ADMIN) {
            $validated['category_id'] = null;
        }

        return $validated;
    }
}
