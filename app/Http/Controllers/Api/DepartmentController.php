<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Http\Requests\DepartmentRequest;
use App\Http\Resources\DepartmentResource;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Department::with('faculty'); // Eager loading relasi Fakultas

        if ($request->has('search')) {
            $query->where('name', 'ilike', '%' . $request->search . '%')
                  ->orWhere('code', 'ilike', '%' . $request->search . '%');
        }

        if ($request->has('faculty_id')) {
            $query->where('faculty_id', $request->faculty_id);
        }

        return DepartmentResource::collection($query->paginate($request->get('per_page', 10)))->additional(['status' => 'success']);
    }

    public function store(DepartmentRequest $request)
    {
        $department = Department::create($request->validated());
        return (new DepartmentResource($department->load('faculty')))->additional(['status' => 'success']);
    }

    public function show(Department $department)
    {
        $department->load('faculty');
        return (new DepartmentResource($department))->additional(['status' => 'success']);
    }

    public function update(DepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());
        return (new DepartmentResource($department->load('faculty')))->additional(['status' => 'success']);
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return response()->json(['status' => 'success', 'message' => 'Data dihapus.', 'data' => null]);
    }
}