<?php

use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ITController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public Auth
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::patch('/me', [AuthController::class, 'updateMe']);

    // IT Management
    Route::middleware('role:it')->prefix('it')->group(function () {
        Route::get('/departments', [ITController::class, 'listDepartments']);
        Route::post('/departments', [ITController::class, 'storeDepartment']);
        Route::patch('/departments/{department}', [ITController::class, 'updateDepartment']);
        Route::delete('/departments/{department}', [ITController::class, 'deleteDepartment']);

        Route::get('/academic-years', [ITController::class, 'listYears']);
        Route::post('/academic-years', [ITController::class, 'storeYear']);
        Route::patch('/academic-years/{year}', [ITController::class, 'updateYear']);
        Route::delete('/academic-years/{year}', [ITController::class, 'deleteYear']);

        Route::get('/batches', [ITController::class, 'listBatches']);
        Route::post('/batches', [ITController::class, 'storeBatch']);
        Route::patch('/batches/{batch}', [ITController::class, 'updateBatch']);
        Route::delete('/batches/{batch}', [ITController::class, 'deleteBatch']);

        Route::get('/subjects', [ITController::class, 'listSubjects']);
        Route::post('/subjects', [ITController::class, 'storeSubject']);
        Route::patch('/subjects/{subject}', [ITController::class, 'updateSubject']);
        Route::delete('/subjects/{subject}', [ITController::class, 'deleteSubject']);

        Route::get('/schedules', [ITController::class, 'listSchedules']);
        Route::post('/schedules', [ITController::class, 'storeSchedule']);
        Route::patch('/schedules/{schedule}', [ITController::class, 'updateSchedule']);
        Route::delete('/schedules/{schedule}', [ITController::class, 'deleteSchedule']);

        Route::get('/users', [ITController::class, 'listUsers']);
        Route::post('/users', [ITController::class, 'storeUser']);
        Route::patch('/users/{user}', [ITController::class, 'updateUser']);
        Route::delete('/users/{user}', [ITController::class, 'deleteUser']);

        Route::post('/students/{id}/auto-enroll', [ITController::class, 'autoEnroll']);
    });

    // Student
    Route::middleware('role:student')->prefix('student')->group(function () {
        Route::get('/subjects', [StudentController::class, 'subjects']);
        Route::get('/subjects/{subject}/lectures', [StudentController::class, 'lectures']);
        Route::get('/subjects/{subject}/sections', [StudentController::class, 'sections']);
        Route::get('/tasks', [StudentController::class, 'tasks']);
        Route::post('/tasks/{task}/submit', [StudentController::class, 'submitTask']);
        Route::get('/notifications', [StudentController::class, 'notifications']);
        Route::patch('/notifications/{notification}/read', [StudentController::class, 'markNotificationRead']);
    });

    // Doctor
    Route::middleware('role:doctor')->prefix('doctor')->group(function () {
        Route::get('/subjects', [DoctorController::class, 'subjects']);
        Route::post('/subjects/{subject}/lectures', [DoctorController::class, 'storeLecture']);
        Route::patch('/lectures/{lecture}', [DoctorController::class, 'updateLecture']);
        Route::delete('/lectures/{lecture}', [DoctorController::class, 'deleteLecture']);

        Route::post('/subjects/{subject}/quizzes', [DoctorController::class, 'storeQuiz']);
        Route::patch('/quizzes/{quiz}', [DoctorController::class, 'updateQuiz']);
        Route::delete('/quizzes/{quiz}', [DoctorController::class, 'deleteQuiz']);

        Route::post('/subjects/{subject}/tasks', [DoctorController::class, 'storeTask']);
        Route::patch('/tasks/{task}', [DoctorController::class, 'updateTask']);
        Route::delete('/tasks/{task}', [DoctorController::class, 'deleteTask']);

        Route::get('/tasks/{task}/submissions', [DoctorController::class, 'submissions']);
        Route::post('/notifications', [DoctorController::class, 'sendNotification']);
    });

    // Assistant
    Route::middleware('role:assistant')->prefix('assistant')->group(function () {
        Route::get('/subjects', [AssistantController::class, 'subjects']);
        Route::post('/subjects/{subject}/sections', [AssistantController::class, 'storeSection']);
        Route::patch('/sections/{section}', [AssistantController::class, 'updateSection']);
        Route::delete('/sections/{section}', [AssistantController::class, 'deleteSection']);
    });

    // Community
    Route::get('/posts', [CommunityController::class, 'listPosts']);
    Route::post('/posts', [CommunityController::class, 'storePost']);
    Route::patch('/posts/{post}', [CommunityController::class, 'updatePost']);
    Route::delete('/posts/{post}', [CommunityController::class, 'deletePost']);
    Route::get('/posts/{post}/comments', [CommunityController::class, 'listComments']);
    Route::post('/posts/{post}/comments', [CommunityController::class, 'storeComment']);
    Route::post('/posts/{post}/reactions', [CommunityController::class, 'react']);
    Route::delete('/posts/{post}/reactions', [CommunityController::class, 'removeReaction']);
});
