<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\AcademicYear;
use App\Models\Batch;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\User;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\CreateDepartmentRequest;
use App\Http\Requests\CreateSubjectRequest;
use App\Http\Requests\CreateAcademicYearRequest;
use App\Http\Requests\CreateBatchRequest;
use App\Http\Requests\CreateScheduleRequest;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\AcademicYearResource;
use App\Http\Resources\BatchResource;
use App\Http\Resources\SubjectResource;
use App\Http\Resources\ScheduleResource;
use App\Http\Resources\UserResource;
use App\Services\AutoEnrollService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ITController extends Controller
{
    // Departments
    public function listDepartments() { return DepartmentResource::collection(Department::all()); }
    public function storeDepartment(CreateDepartmentRequest $request) {
        return new DepartmentResource(Department::create($request->validated()));
    }
    public function updateDepartment(Request $request, Department $department) {
        $data = $request->validate(['name' => 'required|unique:departments,name,'.$department->id]);
        $department->update($data);
        return new DepartmentResource($department);
    }
    public function deleteDepartment(Department $department) { $department->delete(); return response()->noContent(); }

    // Academic Years
    public function listYears() { return AcademicYearResource::collection(AcademicYear::all()); }
    public function storeYear(CreateAcademicYearRequest $request) {
        return new AcademicYearResource(AcademicYear::create($request->validated()));
    }
    public function updateYear(Request $request, AcademicYear $year) {
        $data = $request->validate(['name' => 'required|unique:academic_years,name,'.$year->id]);
        $year->update($data);
        return new AcademicYearResource($year);
    }
    public function deleteYear(AcademicYear $year) { $year->delete(); return response()->noContent(); }

    // Batches
    public function listBatches() { return BatchResource::collection(Batch::with(['academicYear', 'department'])->get()); }
    public function storeBatch(CreateBatchRequest $request) {
        return new BatchResource(Batch::create($request->validated()));
    }
    public function updateBatch(Request $request, Batch $batch) {
        $data = $request->validate([
            'year_id' => 'sometimes|exists:academic_years,id',
            'department_id' => 'sometimes|exists:departments,id',
            'name' => 'nullable|string'
        ]);
        $batch->update($data);
        return new BatchResource($batch);
    }
    public function deleteBatch(Batch $batch) { $batch->delete(); return response()->noContent(); }

    // Subjects
    public function listSubjects() { return SubjectResource::collection(Subject::with(['department', 'doctor', 'assistant'])->get()); }
    public function storeSubject(CreateSubjectRequest $request) {
        return new SubjectResource(Subject::create($request->validated()));
    }
    public function updateSubject(Request $request, Subject $subject) {
        $data = $request->validate([
            'name' => 'sometimes|string',
            'department_id' => 'sometimes|exists:departments,id',
            'doctor_id' => 'sometimes|exists:users,id,role,doctor',
            'assistant_id' => 'sometimes|exists:users,id,role,assistant',
        ]);
        $subject->update($data);
        return new SubjectResource($subject);
    }
    public function deleteSubject(Subject $subject) { $subject->delete(); return response()->noContent(); }

    // Users Management
    public function listUsers() { return UserResource::collection(User::all()); }
    public function storeUser(CreateUserRequest $request) {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        return new UserResource(User::create($data));
    }
    public function updateUser(UpdateUserRequest $request, User $user) {
        $data = $request->validated();
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);
        return new UserResource($user);
    }
    public function deleteUser(User $user) { $user->delete(); return response()->noContent(); }

    // Schedules
    public function listSchedules() { return ScheduleResource::collection(Schedule::with('subject')->get()); }
    public function storeSchedule(CreateScheduleRequest $request) {
        return new ScheduleResource(Schedule::create($request->validated()));
    }
    public function updateSchedule(Request $request, Schedule $schedule) {
        $data = $request->validate([
            'subject_id' => 'sometimes|exists:subjects,id',
            'date' => 'sometimes|date',
            'start_time' => 'sometimes',
            'end_time' => 'sometimes',
        ]);
        $schedule->update($data);
        return new ScheduleResource($schedule);
    }
    public function deleteSchedule(Schedule $schedule) { $schedule->delete(); return response()->noContent(); }

    public function autoEnroll(Request $request, $id, AutoEnrollService $service)
    {
        $student = User::findOrFail($id);
        $count = $service->enrollStudent($student);
        return response()->json(['message' => "Successfully enrolled in $count subjects."]);
    }
}
