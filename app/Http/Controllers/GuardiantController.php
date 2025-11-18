<?php

namespace App\Http\Controllers;

use App\Models\Guardiant;
use App\Http\Requests\StoreGuardiantRequest;
use App\Http\Requests\UpdateGuardiantRequest;
use App\Http\Resources\GuardiantResource;
use App\Traits\ApiResponder;
use Dedoc\Scramble\Attributes\Group;

class GuardiantController extends Controller
{
    use ApiResponder;
    /**
     * Display a listing of the resource.
     */
    #[Group('Guardiant')]
    public function index()
    {
        $guardiants = Guardiant::with('student')->get();
        return $this->success(GuardiantResource::collection($guardiants));
    }

    /**
     * Store a newly created resource in storage.
     */
    #[Group('Guardiant')]
    public function store(StoreGuardiantRequest $request)
    {
        $guardiant = Guardiant::create($request->validated());
        $guardiant->load('student');
        return $this->created(new GuardiantResource($guardiant));
    }

    /**
     * Display the specified resource.
     */
    #[Group('Guardiant')]
    public function show(Guardiant $guardiant)
    {
        $guardiant->load('student');
        return $this->success(new GuardiantResource($guardiant));
    }

    /**
     * Update the specified resource in storage.
     */
    #[Group('Guardiant')]
    public function update(UpdateGuardiantRequest $request, Guardiant $guardiant)
    {
        $guardiant->update($request->validated());
        $guardiant->load('student');
        return $this->success(new GuardiantResource($guardiant));
    }

    /**
     * Remove the specified resource from storage.
     */
    #[Group('Guardiant')]
    public function destroy(Guardiant $guardiant)
    {
        $guardiant->delete();
        return $this->deleted();
    }
}
