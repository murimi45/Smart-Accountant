@extends($layout)
@section('main')

<div class="main-wrapper">
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="mb-1">{{ $student->full_name }}</h4>
                <p class="text-muted mb-0">{{ $termModel->name }} · {{ $document['status'] }}</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0 d-flex flex-wrap gap-2 justify-content-md-end">
                <a href="{{ route($routes['index'], ['academic_year_id' => $yearId, 'term_id' => $termModel->id]) }}" class="btn btn-light">Back</a>
                <a href="{{ route($routes['pdf'], ['student' => $student, 'term_id' => $termModel->id]) }}" class="btn btn-light">PDF</a>
            </div>
        </div>
    </div>

    @include('academic.exams._alerts')

    <div class="card table-card mb-4">
        <div class="card-body">
            <style>@include('academic.reports._styles')</style>
            @include('academic.reports._document', ['document' => $document])
        </div>
    </div>

    <div class="card table-card mb-4">
        <div class="card-header"><h5 class="mb-0">Comments</h5></div>
        <div class="card-body form-body">
            <form method="POST" action="{{ route($routes['update'], $student) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="term_id" value="{{ $termModel->id }}">
                @foreach($document['subjects'] as $subject)
                    @if(in_array($subject['subject_id'], $editableSubjects, true))
                        <div class="mb-3">
                            <label class="form-label">{{ $subject['name'] }}</label>
                            <textarea name="subjects[{{ $subject['subject_id'] }}]" rows="2" class="form-control" maxlength="1000">{{ old('subjects.'.$subject['subject_id'], $subject['comment']) }}</textarea>
                        </div>
                    @endif
                @endforeach
                @if($canEditClass)
                    <div class="mb-3">
                        <label class="form-label">{{ $document['class_teacher_label'] }}</label>
                        <textarea name="class_teacher_comment" rows="2" class="form-control" maxlength="1000">{{ old('class_teacher_comment', $document['class_teacher_comment']) }}</textarea>
                    </div>
                @endif
                @if($canPublish)
                    <div class="mb-3">
                        <label class="form-label">{{ $document['headteacher_label'] }}</label>
                        <textarea name="headteacher_comment" rows="2" class="form-control" maxlength="1000">{{ old('headteacher_comment', $document['headteacher_comment']) }}</textarea>
                    </div>
                @endif
                <button class="btn btn-success">Save comments</button>
            </form>
        </div>
    </div>

    @if($canPublish)
        <form method="POST" action="{{ route($routes['publish'], $student) }}" class="mb-4">
            @csrf
            <input type="hidden" name="term_id" value="{{ $termModel->id }}">
            <button class="btn btn-success"><i class="fa fa-bullhorn me-2"></i>Publish report</button>
        </form>
    @endif

    @if($card->versions->isNotEmpty())
        <div class="card table-card">
            <div class="card-header"><h5 class="mb-0">Published versions</h5></div>
            <div class="table-responsive">
                <table class="table fee-table mb-0">
                    <thead>
                        <tr>
                            <th>Version</th>
                            <th>Published</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($card->versions as $version)
                            <tr>
                                <td>{{ $version->version }}</td>
                                <td>{{ $version->published_at?->format('d M Y H:i') }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-light" href="{{ route($routes['version'], ['student' => $student, 'version' => $version->version, 'term_id' => $termModel->id]) }}">Reprint</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

@include('academic.exams._styles')
<style>
    .report-school { font-size: 22px; font-weight: 700; text-align: center; }
    .report-motto, .report-contact, .report-title, .report-meta { text-align: center; }
    .report-title { margin-top: 8px; font-weight: 700; text-transform: uppercase; }
    .report-identity, .report-results, .report-sign { width: 100%; border-collapse: collapse; margin: 12px 0; }
    .report-identity td, .report-results th, .report-results td, .report-sign td { border: 1px solid #e5e7eb; padding: 8px; vertical-align: top; }
    .report-results th { background: #f9fafb; }
    .report-detail { color: #6b7280; font-size: 12px; }
    .report-warning { color: #92400e; }
    .report-line { display: inline-block; width: 180px; border-bottom: 1px solid #111827; height: 28px; }
</style>
@endsection
