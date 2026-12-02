<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $teachers = Teacher::with('user')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($inner) use ($search) {
                    $inner->where('full_name', 'like', "%{$search}%")
                        ->orWhere('tsc_number', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('full_name')
            ->paginate(15)
            ->withQueryString();

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data, $request) {
            $userId = null;

            if ($request->boolean('create_portal_access')) {
                $user = User::create([
                    'admin_name' => $data['full_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'password' => Hash::make($data['password']),
                    'role' => 'teacher',
                    'school_id' => auth()->user()->school_id,
                    'is_headteacher' => $data['is_headteacher'],
                    'can_moderate' => $data['can_moderate'],
                    'can_publish_reports' => $data['can_publish_reports'],
                ]);
                $userId = $user->id;
            }

            Teacher::create([
                'school_id' => auth()->user()->school_id,
                'user_id' => $userId,
                'full_name' => $data['full_name'],
                'tsc_number' => $data['tsc_number'] ?: null,
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'] ?? null,
                'status' => $data['status'],
                'is_headteacher' => $data['is_headteacher'],
                'can_moderate' => $data['can_moderate'],
                'can_publish_reports' => $data['can_publish_reports'],
            ]);
        });

        return redirect()->route('teachers.index')->with('success', 'Teacher registered successfully.');
    }

    public function edit(Teacher $teacher)
    {
        $teacher->load('user');

        return view('teachers.create', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $this->validated($request, $teacher);

        DB::transaction(function () use ($data, $request, $teacher) {
            $teacher->update([
                'full_name' => $data['full_name'],
                'tsc_number' => $data['tsc_number'] ?: null,
                'phone' => $data['phone'] ?? null,
                'email' => $data['email'] ?? null,
                'status' => $data['status'],
                'is_headteacher' => $data['is_headteacher'],
                'can_moderate' => $data['can_moderate'],
                'can_publish_reports' => $data['can_publish_reports'],
            ]);

            if ($teacher->user) {
                $teacher->user->update([
                    'admin_name' => $data['full_name'],
                    'email' => $data['email'] ?? $teacher->user->email,
                    'phone' => $data['phone'] ?? null,
                    'is_headteacher' => $data['is_headteacher'],
                    'can_moderate' => $data['can_moderate'],
                    'can_publish_reports' => $data['can_publish_reports'],
                ]);

                if (! empty($data['password'])) {
                    $teacher->user->update([
                        'password' => Hash::make($data['password']),
                    ]);
                }
            } elseif ($request->boolean('create_portal_access')) {
                $user = User::create([
                    'admin_name' => $data['full_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'password' => Hash::make($data['password']),
                    'role' => 'teacher',
                    'school_id' => auth()->user()->school_id,
                    'is_headteacher' => $data['is_headteacher'],
                    'can_moderate' => $data['can_moderate'],
                    'can_publish_reports' => $data['can_publish_reports'],
                ]);

                $teacher->update(['user_id' => $user->id]);
            }
        });

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $user = $teacher->user;
            $teacher->delete();

            if ($user && $user->role === 'teacher') {
                $user->delete();
            }
        });

        return redirect()->route('teachers.index')->with('success', 'Teacher removed successfully.');
    }

    private function validated(Request $request, ?Teacher $teacher = null): array
    {
        $creatingPortal = $request->boolean('create_portal_access') || ($teacher && $teacher->user_id);
        $needsNewPortal = $request->boolean('create_portal_access') && (! $teacher || ! $teacher->user_id);

        $rules = [
            'full_name' => ['required', 'string', 'max:255'],
            'tsc_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('teachers', 'tsc_number')
                    ->where(fn ($q) => $q->where('school_id', auth()->user()->school_id))
                    ->ignore($teacher?->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => [
                $creatingPortal ? 'required' : 'nullable',
                'email',
                'max:255',
            ],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'is_headteacher' => ['sometimes', 'boolean'],
            'can_moderate' => ['sometimes', 'boolean'],
            'can_publish_reports' => ['sometimes', 'boolean'],
            'create_portal_access' => ['sometimes', 'boolean'],
            'password' => [$needsNewPortal ? 'required' : 'nullable', 'string', 'min:6', 'confirmed'],
        ];

        if ($creatingPortal && ! empty($request->email)) {
            $rules['email'][] = Rule::unique('users', 'email')->ignore($teacher?->user_id);
        }

        $data = $request->validate($rules);

        $data['is_headteacher'] = $request->boolean('is_headteacher');
        $data['can_moderate'] = $request->boolean('can_moderate') || $data['is_headteacher'];
        $data['can_publish_reports'] = $request->boolean('can_publish_reports') || $data['is_headteacher'];

        return $data;
    }
}
