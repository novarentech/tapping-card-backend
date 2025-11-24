<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Traits\ApiResponder;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    use ApiResponder;
    /**
     * Get all students
     */
    #[Group('Student')]
    public function index()
    {
        $students = Student::with('guardiant')->get();
        return $this->success(StudentResource::collection($students));
    }

    /**
     * Create new student
     * 
     */
    #[Group('Student')]
    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());
        $student->load('guardiant');
        return $this->created(new StudentResource($student));
    }

    /**
     * Get student detail
     */
    #[Group('Student')]
    public function show(Student $student)
    {
        $student->load('guardiant');
        return $this->success(new StudentResource($student));
    }

    /**
     * Update student data
     */
    #[Group('Student')]
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());
        $student->load('guardiant');
        return $this->success(new StudentResource($student));
    }

    /**
     * Delete student
     */
    #[Group('Student')]
    public function destroy(Student $student)
    {
        $student->delete();
        return $this->deleted();
    }
    /**
     * Search student by name or class
     */
    #[Group('Student')]
    public function search(Request $request)
    {
        $request->validate(['name' => 'nullable|string', 'class' => 'nullable|in:A1,A2']);
        $name  = $request->input('name');
        $class = $request->input('class');

        $query = Student::query();

        // Jika search berdasarkan nama (LIKE)
        if ($name) {
            $query->where('name', 'like', "%{$name}%");
        }

        // Jika search berdasarkan class (persis)
        if ($class) {
            $query->where('class', $class);
        }

        $students = $query->with('guardiant')->get();
        return $this->success(StudentResource::collection($students));
    }
}
