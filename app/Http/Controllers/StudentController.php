<?php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller {
    public function index() {
        return response()->json(Student::all(), 200); // Devuelve todos los estudiantes
    }

    public function store(Request $request) {
        // Importante: El request incluirá el course_id desde Vue
        $student = Student::create($request->all());
        return response()->json($student, 201);
    }

    public function update(Request $request, $id) {
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return response()->json($student, 200);
    }

    public function destroy($id) {
        Student::destroy($id);
        return response()->json(null, 204);
    }
}