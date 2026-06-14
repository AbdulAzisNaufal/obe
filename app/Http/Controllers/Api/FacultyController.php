<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Http\Requests\FacultyRequest;
use App\Http\Resources\FacultyResource;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index(Request $request)
    {
        $query = Faculty::query();
        if ($request->has('search')) {
            $query->where('name', 'ilike', '%' . $request->search . '%')
                  ->orWhere('code', 'ilike', '%' . $request->search . '%');
        }
        return FacultyResource::collection($query->paginate($request->get('per_page', 10)))->additional(['status' => 'success']);
    }

    public function store(FacultyRequest $request)
    {
        $faculty = Faculty::create($request->validated());
        return (new FacultyResource($faculty))->additional(['status' => 'success']);
    }

    public function show(Faculty $faculty)
    {
        $faculty->load('departments'); // Load relasi jurusan saat melihat detail fakultas
        return (new FacultyResource($faculty))->additional(['status' => 'success']);
    }

    public function update(FacultyRequest $request, Faculty $faculty)
    {
        $faculty->update($request->validated());
        return (new FacultyResource($faculty))->additional(['status' => 'success']);
    }

    public function destroy(Faculty $faculty)
    {
        $faculty->delete();
        return response()->json(['status' => 'success', 'message' => 'Data dihapus.', 'data' => null]);
    }
}