<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Courses', description: 'Course CRUD endpoints')]
class CourseController extends Controller
{
    #[OA\Get(
        path: '/api/courses',
        tags: ['Courses'],
        summary: 'Get all courses',
        security: [['bearerAuth' => []]]
    )]
    #[OA\Response(response: 200, description: 'Courses fetched successfully')]
    public function index(): JsonResponse
    {
        $courses = Course::with('students')->latest()->get();

        return response()->json($courses);
    }

    #[OA\Post(
        path: '/api/courses',
        tags: ['Courses'],
        summary: 'Create a course',
        security: [['bearerAuth' => []]]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['title'],
            properties: [
                new OA\Property(property: 'title', type: 'string', example: 'Laravel API Development'),
                new OA\Property(property: 'description', type: 'string', example: 'Learn API development with Laravel 13'),
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Course created successfully')]
    public function store(CourseRequest $request): JsonResponse
    {
        $course = Course::create($request->validated());

        return response()->json([
            'message' => 'Course created successfully',
            'data' => $course,
        ], 201);
    }

    #[OA\Get(
        path: '/api/courses/{id}',
        tags: ['Courses'],
        summary: 'Get single course',
        security: [['bearerAuth' => []]]
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Course fetched successfully')]
    public function show(Course $course): JsonResponse
    {
        return response()->json($course->load('students'));
    }

    #[OA\Put(
        path: '/api/courses/{id}',
        tags: ['Courses'],
        summary: 'Update course',
        security: [['bearerAuth' => []]]
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['title'],
            properties: [
                new OA\Property(property: 'title', type: 'string', example: 'Laravel API Development'),
                new OA\Property(property: 'description', type: 'string', example: 'Updated course description'),
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Course updated successfully')]
    public function update(CourseRequest $request, Course $course): JsonResponse
    {
        $course->update($request->validated());

        return response()->json([
            'message' => 'Course updated successfully',
            'data' => $course,
        ]);
    }

    #[OA\Delete(
        path: '/api/courses/{id}',
        tags: ['Courses'],
        summary: 'Delete course',
        security: [['bearerAuth' => []]]
    )]
    #[OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'Course deleted successfully')]
    public function destroy(Course $course): JsonResponse
    {
        $course->delete();

        return response()->json([
            'message' => 'Course deleted successfully',
        ]);
    }
}
