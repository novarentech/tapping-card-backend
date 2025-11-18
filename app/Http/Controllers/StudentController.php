<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Traits\ApiResponder;
use Dedoc\Scramble\Attributes\Group;

class StudentController extends Controller
{
    use ApiResponder;
    /**
     * Display a listing of the resource.
     */
    #[Group('Student')]
    public function index()
    {
        $students = Student::with('guardiant')->get();
        return $this->success(StudentResource::collection($students));
    }

    /**
     * Store a newly created resource in storage.
     */
    #[Group('Student')]
    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());
        $student->load('guardiant');
        return $this->created(new StudentResource($student));
    }

    /**
     * Display the specified resource.
     */
    #[Group('Student')]
    public function show(Student $student)
    {
        $student->load('guardiant');
        return $this->success(new StudentResource($student));
    }

    /**
     * Update the specified resource in storage.
     */
    #[Group('Student')]
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());
        $student->load('guardiant');
        return $this->success(new StudentResource($student));
    }

    /**
     * Remove the specified resource from storage.
     */
    #[Group('Student')]
    public function destroy(Student $student)
    {
        $student->delete();
        return $this->deleted();
    }
}
