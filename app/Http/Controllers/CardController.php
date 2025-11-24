<?php

namespace App\Http\Controllers;

use App\Http\Resources\GuardiantResource;
use App\Models\Guardiant;
use App\Traits\ApiResponder;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CardController extends Controller
{
    use ApiResponder;
    /**
     * Reserve card for activation
     * 
     * Reserve card for 5 minutes
     */
    #[Group('Card')]
    public function reserveCard(Guardiant $guardiant)
    {
        if ($guardiant->code != null) {
            throw new AccessDeniedHttpException;
        }
        $guardiant->update(['code' => 'will']);
        dispatch(function () use ($guardiant) {
            $id = $guardiant->id;
            Guardiant::whereId($id)->whereCode('will')->update(['code' => null]);
        })->delay(now()->addMinutes(5));
        $guardiant->load('student');
        return $this->success(new GuardiantResource($guardiant));
    }

    /**
     * Card activation via RFID
     * 
     * Use RFID Token for token field, don't need Bearer token
     */
    #[Group('Card')]
    public function activate(Request $request)
    {
        $request->validate(['uuid' => 'required|string|unique:guardiants,code', 'token' => 'required|string']);

        if ($request->token != config('auth.card')) throw new AccessDeniedHttpException;
        $guardiant = Guardiant::whereCode('will')->first();
        if ($guardiant == null) throw new NotFoundHttpException;

        $guardiant->update(['code' => $request->uuid]);
        $guardiant->load('student');
        return $this->success(new GuardiantResource($guardiant));
    }
    /**
     * Deactivate card
     */
    #[Group('Card')]
    public function deactivate(Guardiant $guardiant)
    {
        if ($guardiant->code == null || $guardiant->code == 'will') {
            throw new AccessDeniedHttpException;
        }
        $guardiant->update(['code' => null]);
        $guardiant->load('student');
        return $this->success(new GuardiantResource($guardiant));
    }
}
