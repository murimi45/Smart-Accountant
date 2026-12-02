<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\ReportCard;
use App\Models\ReportCardVersion;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Term;
use App\Services\ReportCardService;
use App\Services\ResultsAnalysis;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReportCardController extends Controller
{
    public function __construct(
        private ReportCardService $reports,
        private ResultsAnalysis $analysis,
    ) {
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $rows = [];

        if ($filters['term']) {
            $scope = $this->analysis->scope($request->user(), (int) $filters['term']->academic_year_id);
            $enrollments = StudentEnrollment::with(['student', 'schoolClass'])
                ->where('term_id', $filters['term']->id)
                ->whereIn('status', [StudentEnrollment::STATUS_ACTIVE, StudentEnrollment::STATUS_REPEATING])
                ->when($filters['classId'], fn ($query) => $query->where('class_id', $filters['classId']))
                ->get()
                ->filter(fn (StudentEnrollment $row) => $this->analysis->allowsClass($scope, (int) $row->class_id, $row->stream_id ? (int) $row->stream_id : null))
                ->sortBy(fn (StudentEnrollment $row) => [mb_strtolower((string) $row->schoolClass?->name), mb_strtolower((string) $row->student?->full_name)])
                ->values();

            $cards = ReportCard::where('term_id', $filters['term']->id)
                ->whereIn('student_id', $enrollments->pluck('student_id'))
                ->get()
                ->keyBy('student_id');

            foreach ($enrollments as $enrollment) {
                $rows[] = [
                    'enrollment' => $enrollment,
                    'card' => $cards->get($enrollment->student_id),
                    'balance' => $this->reports->feeBalance((int) $request->user()->school_id, (int) $enrollment->student_id, (int) $filters['term']->id),
                ];
            }
        }

        return view('academic.reports.index', $this->page($filters, [
            'rows' => $rows,
            'classes' => Classes::orderBy('order')->orderBy('name')->get(),
            'canPublish' => $request->user()->canPublishReports(),
        ]));
    }

    public function show(Request $request, Student $student)
    {
        $term = $this->term($request);
        abort_unless($this->reports->canView($request->user(), $student, $term), 403);

        $card = $this->reports->ensure($student, $term);
        $card->load('comments', 'versions.publisher');
        $document = $this->reports->document($student, $term, $card);
        $yearId = (int) $term->academic_year_id;
        $classId = (int) ($document['class_id'] ?? 0);

        return view('academic.reports.show', $this->page($this->filters($request), [
            'student' => $student,
            'termModel' => $term,
            'card' => $card,
            'document' => $document,
            'canPublish' => $request->user()->canPublishReports(),
            'canEditClass' => $this->reports->canEditClassComment($request->user(), $yearId, $classId),
            'editableSubjects' => collect($document['subjects'])->filter(
                fn ($row) => $this->reports->canEditSubject($request->user(), $yearId, $classId, (int) $row['subject_id'])
            )->pluck('subject_id')->all(),
        ]));
    }

    public function update(Request $request, Student $student)
    {
        $term = $this->term($request);
        abort_unless($this->reports->canView($request->user(), $student, $term), 403);

        $data = $request->validate([
            'term_id' => 'required|integer',
            'class_teacher_comment' => 'nullable|string|max:1000',
            'headteacher_comment' => 'nullable|string|max:1000',
            'subjects' => 'nullable|array',
            'subjects.*' => 'nullable|string|max:1000',
        ]);

        $card = $this->reports->ensure($student, $term);
        $this->reports->saveComments(
            $request->user(),
            $card,
            $data['subjects'] ?? [],
            $data['class_teacher_comment'] ?? null,
            $data['headteacher_comment'] ?? null
        );

        return redirect()
            ->route($this->routes()['show'], ['student' => $student, 'term_id' => $term->id])
            ->with('success', 'Comments saved.');
    }

    public function publish(Request $request, Student $student)
    {
        $term = $this->term($request);
        abort_unless($this->reports->canView($request->user(), $student, $term), 403);

        $card = $this->reports->ensure($student, $term);
        $this->reports->publish($request->user(), $card);

        return back()->with('success', 'Report card published.');
    }

    public function publishClass(Request $request, Classes $class)
    {
        abort_unless($request->user()->canPublishReports(), 403);
        $term = $this->term($request);
        $published = 0;
        $blocked = [];

        foreach ($this->classEnrollments($request, $class, $term) as $enrollment) {
            $card = $this->reports->ensure($enrollment->student, $term, $enrollment);
            try {
                $this->reports->publish($request->user(), $card);
                $published++;
            } catch (ValidationException $exception) {
                $blocked[] = $enrollment->student?->full_name ?: 'A learner';
            }
        }

        $message = $published === 1 ? '1 report card published.' : "{$published} report cards published.";
        if ($blocked !== []) {
            $message .= ' Not published: '.implode(', ', $blocked).'.';
        }

        return back()->with($blocked === [] ? 'success' : 'error', $message);
    }

    public function pdf(Request $request, Student $student)
    {
        $term = $this->term($request);
        abort_unless($this->reports->canView($request->user(), $student, $term), 403);

        $document = $this->reports->document($student, $term);
        $this->guardDownload($document);

        return $this->stream([$document], $student->admission ?: 'report-card');
    }

    public function versionPdf(Request $request, Student $student, int $version)
    {
        $term = $this->term($request);
        abort_unless($this->reports->canView($request->user(), $student, $term), 403);

        $card = ReportCard::where('student_id', $student->id)->where('term_id', $term->id)->firstOrFail();
        $stored = ReportCardVersion::where('report_card_id', $card->id)->where('version', $version)->firstOrFail();
        $balance = $this->reports->feeBalance((int) $request->user()->school_id, (int) $student->id, (int) $term->id);
        if (! $this->reports->canDownloadWithBalance($this->reports->settings(), $balance)) {
            throw ValidationException::withMessages([
                'download' => 'Downloading is blocked while the fee balance is KSh '.number_format($balance, 2).'.',
            ]);
        }

        return $this->stream([$stored->snapshot], ($student->admission ?: 'report-card').'-v'.$version);
    }

    public function classPdf(Request $request, Classes $class)
    {
        $term = $this->term($request);
        $documents = [];
        $blocked = [];

        foreach ($this->classEnrollments($request, $class, $term) as $enrollment) {
            $document = $this->reports->document($enrollment->student, $term);
            if (! $this->reports->canDownloadWithBalance($this->reports->settings(), (float) $document['fee_balance'])) {
                $blocked[] = $enrollment->student?->full_name ?: 'A learner';
                continue;
            }
            if ($document['subjects'] === []) {
                continue;
            }
            $documents[] = $document;
        }

        if ($blocked !== []) {
            throw ValidationException::withMessages([
                'download' => 'Download is blocked while fees are outstanding: '.implode(', ', $blocked).'.',
            ]);
        }

        if ($documents === []) {
            throw ValidationException::withMessages([
                'download' => 'There are no approved results to print for this class.',
            ]);
        }

        return $this->stream($documents, 'report-cards-'.$class->id);
    }

    private function guardDownload(array $document): void
    {
        if ($this->reports->canDownloadWithBalance($this->reports->settings(), (float) ($document['fee_balance'] ?? 0))) {
            return;
        }

        throw ValidationException::withMessages([
            'download' => 'Downloading is blocked while the fee balance is KSh '.number_format((float) $document['fee_balance'], 2).'.',
        ]);
    }

    private function stream(array $documents, string $name)
    {
        return Pdf::loadView('academic.reports.pdf', ['documents' => $documents])
            ->setPaper('a4')
            ->stream($name.'.pdf');
    }

    /** @return \Illuminate\Support\Collection<int, StudentEnrollment> */
    private function classEnrollments(Request $request, Classes $class, Term $term)
    {
        $scope = $this->analysis->scope($request->user(), (int) $term->academic_year_id);
        abort_unless($this->analysis->allowsClass($scope, (int) $class->id), 403);

        return StudentEnrollment::with('student')
            ->where('term_id', $term->id)
            ->where('class_id', $class->id)
            ->whereIn('status', [StudentEnrollment::STATUS_ACTIVE, StudentEnrollment::STATUS_REPEATING])
            ->get()
            ->sortBy(fn (StudentEnrollment $row) => mb_strtolower((string) $row->student?->full_name))
            ->values();
    }

    private function term(Request $request): Term
    {
        $termId = (int) $request->input('term_id', $request->query('term_id'));
        $term = Term::with('academicYear')->find($termId);
        if (! $term) {
            $filters = $this->filters($request);
            $term = $filters['term'];
        }

        abort_unless($term, 404);

        return $term;
    }

    private function filters(Request $request): array
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $yearId = (int) ($request->get('academic_year_id') ?: AcademicYear::current()?->id ?: $years->first()?->id);
        $terms = Term::where('academic_year_id', $yearId)->orderBy('term_number')->get();
        $term = $terms->firstWhere('id', (int) $request->get('term_id'))
            ?: $terms->firstWhere('active', true)
            ?: $terms->last();

        return [
            'years' => $years,
            'yearId' => $yearId,
            'terms' => $terms,
            'term' => $term,
            'classId' => (int) $request->get('class_id'),
        ];
    }

    private function routes(): array
    {
        $teacher = request()->routeIs('teacher.reports.*');

        return [
            'index' => $teacher ? 'teacher.reports.index' : 'reports.index',
            'show' => $teacher ? 'teacher.reports.show' : 'reports.show',
            'update' => $teacher ? 'teacher.reports.update' : 'reports.update',
            'publish' => $teacher ? 'teacher.reports.publish' : 'reports.publish',
            'pdf' => $teacher ? 'teacher.reports.pdf' : 'reports.pdf',
            'version' => $teacher ? 'teacher.reports.version' : 'reports.version',
            'classPdf' => $teacher ? 'teacher.reports.class-pdf' : 'reports.class-pdf',
            'classPublish' => $teacher ? 'teacher.reports.class-publish' : 'reports.class-publish',
            'settings' => $teacher ? null : 'report-settings.edit',
        ];
    }

    private function page(array $filters, array $data): array
    {
        return $data + $filters + [
            'layout' => request()->routeIs('teacher.reports.*') ? 'layouts.teacher' : 'layouts.app',
            'routes' => $this->routes(),
        ];
    }
}
