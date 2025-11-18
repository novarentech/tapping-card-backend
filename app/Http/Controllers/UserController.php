<?php

namespace App\Http\Controllers;

use App\Http\Requests\EditProfileRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponder;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    use ApiResponder;
    /**
     * Display a listing of the resource.
     */
    #[Group('User')]
    public function index()
    {
        $users = User::all();
        return $this->success(UserResource::collection($users));
    }

    /**
     * Store a newly created resource in storage.
     */
    #[Group('User')]
    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->validated());
        return $this->created(new UserResource($user));
    }

    /**
     * Display the specified resource.
     */
    #[Group('User')]
    public function show(User $user)
    {
        return $this->success(new UserResource($user));
    }

    /**
     * Update the specified resource in storage.
     */
    #[Group('User')]
    public function update(EditProfileRequest $request)
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user = User::find(Auth::id());
        $user->update($data);
        return $this->success(new UserResource($user));
    }

    /**
     * Remove the specified resource from storage.
     */
    #[Group('User')]
    public function destroy(User $user)
    {
        Gate::allowIf(function ($authUser) use ($user) {
            return User::count() > 1 && $authUser->id != $user->id;
        });
        $user->delete();
        return $this->deleted();
    }
}
