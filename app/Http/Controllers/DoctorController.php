<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Lecture;
use App\Models\Quiz;
use App\Models\Task;
use App\Models\Notification;
use App\Models\User;
use App\Http\Requests\CreateLectureRequest;
use App\Http\Requests\CreateQuizRequest;
use App\Http\Requests\CreateTaskRequest;
use App\Http\Requests\CreateNotificationRequest;
use App\Http\Resources\SubjectResource;
use App\Http\Resources\LectureResource;
use App\Http\Resources\QuizResource;
use App\Http\Resources\TaskResource;
use App\Http\Resources\SubmissionResource;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DoctorController extends Controller
{
    public function subjects(Request $request)
    {
        return SubjectResource::collection($request->user()->assignedSubjectsAsDoctor()->with('department')->get());
    }

    // Lectures
    public function storeLecture(CreateLectureRequest $request, Subject $subject)
    {
        Gate::authorize('view', $subject);
        $data = $request->validated();
        $data['subject_id'] = $subject->id;
        $data['created_by_doctor_id'] = auth()->id();
        return new LectureResource(Lecture::create($data));
    }
    public function updateLecture(Request $request, Lecture $lecture) {
        Gate::authorize('update', $lecture);
        $lecture->update($request->validate(['title' => 'sometimes', 'file_url' => 'sometimes']));
        return new LectureResource($lecture);
    }
    public function deleteLecture(Lecture $lecture) {
        Gate::authorize('delete', $lecture);
        $lecture->delete();
        return response()->noContent();
    }

    // Quizzes
    public function storeQuiz(CreateQuizRequest $request, Subject $subject)
    {
        Gate::authorize('view', $subject);
        $data = $request->validated();
        $data['subject_id'] = $subject->id;
        return new QuizResource(Quiz::create($data));
    }
    public function updateQuiz(Request $request, Quiz $quiz) {
        Gate::authorize('update', $quiz);
        $quiz->update($request->validate(['title' => 'sometimes', 'start_date' => 'sometimes|date', 'end_date' => 'sometimes|date']));
        return new QuizResource($quiz);
    }
    public function deleteQuiz(Quiz $quiz) {
        Gate::authorize('delete', $quiz);
        $quiz->delete();
        return response()->noContent();
    }

    // Tasks
    public function storeTask(CreateTaskRequest $request, Subject $subject)
    {
        Gate::authorize('view', $subject);
        $data = $request->validated();
        $data['subject_id'] = $subject->id;
        return new TaskResource(Task::create($data));
    }
    public function updateTask(Request $request, Task $task) {
        Gate::authorize('update', $task);
        $task->update($request->validate(['title' => 'sometimes', 'deadline' => 'sometimes|date']));
        return new TaskResource($task);
    }
    public function deleteTask(Task $task) {
        Gate::authorize('delete', $task);
        $task->delete();
        return response()->noContent();
    }

    public function submissions(Task $task)
    {
        Gate::authorize('view', $task->subject);
        return SubmissionResource::collection($task->submissions()->with('student')->get());
    }

    public function sendNotification(CreateNotificationRequest $request)
    {
        $validated = $request->validated();

        foreach ($validated['student_ids'] as $studentId) {
            Notification::create([
                'user_id' => $studentId,
                'sender_id' => auth()->id(),
                'sender_type' => 'doctor',
                'title' => $validated['title'],
                'body' => $validated['body'],
                'deep_link' => $validated['deep_link'],
            ]);
        }

        return response()->json(['message' => 'Notifications sent successfully']);
    }
}
