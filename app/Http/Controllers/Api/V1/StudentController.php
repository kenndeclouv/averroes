<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\StudentResource;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of students with search, filters, and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Student::with(['User', 'Classes', 'Room']);

        // Search by name, full_name, nis, or nisn
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        // Filter by class
        if ($classId = $request->input('class_id')) {
            $query->where('class_id', $classId);
        }

        // Filter by room (asrama)
        if ($roomId = $request->input('room_id')) {
            $query->where('room_id', $roomId);
        }

        // Filter by gender
        if ($gender = $request->input('gender')) {
            $query->where('gender', strtolower($gender));
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('student_status', $status);
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'name');
        $sortOrder = strtolower($request->input('sort_order', 'asc')) === 'desc' ? 'desc' : 'asc';
        $allowedSorts = ['id', 'name', 'full_name', 'nis', 'nisn', 'created_at', 'quran_memorization'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('name', 'asc');
        }

        $perPage = min(max((int) $request->input('per_page', 15), 1), 100);
        $students = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar data santri berhasil diambil',
            'data' => StudentResource::collection($students),
            'meta' => [
                'current_page' => $students->currentPage(),
                'last_page' => $students->lastPage(),
                'per_page' => $students->perPage(),
                'total' => $students->total(),
            ],
        ]);
    }

    /**
     * Display the specified student by ID, NIS, or NISN.
     */
    public function show(string $identifier): JsonResponse
    {
        $student = Student::with(['User', 'Classes', 'Room', 'parents'])
            ->where('id', $identifier)
            ->orWhere('nis', $identifier)
            ->orWhere('nisn', $identifier)
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Data santri tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail santri berhasil diambil',
            'data' => new StudentResource($student),
        ]);
    }

    /**
     * Get summary statistics of students (e.g. for landing page or dashboard).
     */
    public function statistics(): JsonResponse
    {
        $total = Student::count();
        $maleCount = Student::where('gender', 'male')->count();
        $femaleCount = Student::where('gender', 'female')->count();
        $avgQuran = (float) Student::whereNotNull('quran_memorization')->avg('quran_memorization');

        return response()->json([
            'success' => true,
            'message' => 'Statistik santri berhasil diambil',
            'data' => [
                'total_students' => $total,
                'male_students' => $maleCount,
                'female_students' => $femaleCount,
                'avg_quran_memorization_juz' => round($avgQuran, 1),
            ],
        ]);
    }
}

