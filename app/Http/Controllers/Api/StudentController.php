<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Students', description: 'Student CRUD endpoints')]
class StudentController extends Controller
{
    #[OA\Get(
        path: '/api/students',
        tags: ['Students'],
        summary: 'Get all students',
        security: [['bearerAuth' => []]]
    )]
    #[OA\Response(response: 200, description: 'Students fetched successfully')]
    public function index(): JsonResponse
    {
        $students = Student::with('courses')->latest()->get();

        return response()->json($students);
    }

    #[OA\Post(
        path: '/api/students',
        tags: ['Students'],
        summary: 'Create a student',
        security: [['bearerAuth' => []]]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'email'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Ali Khan'),
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ali@example.com'),
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Student created successfully')]
    public function store(StudentRequest $request): JsonResponse
    {
        $student = Student::create($request->validated());

        return response()->json([
            'message' => 'Student created successfully',
            'data' => $student,
        ], 201);
    }

    #[OA\Get(
        path: '/api/students/{id}',
        tags: ['Students'],
        summary: 'Get single student',
        security: [['bearerAuth' => []]]
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Student fetched successfully')]
    public function show(Student $student): JsonResponse
    {
        return response()->json($student->load('courses'));
    }

    #[OA\Put(
        path: '/api/students/{id}',
        tags: ['Students'],
        summary: 'Update student',
        security: [['bearerAuth' => []]]
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'email'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Ahmad Khan'),
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ali@example.com'),
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Student updated successfully')]
    public function update(StudentRequest $request, Student $student): JsonResponse
    {
        $student->update($request->validated());

        return response()->json([
            'message' => 'Student updated successfully',
            'data' => $student,
        ]);
    }

    #[OA\Delete(
        path: '/api/students/{id}',
        tags: ['Students'],
        summary: 'Delete student',
        security: [['bearerAuth' => []]]
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Student deleted successfully')]
    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully',
        ]);
    }

    #[OA\Post(
        path: '/api/students/{student}/courses',
        tags: ['Students'],
        summary: 'Attach courses to student with pivot data',
        security: [['bearerAuth' => []]]
    )]
    #[OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(
                    property: 'courses',
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'course_id', type: 'integer', example: 1),
                            new OA\Property(property: 'status', type: 'string', example: 'active'),
                            new OA\Property(property: 'enrolled_at', type: 'string', format: 'date', example: '2026-04-09'),
                        ],
                        type: 'object'
                    )
                ),
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Courses attached successfully')]
    public function attachCourses(Request $request, Student $student): JsonResponse
    {
        $validated = $request->validate([
            'courses' => ['required', 'array', 'min:1'],
            'courses.*.course_id' => ['required', 'exists:courses,id'],
            'courses.*.status' => ['nullable', 'string', 'max:50'],
            'courses.*.enrolled_at' => ['nullable', 'date'],
        ]);

        $syncData = [];

        foreach ($validated['courses'] as $course) {
            $syncData[$course['course_id']] = [
                'status' => $course['status'] ?? 'active',
                'enrolled_at' => $course['enrolled_at'] ?? now()->toDateString(),
            ];
        }

        $student->courses()->syncWithoutDetaching($syncData);

        return response()->json([
            'message' => 'Courses attached successfully',
            'data' => $student->load('courses'),
        ]);
    }

    #[OA\Delete(
        path: '/api/students/{student}/courses/{course}',
        tags: ['Students'],
        summary: 'Detach one course from student',
        security: [['bearerAuth' => []]]
    )]
    #[OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Course detached successfully')]
    public function detachCourse(Student $student, int $course): JsonResponse
    {
        $student->courses()->detach($course);

        return response()->json([
            'message' => 'Course detached successfully',
            'data' => $student->load('courses'),
        ]);
    }
}
