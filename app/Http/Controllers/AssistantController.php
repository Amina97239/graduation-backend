<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Section;
use App\Http\Requests\CreateSectionRequest;
use App\Http\Resources\SubjectResource;
use App\Http\Resources\SectionResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AssistantController extends Controller
{
    public function subjects(Request $request)
    {
        return SubjectResource::collection($request->user()->assignedSubjectsAsAssistant()->with('department')->get());
    }

    public function storeSection(CreateSectionRequest $request, Subject $subject)
    {
        Gate::authorize('view', $subject);
        $data = $request->validated();
        $data['subject_id'] = $subject->id;
        $data['created_by_assistant_id'] = auth()->id();
        return new SectionResource(Section::create($data));
    }

    public function updateSection(Request $request, Section $section)
    {
        Gate::authorize('update', $section);
        $section->update($request->validate(['title' => 'sometimes', 'content' => 'sometimes']));
        return new SectionResource($section);
    }

    public function deleteSection(Section $section)
    {
        Gate::authorize('delete', $section);
        $section->delete();
        return response()->noContent();
    }
}
