<?php

namespace App\Http\Controllers;

use App\Models\Guardiant;
use App\Http\Requests\StoreGuardiantRequest;
use App\Http\Requests\UpdateGuardiantRequest;
use App\Http\Resources\GuardiantResource;
use App\Traits\ApiResponder;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Request;

class GuardiantController extends Controller
{
    use ApiResponder;
    /**
     * Get all guardiants
     */
    #[Group('Guardiant')]
    public function index()
    {
        $guardiants = Guardiant::with('student')->get();
        return $this->success(GuardiantResource::collection($guardiants));
    }

    /**
     * Create new guardiant
     */
    #[Group('Guardiant')]
    public function store(StoreGuardiantRequest $request)
    {
        $guardiant = Guardiant::create($request->validated());
        $guardiant->load('student');
        return $this->created(new GuardiantResource($guardiant));
    }

    /**
     * Get guardiant data
     */
    #[Group('Guardiant')]
    public function show(Guardiant $guardiant)
    {
        $guardiant->load('student');
        return $this->success(new GuardiantResource($guardiant));
    }

    /**
     * Update guardiant data
     */
    #[Group('Guardiant')]
    public function update(UpdateGuardiantRequest $request, Guardiant $guardiant)
    {
        $guardiant->update($request->validated());
        $guardiant->load('student');
        return $this->success(new GuardiantResource($guardiant));
    }

    /**
     * Delete guardiant data
     */
    #[Group('Guardiant')]
    public function destroy(Guardiant $guardiant)
    {
        $guardiant->delete();
        return $this->deleted();
    }

    /**
     * Search guardiant by name or card status
     */
    #[Group('Guardiant')]
    public function search(Request $request)
    {
        $request->validate(['name' => 'nullable|string', 'active' => 'nullable|string|in:false,true']);
        $name  = $request->input('name');
        $active = $request->input('active');

        $query = Guardiant::query();
        if ($name) {
            $query->where('name', 'like', "%{$name}%");
        }
        if ($active) {
            $active == 'true' ? $query->whereNotNull('code') : $query->whereNull('code');
        }

        $guardiants = $query->with('student')->get();
        return $this->success(GuardiantResource::collection($guardiants));
    }
}
