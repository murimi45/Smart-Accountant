<?php $__env->startSection('main'); ?>

<div class="main-wrapper users-page">
    <?php echo $__env->make('users._tabs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-1">Student Management</h4>
                <p class="text-muted mb-0">Manage and view all student records</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?php echo e(route('enrollment.index')); ?>" class="btn btn-light me-2">Enrolment &amp; promotion</a>
                <a href="<?php echo e(route('addStudents')); ?>" class="btn btn-primary">
                    <i class="fa fa-plus me-2"></i>Add New Student
                </a>
            </div>
        </div>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-check-circle me-2"></i>
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i>
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('listStudents')); ?>" class="filter-form">
                <div class="row g-3 align-items-end">
                   

                    <div class="col-md-2">
                        <label class="form-label"><i class="fa fa-hashtag me-1"></i>Admission No</label>
                        <input type="text" name="admission" class="form-control" placeholder="Enter admission" value="<?php echo e(request('admission')); ?>">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label"><i class="fa fa-user me-1"></i>Full Name</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Enter name" value="<?php echo e(request('full_name')); ?>">
                    </div>

                    <div class="col-md-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="fa fa-search me-1"></i>Search
                            </button>
                            <a href="<?php echo e(route('listStudents')); ?>" class="btn btn-outline-secondary" title="Reset">
                                <i class="fa fa-redo"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card table-card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fa fa-users me-2"></i>Student List
                </h5>
                <span class="badge bg-light text-dark"><?php echo e($getRecord->total()); ?> Students</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table student-table mb-0">
                    <thead>
    <tr>
        <th>Full Name</th>
        <th>Guardian Name</th>
        <th>Phone No</th>
        <th>Admission No</th>
        <th>Gender</th>
        <th>Action</th>
    </tr>
</thead>
<tbody>
    <?php $__empty_1 = true; $__currentLoopData = $getRecord; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
        
        <td>
            <div class="d-flex align-items-center">
                <div class="student-avatar">
                    <?php echo e(strtoupper(substr($value->full_name, 0, 1))); ?>

                </div>
                <div class="ms-3">
                    <div class="student-name"><?php echo e($value->full_name); ?></div>
                </div>
            </div>
        </td>

        
        <td>
            <span class="phone-text"><?php echo e($value->guardian_name ?: 'N/A'); ?></span>
        </td>

        
        <td>
            <span class="phone-text"><?php echo e($value->phone ?: 'N/A'); ?></span>
        </td>

        
        <td>
            <span class="admission-badge"><?php echo e($value->admission); ?></span>
        </td>

        
        <td>
            <?php if(strtolower($value->gender) == 'male'): ?>
                <span class="gender-badge gender-male">
                    <i class="fa fa-mars me-1"></i>Male
                </span>
            <?php elseif(strtolower($value->gender) == 'female'): ?>
                <span class="gender-badge gender-female">
                    <i class="fa fa-venus me-1"></i>Female
                </span>
            <?php endif; ?>
        </td>

        
        <td>
            <div class="action-buttons">
                <a href="<?php echo e(url('/editstudent/' . $value->id)); ?>"
                   class="btn btn-sm btn-light"
                   title="Edit Student">
                    <i class="fa fa-edit"></i>
                </a>
                <button type="button"
                   class="btn btn-sm btn-danger"
                   data-bs-toggle="modal"
                   data-bs-target="#deleteStudentModal"
                   data-student-name="<?php echo e($value->full_name); ?>"
                   data-delete-url="<?php echo e(url('/deletestudent/' . $value->id)); ?>"
                   title="Delete Student">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan="6" class="text-center py-5">
            <div class="empty-state">
                <i class="fa fa-inbox fa-3x mb-3"></i>
                <p class="mb-2">No students found</p>
                <small class="d-block mb-3">Try adjusting your search filters</small>
                <a href="<?php echo e(route('addStudents')); ?>" class="btn btn-primary">
                    <i class="fa fa-plus me-2"></i>Add New Student
                </a>
            </div>
        </td>
    </tr>
    <?php endif; ?>
