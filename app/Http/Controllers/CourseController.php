<?php
namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller {
    public function index() {
        return response()->json(Course::all(), 200); // Devuelve todos los cursos
    }

    public function store(Request $request) {
        $course = Course::create($request->all()); // Crea un curso nuevo
        return response()->json($course, 201);
    }

    public function update(Request $request, $id) {
        $course = Course::findOrFail($id);
        $course->update($request->all());
        return response()->json($course, 200);
    }

    public function destroy($id) {
        Course::destroy($id);
        return response()->json(null, 204);
    }
}