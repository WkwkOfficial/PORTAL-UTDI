<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreUserRequest;
use App\Http\Requests\Api\UpdateUserRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\UserResource;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', User::class);

        $query = User::with('category')
            ->orderByRaw('CASE WHEN role = ? THEN 0 ELSE 1 END', [User::ROLE_SUPER_ADMIN])
            ->orderBy('category_id')
            ->orderBy('name');

        if ($request->filled('division')) {
            if ($request->input('division') === User::ROLE_SUPER_ADMIN) {
                $query->where('role', User::ROLE_SUPER_ADMIN);
            } else {
                $query->where('role', User::ROLE_DIVISION_ADMIN)
                    ->where('category_id', $request->input('division'));
            }
        }

        if ($request->filled('q')) {
            $term = (string) $request->input('q');

            $query->where(function ($sub) use ($term) {
                $sub->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            });
        }

        return UserResource::collection($query->get());
    }

    public function meta(): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        return response()->json([
            'data' => [
                'categories' => CategoryResource::collection(Category::orderBy('id')->get())->resolve(),
                'roles' => [
                    ['value' => User::ROLE_SUPER_ADMIN, 'label' => 'Super Admin'],
                    ['value' => User::ROLE_DIVISION_ADMIN, 'label' => 'Admin Divisi'],
                ],
            ],
        ]);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = User::create($request->validated());

        return (new UserResource($user->load('category')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(User $user): UserResource
    {
        $this->authorize('view', $user);

        return new UserResource($user->loadMissing('category'));
    }

    public function update(UpdateUserRequest $request, User $user): UserResource
    {
        if ($user->id === $request->user()->id && $request->input('role') !== User::ROLE_SUPER_ADMIN) {
            throw ValidationException::withMessages([
                'role' => ['Anda tidak dapat menurunkan peran akun Super Admin yang sedang dipakai.'],
            ]);
        }

        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return new UserResource($user->load('category'));
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        $this->authorize('delete', $user);

        if ($user->id === $request->user()->id) {
            throw ValidationException::withMessages([
                'user' => ['Anda tidak dapat menghapus akun yang sedang aktif login.'],
            ]);
        }

        $user->delete();

        return response()->json(['message' => 'Akun admin berhasil dihapus.']);
    }
}
