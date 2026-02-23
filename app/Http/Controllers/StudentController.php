<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Task;
use App\Models\Submission;
use App\Models\Notification;
use App\Http\Resources\SubjectResource;
use App\Http\Resources\LectureResource;
use App\Http\Resources\SectionResource;
use App\Http\Resources\TaskResource;
use App\Http\Resources\SubmissionResource;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StudentController extends Controller
{
    public function subjects(Request $request)
    {
        return SubjectResource::collection($request->user()->enrolledSubjects()->with(['doctor', 'assistant'])->get());
    }

    public function lectures(Subject $subject)
    {
        Gate::authorize('view', $subject);
        return LectureResource::collection($subject->lectures);
    }

    public function sections(Subject $subject)
    {
        Gate::authorize('view', $subject);
        return SectionResource::collection($subject->sections);
    }

    public function tasks(Request $request)
    {
        $subjectIds = $request->user()->enrolledSubjects()->pluck('subjects.id');
        $tasks = Task::whereIn('subject_id', $subjectIds)->with('subject')->get();
        return TaskResource::collection($tasks);
    }

    public function submitTask(\App\Http\Requests\CreateSubmissionRequest $request, Task $task)
    {
        Gate::authorize('view', $task->subject);

        $validated = $request->validated();

        $submission = Submission::updateOrCreate(
            ['task_id' => $task->id, 'student_id' => $request->user()->id],
            ['file_url' => $validated['file_url'], 'submitted_at' => now()]
        );

        return new SubmissionResource($submission);
    }

    public function notifications(Request $request)
    {
        return NotificationResource::collection($request->user()->notifications()->latest()->get());
    }

    public function markNotificationRead(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }
        $notification->update(['is_read' => true]);
        return new NotificationResource($notification);
    }
}