</tbody>
                </table>
            </div>
        </div>

        
        <?php if($getRecord->hasPages()): ?>
        <div class="card-footer">
            <?php echo e($getRecord->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>


<div class="modal fade" id="deleteStudentModal" tabindex="-1" aria-labelledby="deleteStudentLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteStudentLabel">
                    <i class="fa fa-trash me-2"></i>Delete student?
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">
                    <strong id="deleteStudentName"></strong>
                </p>
                <p class="text-muted mb-0" style="font-size:14px;">
                    Only delete a student who was added by mistake and has never paid fees.
                    If they transferred or left, mark them inactive on Enrollment instead.
                </p>
            </div>
            <div class="modal-footer d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="<?php echo e(route('enrollment.index')); ?>" class="btn btn-outline-primary">
                    This is transfer/leave
                </a>
                <a href="#" id="confirmDeleteStudent" class="btn btn-danger">
                    Delete mistaken student
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Base Variables */
:root {
    --primary-color: #79c347;
    --success-color: #79c347;
    --danger-color: #ef4444;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-900: #111827;
    --border-radius: 8px;
}

/* Page Header */
.page-header h4 {
    font-size: 24px;
    font-weight: 600;
    color: var(--gray-900);
    margin: 0;
}

.page-header p {
    font-size: 14px;
    color: var(--gray-500);
}

/* Cards */
.filter-card,
.table-card {
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.filter-card .card-body {
    padding: 20px;
}

.table-card .card-header {
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    padding: 16px 20px;
}

.card-footer {
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
    padding: 16px 20px;
}

/* Form Elements */
.form-label {
    font-size: 13px;
    font-weight: 500;
    color: var(--gray-700);
    margin-bottom: 6px;
}

.form-control,
.form-select {
    border: 1px solid var(--gray-300);
    border-radius: var(--border-radius);
    padding: 8px 12px;
    font-size: 14px;
    transition: border-color 0.2s;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.15);
}

/* Buttons */
.btn {
    border-radius: var(--border-radius);
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}

.btn-primary {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background-color: #5fa732;
    border-color: #5fa732;
}

.btn-danger {
    background-color: var(--danger-color);
    border-color: var(--danger-color);
}

.btn-danger:hover {
    background-color: #dc2626;
    border-color: #dc2626;
}

.btn-outline-secondary {
    color: var(--gray-600);
    border-color: var(--gray-300);
    background: white;
    padding: 8px 12px;
}

.btn-outline-secondary:hover {
    background-color: var(--gray-50);
    border-color: var(--gray-400);
    color: var(--gray-700);
}

.btn-light {
    background-color: var(--gray-100);
    border-color: var(--gray-200);
    color: var(--gray-700);
}

.btn-light:hover {
    background-color: var(--gray-200);
    border-color: var(--gray-300);
}

/* Table */
.student-table {
    font-size: 14px;
}

.student-table thead {
    background-color: var(--gray-50);
    border-bottom: 2px solid var(--gray-200);
}

.student-table thead th {
    font-weight: 600;
    color: var(--gray-700);
    padding: 12px 16px;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.student-table tbody td {
    padding: 16px;
    vertical-align: middle;
    border-bottom: 1px solid var(--gray-100);
}

.student-table tbody tr:hover {
    background-color: var(--gray-50);
}

/* Student Avatar */
.student-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: var(--gray-100);
    color: var(--gray-700);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 16px;
    flex-shrink: 0;
}

.student-name {
    font-weight: 500;
    color: var(--gray-900);
}

/* Phone */
.phone-text {
    color: var(--gray-600);
    font-size: 13px;
}

/* Admission Badge */
.admission-badge {
    background-color: var(--gray-100);
    color: var(--gray-700);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
    display: inline-block;
}

/* Gender Badge */
.gender-badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
    display: inline-block;
}

.gender-male {
    background-color: #dbeafe;
    color: #1e40af;
}

.gender-female {
    background-color: #fce7f3;
    color: #9f1239;
}

/* Class and Term */
.class-text,
.term-text {
    color: var(--gray-700);
    font-size: 13px;
}

/* Badge Method */
.badge-method {
    background-color: var(--gray-100);
    color: var(--gray-700);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
    display: inline-block;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 6px;
}

.action-buttons .btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}

/* Empty State */
.empty-state {
    color: var(--gray-400);
}

.empty-state i {
    opacity: 0.3;
}

.empty-state p {
    font-size: 16px;
    font-weight: 500;
    color: var(--gray-600);
}

.empty-state small {
    color: var(--gray-500);
}

/* Alerts */
.alert {
    border-radius: var(--border-radius);
    border: none;
    padding: 12px 16px;
}

.alert-success {
    background-color: #e8f5e0;
    color: #3d7a1f;
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
}

/* Badge Override */
.badge.bg-light {
    background-color: var(--gray-100) !important;
    color: var(--gray-700);
    padding: 4px 12px;
    font-weight: 500;
}

/* Pagination */
.pagination {
    margin: 0;
    display: flex;
    list-style: none;
    padding: 0;
}

.pagination .page-item {
    margin: 0 2px;
}

.pagination .page-link {
    position: relative;
    display: block;
    padding: 6px 12px;
    font-size: 14px;
    font-weight: 500;
    color: var(--gray-600);
    text-decoration: none;
    background-color: white;
    border: 1px solid var(--gray-300);
    border-radius: 6px;
    transition: all 0.2s;
}

.pagination .page-link:hover {
    background-color: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.pagination .page-item.active .page-link {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.pagination .page-item.disabled .page-link {
    color: var(--gray-400);
    background-color: var(--gray-50);
    border-color: var(--gray-200);
    cursor: not-allowed;
    pointer-events: none;
}

.pagination .page-link svg {
    display: none;
}

.pagination .page-item:first-child .page-link::before {
    content: '← Previous';
    font-size: 13px;
}

.pagination .page-item:last-child .page-link::before {
    content: 'Next →';
    font-size: 13px;
}

.pagination .page-item:first-child .page-link,
.pagination .page-item:last-child .page-link {
    font-size: 0;
}

.pagination .page-item:first-child .page-link::before,
.pagination .page-item:last-child .page-link::before {
    font-size: 13px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .student-avatar {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }
    
    .action-buttons .btn-sm {
        padding: 6px 10px;
        font-size: 12px;
    }
    
    .student-table {
        font-size: 13px;
    }

    .student-table thead th,
    .student-table tbody td {
        padding: 10px;
    }

    .pagination .page-item:first-child .page-link::before {
        content: '←';
    }

    .pagination .page-item:last-child .page-link::before {
        content: '→';
    }
}
</style>

<script>
document.getElementById('deleteStudentModal')?.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    if (! button) {
        return;
    }

    const name = button.getAttribute('data-student-name') || '';
    const url  = button.getAttribute('data-delete-url') || '#';

    const nameEl = document.getElementById('deleteStudentName');
    const linkEl = document.getElementById('confirmDeleteStudent');

    if (nameEl) {
        nameEl.textContent = name;
    }
    if (linkEl) {
        linkEl.setAttribute('href', url);
    }
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/student/list.blade.php ENDPATH**/ ?>