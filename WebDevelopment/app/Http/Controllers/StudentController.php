<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private function rules(?int $id = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($id),
            ],

            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'date_of_birth' => 'required|date|before:today',
        ];
    }

    public function index()
    {
        return view('students.index');
    }

    public function data(Request $request)
    {
        $search = $request->query('search', '');
        $page = max((int) $request->query('page', 1), 1);
        $pageSize = 10;

        $query = Student::query();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $total = $query->count();
        $students = $query
            ->latest()
            ->skip(($page - 1) * $pageSize)
            ->take($pageSize)
            ->get();

        $lastPage = max((int) ceil($total / $pageSize), 1);

        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Student::create($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate($this->rules($student->id));

        $student->update($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}