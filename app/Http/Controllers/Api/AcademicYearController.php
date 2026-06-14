<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Http\Requests\AcademicYearRequest;
use App\Http\Resources\AcademicYearResource;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    // GET: Ambil semua data (dengan Pagination & Search)
    public function index(Request $request)
    {
        $query = AcademicYear::query();

        if ($request->has('search')) {
            $query->where('name', 'ilike', '%' . $request->search . '%');
        }

        $academicYears = $query->paginate($request->get('per_page', 10));

        return AcademicYearResource::collection($academicYears)->additional([
            'status' => 'success',
            'message' => 'Data tahun akademik berhasil diambil.'
        ]);
    }

    // POST: Simpan data baru
    public function store(AcademicYearRequest $request)
    {
        $academicYear = AcademicYear::create($request->validated());

        return (new AcademicYearResource($academicYear))->additional([
            'status' => 'success',
            'message' => 'Tahun akademik berhasil ditambahkan.'
        ]);
    }

    // GET: Ambil 1 data spesifik
    public function show(AcademicYear $academicYear)
    {
        return (new AcademicYearResource($academicYear))->additional([
            'status' => 'success',
            'message' => 'Detail tahun akademik berhasil diambil.'
        ]);
    }

    // PUT/PATCH: Update data
    public function update(AcademicYearRequest $request, AcademicYear $academicYear)
    {
        $academicYear->update($request->validated());

        return (new AcademicYearResource($academicYear))->additional([
            'status' => 'success',
            'message' => 'Tahun akademik berhasil diperbarui.'
        ]);
    }

    // DELETE: Hapus data
    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Tahun akademik berhasil dihapus.',
            'data' => null
        ]);
    }
}