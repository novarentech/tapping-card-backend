<?php

namespace App\Http\Controllers;

use App\Models\Pick;
use App\Http\Requests\StorePickRequest;
use App\Http\Requests\UpdatePickRequest;
use App\Models\Guardiant;
use App\Models\Student;
use App\Traits\ApiResponder;
use App\Traits\WhatsApp;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Request;

class PickController extends Controller
{
    use ApiResponder, WhatsApp;
    /**
     * Gate tap in
     */
    #[Group('Card')]
    public function tapIn(StorePickRequest $request)
    {
        $code = $request->validated()['uuid'];
        Guardiant::whereCode($code)->first()->student->picks()->create();
        return $this->success(null);
    }
    /**
     * Get pick history with some query
     * 
     * Will take today's data if date is not defined
     */
    #[Group('Pick')]
    public function picks(Request $request)
    {
        $request->validate(['date' => 'nullable|date', 'name' => 'nullable|string', 'class' => 'nullable|in:A1,A2']);
        $query = Pick::with(['student', 'student.guardiant']); // sesuaikan relasi kelas

        // Filter berdasarkan date
        if ($request->has('date')) {
            $query->whereDate('created_at', $request->date);
        } else {
            $query->whereDate('created_at', now()->toDateString());
        }

        // Filter berdasarkan student name
        if ($request->has('name')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }

        // Filter berdasarkan class
        if ($request->has('class')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class', $request->class);  // ganti sesuai field di students
            });
        }

        // Ambil hasil
        $picks = $query->orderBy('created_at', 'desc')->get();
        return $this->success($picks);
    }

    /**
     * Retrieve dashboard data
     */
    #[Group('Other')]
    public function dashboard()
    {
        $student = Student::count();
        $done = Pick::whereDate('created_at', now()->toDateString())->count();
        $today = Pick::whereDate('created_at', today())
            ->selectRaw("DATE_FORMAT(created_at, '%H:%i') as time, COUNT(*) as total")
            ->groupBy('time')
            ->orderBy('time')
            ->get();
        $data = [
            "yet" => $student - $done,
            "done" => $done,
            "total" => $student,
            "system" => true,
            "today" => $today,
        ];
        return $this->success($data);
    }

    /**
     * Resend message to parent
     */
    #[Group('Pick')]
    public function resend(Pick $pick)
    {
        if (!$pick->sended) {
            dispatch(function () use ($pick) {
                $this->notify($pick);
            });
        }
        return $this->success(null);
    }
}
