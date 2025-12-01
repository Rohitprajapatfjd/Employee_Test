<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Container\Attributes\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log as FacadesLog;

class EmployeeController extends Controller
{
    // GET /employees
    public function index(Request $request)
    {
        try {
            $query = Employee::query();

            // Optional: search by name
            if ($request->has('search')) {
                $query->where('name', 'like', '%'.$request->search.'%');
            }

            // Pagination: 5 items per page
            $employees = $query->orderBy('id', 'desc')->paginate(5);

            // If AJAX request, return JSON
           if ($request->ajax()) {

                $html = view('employee_table', compact('employees'))->render();

                // If no records found, send a special message
                if ($employees->count() == 0) {
                    $html = '<tr><td colspan="10" class="text-center text-danger fw-bold">No Data Found</td></tr>';
                }

                return response()->json([
                    'status' => 200,
                    'data' => $html,
                    'pagination' => (string) $employees->links('pagination::bootstrap-5')
                ]);
            }

            // Normal Blade view
            return view('dashboard', compact('employees'));

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Something went wrong: '.$e->getMessage()
            ], 500);
        }
    }

    // POST /employees
    public function store(StoreEmployeeRequest $request)
    {
        try {
            $validated = $request->validated();
            $employee = Employee::create($validated);

            return response()->json([
                'status' => 201,
                'message' => 'Employee created successfully',
                'data' => $employee
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to create employee: '.$e->getMessage()
            ], 500);
        }
    }

    // GET /employees/{id}
    public function show($id)
    {
        try {
            $employee = Employee::findOrFail($id);

            return response()->json([
                'status' => 200,
                'message' => 'Employee retrieved successfully',
                'data' => $employee
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Employee not found'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Something went wrong: '.$e->getMessage()
            ], 500);
        }
    }

    // PUT /employees/{id}
    public function update(UpdateEmployeeRequest $request, $id)
    {
        try {
            FacadesLog::info($request->all());
            $employee = Employee::findOrFail($id);
            $validated = $request->validated();
            $employee->update($validated);

            return response()->json([
                'status' => 200,
                'message' => 'Employee updated successfully',
                'data' => $employee
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Employee not found'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to update employee: '.$e->getMessage()
            ], 500);
        }
    }

    // DELETE /employees/{id}
    public function destroy($id)
    {
        try {
            $employee = Employee::findOrFail($id);
            $employee->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Employee deleted successfully'
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Employee not found'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to delete employee: '.$e->getMessage()
            ], 500);
        }
    }
}
