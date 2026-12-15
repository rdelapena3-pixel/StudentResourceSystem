<?php

namespace App\Http\Controllers;

use App\Services\StudentMapper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentIntegrationController extends Controller
{
    public function __construct(
        protected StudentMapper $studentMapper
    ) {}

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id'    => ['required', 'string', 'max:50'],
            'full_name'     => ['required', 'string', 'max:255'],
            'email_address' => ['required', 'email', 'max:255'],
            'year_level'    => ['required', 'integer', 'between:1,5'],
        ]);

        $mappedStudent = $this->studentMapper->map($validated);

        return response()->json([
            'message' => 'Student data validated and mapped successfully.',
            'student' => $mappedStudent,
        ], 201);
    }
}
