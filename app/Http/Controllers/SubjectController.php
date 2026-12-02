<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $subjects = Subject::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('academic.subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('academic.subjects.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Subject::create($data + ['school_id' => auth()->user()->school_id]);

        return redirect()->route('subjects.index')
            ->with('success', 'Learning area created successfully.');
    }

    public function edit(Subject $subject)
    {
        return view('academic.subjects.create', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $subject->update($this->validated($request, $subject));

        return redirect()->route('subjects.index')
            ->with('success', 'Learning area updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        if ($subject->classSubjects()->exists() || $subject->teacherAssignments()->exists()) {
            return redirect()->route('subjects.index')
                ->with('error', 'Cannot delete a learning area that is allocated or assigned to teachers. Deactivate it instead.');
        }

        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Learning area deleted successfully.');
    }

    private function validated(Request $request, ?Subject $subject = null): array
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('subjects', 'name')
                    ->where(fn ($q) => $q->where('school_id', auth()->user()->school_id)->whereNull('deleted_at'))
                    ->ignore($subject?->id),
            ],
            'code' => ['nullable', 'string', 'max:30'],
            'is_compulsory' => ['sometimes', 'boolean'],
            'max_marks' => ['required', 'numeric', 'min:1', 'max:9999'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $data['is_compulsory'] = $request->boolean('is_compulsory');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
