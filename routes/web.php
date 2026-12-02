<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\ClassFeeController;
use App\Http\Controllers\ExtraFeeController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\StatementController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeCategoryController;
use App\Http\Controllers\OtherIncomeController;
use App\Http\Controllers\CashbookController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AgedDebtorsController;
use App\Http\Controllers\BankReconciliationController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\BulkImportExportController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDeductionController;
use App\Http\Controllers\FeeReminderController;
use App\Http\Controllers\FinanceAuditLogController;
use App\Http\Controllers\FinancialReportsController;
use App\Http\Controllers\InvoiceWaiverController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\PayrollRunController;
use App\Http\Controllers\Platform\SchoolModuleController;
use App\Http\Controllers\SalaryGradeController;
use App\Http\Controllers\PaymentChannelController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\SmsLogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AcademicSetupController;
use App\Http\Controllers\AcademicCalendarController;
use App\Http\Controllers\AcademicModulePlaceholderController;
use App\Http\Controllers\SubjectAllocationHubController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassSubjectController;
use App\Http\Controllers\TeacherSubjectAssignmentController;
use App\Http\Controllers\ClassTeacherController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\AccountantController;
use App\Http\Controllers\AcademicHubController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolSettingsController;
use App\Http\Controllers\SettingsHomeController;
use App\Http\Controllers\StreamController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\PromotionProgressController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\MyClassesController;
use App\Http\Controllers\Teacher\ExamsController as TeacherExamsController;
use App\Http\Controllers\AssessmentTypeController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamConfigurationController;
use App\Http\Controllers\ExamMarksController;
use App\Http\Controllers\ExamWorkflowController;
use App\Http\Controllers\GradingSchemeController;
use App\Http\Controllers\ResultsController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\ReportSettingsController;
use App\Http\Controllers\AttendanceRegisterController;
use App\Http\Controllers\AttendanceSettingsController;
use Illuminate\Support\Facades\Auth;

Route::get('/g', function () {
    return view('welcome');
})->name('welcome');

Route::middleware(['auth'])->group(function () {
    Route::get('two-factor/setup', [TwoFactorController::class, 'showSetup'])->name('twofactor.setup');
    Route::post('two-factor/confirm', [TwoFactorController::class, 'confirmSetup'])->name('twofactor.confirm');
});

Route::middleware(['auth', '2fa'])->group(function () {
    Route::post('two-factor/disable', [TwoFactorController::class, 'disable'])->name('twofactor.disable');
});

Route::get('two-factor-challenge', [TwoFactorController::class, 'showChallenge'])->name('twofactor.challenge');
Route::post('two-factor-challenge', [TwoFactorController::class, 'verifyChallenge'])->name('twofactor.challenge.verify');

Route::middleware(['auth', 'school', '2fa'])->group(function () {

    Route::post('/logout-and-login', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    })->name('logout.and.login');

    Route::get('/account', [ProfileController::class, 'edit'])->name('account.edit');
    Route::put('/account/password', [ProfileController::class, 'updatePassword'])->name('account.password');

    // ── TEACHERS PORTAL ───────────────────────────────────────────
    Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
        Route::get('/my-classes', [MyClassesController::class, 'index'])->name('my-classes');
        Route::get('/exams', [TeacherExamsController::class, 'index'])->name('exams');
        Route::get('/marks', [\App\Http\Controllers\Teacher\MarksController::class, 'index'])->name('marks.index');
        Route::get('/marks/{exam}/{class}/{subject}', [\App\Http\Controllers\Teacher\MarksController::class, 'show'])->name('marks.show');
        Route::post('/marks/{sheet}', [\App\Http\Controllers\Teacher\MarksController::class, 'update'])->name('marks.update');
        Route::post('/marks/{sheet}/submit', [\App\Http\Controllers\Teacher\MarksController::class, 'submit'])->name('marks.submit');
        Route::post('/marks/{sheet}/review', [\App\Http\Controllers\Teacher\MarksController::class, 'review'])->name('marks.review');
        Route::post('/marks/{sheet}/return', [\App\Http\Controllers\Teacher\MarksController::class, 'returnSheet'])->name('marks.return');
        Route::post('/marks/{sheet}/approve', [\App\Http\Controllers\Teacher\MarksController::class, 'approve'])->name('marks.approve');
        Route::post('/marks/{sheet}/lock', [\App\Http\Controllers\Teacher\MarksController::class, 'lock'])->name('marks.lock');
        Route::post('/marks/{sheet}/publish', [\App\Http\Controllers\Teacher\MarksController::class, 'publish'])->name('marks.publish');
        Route::post('/marks/{sheet}/reopen', [\App\Http\Controllers\Teacher\MarksController::class, 'reopen'])->name('marks.reopen');

        Route::get('/results', [ResultsController::class, 'index'])->name('results.index');
        Route::get('/results/missing', [ResultsController::class, 'missing'])->name('results.missing');
        Route::get('/results/learners/{student}', [ResultsController::class, 'learner'])->name('results.learner');
        Route::get('/results/classes/{class}', [ResultsController::class, 'classResults'])->name('results.class');
        Route::get('/results/subjects/{subject}', [ResultsController::class, 'subjectResults'])->name('results.subject');

        Route::get('/reports', [ReportCardController::class, 'index'])->name('reports.index');
        Route::get('/reports/learners/{student}', [ReportCardController::class, 'show'])->name('reports.show');
        Route::put('/reports/learners/{student}', [ReportCardController::class, 'update'])->name('reports.update');
        Route::post('/reports/learners/{student}/publish', [ReportCardController::class, 'publish'])->name('reports.publish');
        Route::get('/reports/learners/{student}/pdf', [ReportCardController::class, 'pdf'])->name('reports.pdf');
        Route::get('/reports/learners/{student}/versions/{version}/pdf', [ReportCardController::class, 'versionPdf'])->name('reports.version');
        Route::get('/reports/classes/{class}/pdf', [ReportCardController::class, 'classPdf'])->name('reports.class-pdf');
        Route::post('/reports/classes/{class}/publish', [ReportCardController::class, 'publishClass'])->name('reports.class-publish');

        Route::get('/attendance', [AttendanceRegisterController::class, 'index'])->name('attendance.index');
        Route::post('/attendance', [AttendanceRegisterController::class, 'store'])->name('attendance.store');
    });

    // ── FINANCE + SHARED ADMIN/ACCOUNTANT ─────────────────────────
    Route::middleware('role:admin,accountant')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'showDashboard'])->name('dashboard');
        Route::get('/settings', [SettingsHomeController::class, 'index'])->name('settings.index');

        Route::get('/statements/{student}', [StatementController::class, 'single'])->name('statements.single');
        Route::post('/statements/bulk', [StatementController::class, 'bulk'])->name('statements.bulk');
        Route::post('/statements/bulk/balance', [StatementController::class, 'bulkBalanceStatements'])
            ->name('balances.statements.bulk');
        Route::post('/balances/sms/send', [StatementController::class, 'sendBulkBalanceSms'])->name('balances.sms.send');

        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
        Route::post('/invoices/{invoice}/payments', [InvoiceController::class, 'storePayment'])->name('payments.store');
        Route::post('/invoices/{invoice}/payments/{payment}/reverse', [InvoiceController::class, 'reversePayment'])->name('payments.reverse');

        Route::get('/waivers', [InvoiceWaiverController::class, 'index'])->name('waivers.index');
        Route::post('/invoices/{invoice}/waivers', [InvoiceWaiverController::class, 'store'])->name('waivers.store');
        Route::post('/waivers/{waiver}/approve', [InvoiceWaiverController::class, 'approve'])->name('waivers.approve');
        Route::post('/waivers/{waiver}/reject', [InvoiceWaiverController::class, 'reject'])->name('waivers.reject');

        Route::get('/reports/aged-debtors', [AgedDebtorsController::class, 'index'])->name('reports.aged-debtors');
        Route::get('/reports/aged-debtors/export/pdf', [AgedDebtorsController::class, 'exportPdf'])->name('reports.aged-debtors.pdf');
        Route::get('/reports/aged-debtors/export/excel', [AgedDebtorsController::class, 'exportExcel'])->name('reports.aged-debtors.excel');
        Route::get('/audit-log', [FinanceAuditLogController::class, 'index'])->name('audit.index');

        Route::get('/sms/reminders', [FeeReminderController::class, 'edit'])->name('reminders.edit');
        Route::put('/sms/reminders', [FeeReminderController::class, 'update'])->name('reminders.update');
        Route::post('/sms/reminders/run', [FeeReminderController::class, 'runNow'])->name('reminders.run');

        Route::get('/sms/logs', [SmsLogController::class, 'index'])->name('sms.logs');

        Route::get('expense_categories', [ExpenseCategoryController::class, 'index'])->name('expense_categories.index');
        Route::post('expense_categories', [ExpenseCategoryController::class, 'store'])->name('expense_categories.store');
        Route::put('expense_categories/{id}', [ExpenseCategoryController::class, 'update'])->name('expense_categories.update');
        Route::delete('expense_categories/{id}', [ExpenseCategoryController::class, 'destroy'])->name('expense_categories.destroy');

        Route::resource('academic-years', AcademicYearController::class);
        Route::post('/academic-years/{academicYear}/activate', [AcademicYearController::class, 'activate'])
            ->name('academic-years.activate');
        Route::post('/academic-years/{academicYear}/close', [AcademicYearController::class, 'close'])
            ->name('academic-years.close');

        Route::get('/term', [TermController::class, 'listTerm'])->name('termlist');
        Route::get('/addterm', [TermController::class, 'addTerm'])->name('addterm');
        Route::post('/addterm', [TermController::class, 'insertTerm'])->name('insertterm');
        Route::post('/editterm/{id}', [TermController::class, 'editterm'])->name('editterm');
        Route::get('/editterm/{id}', [TermController::class, 'updateterm'])->name('updateterm');
        Route::post('/terms/{id}/activate', [TermController::class, 'activate'])->name('terms.activate');
        Route::get('/deleteterm/{id}', [TermController::class, 'delete'])->name('deleteterm');

        Route::get('/academic/calendar', [AcademicCalendarController::class, 'index'])->name('academic.calendar.index');
        Route::get('/academic/calendar/terms/{term}/edit', [AcademicCalendarController::class, 'edit'])->name('academic.calendar.edit');
        Route::put('/academic/calendar/terms/{term}', [AcademicCalendarController::class, 'update'])->name('academic.calendar.update');

        Route::get('expenses', [ExpenseController::class, 'index'])->name('expenses.index');
        Route::get('expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
        Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::get('expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
        Route::put('expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
        Route::delete('expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
        Route::post('expenses/{id}/restore', [ExpenseController::class, 'restore'])->name('expenses.restore');

        Route::get('budgets', [BudgetController::class, 'index'])->name('budgets.index');
        Route::put('budgets', [BudgetController::class, 'update'])->name('budgets.update');
        Route::get('reports/budget-variance', [BudgetController::class, 'variance'])->name('reports.budget-variance');

        Route::get('income_categories', [IncomeCategoryController::class, 'index'])->name('income_categories.index');
        Route::post('income_categories', [IncomeCategoryController::class, 'store'])->name('income_categories.store');
        Route::put('income_categories/{id}', [IncomeCategoryController::class, 'update'])->name('income_categories.update');
        Route::delete('income_categories/{id}', [IncomeCategoryController::class, 'destroy'])->name('income_categories.destroy');

        Route::get('other_incomes', [OtherIncomeController::class, 'index'])->name('other_incomes.index');
        Route::get('other_incomes/create', [OtherIncomeController::class, 'create'])->name('other_incomes.create');
        Route::post('other_incomes', [OtherIncomeController::class, 'store'])->name('other_incomes.store');
        Route::get('other_incomes/{id}/edit', [OtherIncomeController::class, 'edit'])->name('other_incomes.edit');
        Route::put('other_incomes/{id}', [OtherIncomeController::class, 'update'])->name('other_incomes.update');
        Route::delete('other_incomes/{id}', [OtherIncomeController::class, 'destroy'])->name('other_incomes.destroy');

        Route::resource('streams', StreamController::class);

        Route::get('/class', [ClassController::class, 'listClass'])->name('classlist');
        Route::post('/insertClass', [ClassController::class, 'insert'])->name('insertclass');
        Route::post('/editClass/{id}', [ClassController::class, 'update'])->name('editclass');
        Route::get('/deleteClass/{id}', [ClassController::class, 'delete'])->name('deleteclass');

        Route::get('/classfee', [ClassFeeController::class, 'listClassFee'])->name('classfeelist');
        Route::get('/addclassfee', [ClassFeeController::class, 'addclassfee'])->name('addclassfee');
        Route::post('/addclassfee', [ClassFeeController::class, 'insertclassfee'])->name('insertclassfee');
        Route::get('/editclassfee/{id}', [ClassFeeController::class, 'editclassfee'])->name('editclassfee');
        Route::post('/editclassfee/{id}', [ClassFeeController::class, 'updateclassfee'])->name('updateclassfee');
        Route::get('/deleteclassfee/{id}', [ClassFeeController::class, 'deleteclassfee'])->name('deleteclassfee');

        Route::get('/extrafee', [ExtraFeeController::class, 'listExtraFee'])->name('extrafeelist');
        Route::get('/addextrafee', [ExtraFeeController::class, 'addExtraFee'])->name('addextrafee');
        Route::post('/addextrafee', [ExtraFeeController::class, 'insertExtraFee'])->name('insertextrafee');
        Route::post('/editextrafee/{id}', [ExtraFeeController::class, 'editExtraFee'])->name('editextrafee');
        Route::get('/editextrafee/{id}', [ExtraFeeController::class, 'updateExtraFee'])->name('updateextrafee');
        Route::get('/deleteextrafee/{id}', [ExtraFeeController::class, 'deleteExtraFee'])->name('deleteextrafee');

        Route::get('/assignextrafee', [ExtraFeeController::class, 'showAssignExtraFeeForm'])->name('assignextrafeeform');
        Route::post('/assignextrafee', [ExtraFeeController::class, 'assignStudentExtraFee'])->name('assignextrafee');
        Route::get('/listextrafeestudents', [ExtraFeeController::class, 'listExtraFeeStudent'])->name('listextrafeestudents');
        Route::get('/assign-extra-fee/edit/{id}', [ExtraFeeController::class, 'editAssignedExtraFee'])->name('editassignedextrafee');
        Route::post('/assign-extra-fee/edit/{id}', [ExtraFeeController::class, 'updateAssignedExtraFee'])->name('updateassignedextrafee');
        Route::get('/assign-extra-fee/delete/{id}', [ExtraFeeController::class, 'deleteAssignedExtraFee'])->name('deleteassignedextrafee');

        Route::get('/cashbook', [CashbookController::class, 'index'])->name('cashbook.index');
        Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
        Route::get('/ledger', [LedgerController::class, 'index'])->name('ledger.index');
        Route::get('/reports/financial', [FinancialReportsController::class, 'index'])->name('reports.financial');
        Route::get('/reports/financial/export/pdf', [FinancialReportsController::class, 'exportPdf'])->name('reports.financial.pdf');

        Route::get('/reconciliation', [BankReconciliationController::class, 'index'])->name('reconciliation.index');
        Route::post('/reconciliation/deposits', [BankReconciliationController::class, 'storeDeposit'])->name('reconciliation.deposits.store');
        Route::put('/reconciliation/deposits/{deposit}', [BankReconciliationController::class, 'updateDeposit'])->name('reconciliation.deposits.update');
        Route::delete('/reconciliation/deposits/{deposit}', [BankReconciliationController::class, 'destroyDeposit'])->name('reconciliation.deposits.destroy');
        Route::post('/reconciliation/match', [BankReconciliationController::class, 'match'])->name('reconciliation.match');
        Route::delete('/reconciliation/matches/{match}', [BankReconciliationController::class, 'unmatch'])->name('reconciliation.unmatch');

        Route::get('/bulk', [BulkImportExportController::class, 'index'])->name('bulk.index');
        Route::get('/bulk/export/{type}', [BulkImportExportController::class, 'export'])->name('bulk.export');
        Route::get('/bulk/template/{type}', [BulkImportExportController::class, 'template'])->name('bulk.template');
        Route::post('/bulk/import/{type}', [BulkImportExportController::class, 'import'])->name('bulk.import');

        Route::get('/payroll/runs', [PayrollRunController::class, 'index'])->name('payroll.runs.index');
        Route::post('/payroll/runs', [PayrollRunController::class, 'store'])->name('payroll.runs.store');
        Route::get('/payroll/runs/{id}', [PayrollRunController::class, 'show'])->name('payroll.runs.show');
        Route::post('/payroll/runs/{id}/recalculate', [PayrollRunController::class, 'recalculate'])->name('payroll.runs.recalculate');
        Route::post('/payroll/runs/{id}/lock', [PayrollRunController::class, 'lock'])->name('payroll.runs.lock');
        Route::put('/payroll/runs/{runId}/payslips/{payslipId}', [PayrollRunController::class, 'updatePayslip'])->name('payroll.payslips.update');

        Route::get('/payroll/grades', [SalaryGradeController::class, 'index'])->name('salary_grades.index');
        Route::post('/payroll/grades', [SalaryGradeController::class, 'store'])->name('salary_grades.store');
        Route::put('/payroll/grades/{id}', [SalaryGradeController::class, 'update'])->name('salary_grades.update');
        Route::delete('/payroll/grades/{id}', [SalaryGradeController::class, 'destroy'])->name('salary_grades.destroy');

        Route::get('/payroll/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('/payroll/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/payroll/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/payroll/employees/{id}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/payroll/employees/{id}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::post('/payroll/employees/{employeeId}/deductions', [EmployeeDeductionController::class, 'store'])->name('employees.deductions.store');
        Route::put('/payroll/employees/{employeeId}/deductions/{deductionId}', [EmployeeDeductionController::class, 'update'])->name('employees.deductions.update');
        Route::post('/payroll/employees/{employeeId}/deductions/{deductionId}/stop', [EmployeeDeductionController::class, 'stop'])->name('employees.deductions.stop');

        Route::get('/payment_channels', [PaymentChannelController::class, 'index'])->name('payment_channels.index');
        Route::post('/payment_channels', [PaymentChannelController::class, 'store'])->name('payment_channels.store');
        Route::put('/payment_channels/{id}', [PaymentChannelController::class, 'update'])->name('payment_channels.update');
        Route::get('/payment_channels/{id}/deactivate', [PaymentChannelController::class, 'deactivate'])->name('payment_channels.deactivate');
        Route::get('/payment_channels/{id}/activate', [PaymentChannelController::class, 'activate'])->name('payment_channels.activate');
    });

    // ── ADMIN ONLY (Academics + Promotions + Users) ───────────────
    Route::middleware(['role:admin'])->group(function () {

        Route::get('/academic', [AcademicHubController::class, 'index'])->name('academic.hub');
        Route::get('/settings/school', [SchoolSettingsController::class, 'edit'])->name('settings.school');
        Route::put('/settings/school', [SchoolSettingsController::class, 'update'])->name('settings.school.update');
        Route::get('/settings/structure', [SettingsHomeController::class, 'structure'])->name('settings.structure');

        Route::get('/academic/setup', [AcademicSetupController::class, 'index'])->name('academic.setup');

        // Stage 2 — Subjects & Class Allocation (CBC)
        Route::get('/academic/subjects', [SubjectAllocationHubController::class, 'index'])->name('subjects.hub');
        Route::resource('subjects', SubjectController::class)->except(['show']);
        Route::get('/class-subjects', [ClassSubjectController::class, 'index'])->name('class-subjects.index');
        Route::post('/class-subjects', [ClassSubjectController::class, 'store'])->name('class-subjects.store');
        Route::get('/class-subjects/{classSubject}/edit', [ClassSubjectController::class, 'edit'])->name('class-subjects.edit');
        Route::put('/class-subjects/{classSubject}', [ClassSubjectController::class, 'update'])->name('class-subjects.update');
        Route::delete('/class-subjects/{classSubject}', [ClassSubjectController::class, 'destroy'])->name('class-subjects.destroy');

        Route::get('/teacher-assignments', [TeacherSubjectAssignmentController::class, 'index'])->name('teacher-assignments.index');
        Route::post('/teacher-assignments', [TeacherSubjectAssignmentController::class, 'store'])->name('teacher-assignments.store');
        Route::get('/teacher-assignments/{teacherAssignment}/edit', [TeacherSubjectAssignmentController::class, 'edit'])->name('teacher-assignments.edit');
        Route::put('/teacher-assignments/{teacherAssignment}', [TeacherSubjectAssignmentController::class, 'update'])->name('teacher-assignments.update');
        Route::delete('/teacher-assignments/{teacherAssignment}', [TeacherSubjectAssignmentController::class, 'destroy'])->name('teacher-assignments.destroy');

        Route::get('/class-teachers', [ClassTeacherController::class, 'index'])->name('class-teachers.index');
        Route::post('/class-teachers', [ClassTeacherController::class, 'store'])->name('class-teachers.store');
        Route::get('/class-teachers/{classTeacher}/edit', [ClassTeacherController::class, 'edit'])->name('class-teachers.edit');
        Route::put('/class-teachers/{classTeacher}', [ClassTeacherController::class, 'update'])->name('class-teachers.update');
        Route::delete('/class-teachers/{classTeacher}', [ClassTeacherController::class, 'destroy'])->name('class-teachers.destroy');

        // Stage 3 — Examination Configuration (assessment types + exam instances)
        Route::get('/academic/assessment-types', [AssessmentTypeController::class, 'index'])->name('assessment-types.index');
        Route::post('/academic/assessment-types', [AssessmentTypeController::class, 'store'])->name('assessment-types.store');
        Route::post('/academic/assessment-types/defaults', [AssessmentTypeController::class, 'seedDefaults'])->name('assessment-types.defaults');
        Route::get('/academic/assessment-types/{assessmentType}/edit', [AssessmentTypeController::class, 'edit'])->name('assessment-types.edit');
        Route::put('/academic/assessment-types/{assessmentType}', [AssessmentTypeController::class, 'update'])->name('assessment-types.update');
        Route::delete('/academic/assessment-types/{assessmentType}', [AssessmentTypeController::class, 'destroy'])->name('assessment-types.destroy');

        Route::get('/academic/examinations', [ExamController::class, 'index'])->name('exams.index');
        Route::get('/academic/examinations/create', [ExamController::class, 'create'])->name('exams.create');
        Route::post('/academic/examinations', [ExamController::class, 'store'])->name('exams.store');
        Route::get('/academic/examinations/{exam}', [ExamController::class, 'show'])->name('exams.show');
        Route::get('/academic/examinations/{exam}/edit', [ExamController::class, 'edit'])->name('exams.edit');
        Route::put('/academic/examinations/{exam}', [ExamController::class, 'update'])->name('exams.update');
        Route::delete('/academic/examinations/{exam}', [ExamController::class, 'destroy'])->name('exams.destroy');
        Route::put('/academic/examinations/{exam}/configuration', [ExamConfigurationController::class, 'update'])->name('exams.configuration.update');
        Route::post('/academic/examinations/{exam}/open', [ExamWorkflowController::class, 'open'])->name('exams.open');
        Route::post('/academic/examinations/{exam}/close', [ExamWorkflowController::class, 'close'])->name('exams.close');
        Route::post('/academic/examinations/{exam}/publish', [ExamWorkflowController::class, 'publish'])->name('exams.publish');
        Route::post('/academic/examinations/{exam}/reopen', [ExamWorkflowController::class, 'reopen'])->name('exams.reopen');
        Route::post('/academic/examinations/{exam}/unpublish', [ExamWorkflowController::class, 'unpublish'])->name('exams.unpublish');
        Route::post('/academic/examinations/{exam}/window', [ExamWorkflowController::class, 'window'])->name('exams.window');
        Route::get('/academic/examinations/{exam}/marks', [ExamMarksController::class, 'index'])->name('exams.marks.index');
        Route::get('/academic/examinations/{exam}/marks/{sheet}', [ExamMarksController::class, 'show'])->name('exams.marks.show');
        Route::post('/academic/examinations/{exam}/marks/{sheet}/review', [ExamMarksController::class, 'review'])->name('exams.marks.review');
        Route::post('/academic/examinations/{exam}/marks/{sheet}/return', [ExamMarksController::class, 'returnSheet'])->name('exams.marks.return');
        Route::post('/academic/examinations/{exam}/marks/{sheet}/approve', [ExamMarksController::class, 'approve'])->name('exams.marks.approve');
        Route::post('/academic/examinations/{exam}/marks/{sheet}/lock', [ExamMarksController::class, 'lock'])->name('exams.marks.lock');
        Route::post('/academic/examinations/{exam}/marks/{sheet}/publish', [ExamMarksController::class, 'publish'])->name('exams.marks.publish');
        Route::post('/academic/examinations/{exam}/marks/{sheet}/reopen', [ExamMarksController::class, 'reopen'])->name('exams.marks.reopen');

        Route::get('/academic/grading-schemes', [GradingSchemeController::class, 'index'])->name('grading-schemes.index');
        Route::post('/academic/grading-schemes', [GradingSchemeController::class, 'store'])->name('grading-schemes.store');
        Route::post('/academic/grading-schemes/defaults', [GradingSchemeController::class, 'seedDefaults'])->name('grading-schemes.defaults');
        Route::get('/academic/grading-schemes/{gradingScheme}/edit', [GradingSchemeController::class, 'edit'])->name('grading-schemes.edit');
        Route::put('/academic/grading-schemes/{gradingScheme}', [GradingSchemeController::class, 'update'])->name('grading-schemes.update');
        Route::delete('/academic/grading-schemes/{gradingScheme}', [GradingSchemeController::class, 'destroy'])->name('grading-schemes.destroy');

        Route::get('/academic/results', [ResultsController::class, 'index'])->name('results.index');
        Route::get('/academic/results/missing', [ResultsController::class, 'missing'])->name('results.missing');
        Route::get('/academic/results/learners/{student}', [ResultsController::class, 'learner'])->name('results.learner');
        Route::get('/academic/results/classes/{class}', [ResultsController::class, 'classResults'])->name('results.class');
        Route::get('/academic/results/subjects/{subject}', [ResultsController::class, 'subjectResults'])->name('results.subject');
        Route::post('/academic/results/recalculate', [ResultsController::class, 'recalculate'])->name('results.recalculate');

        Route::get('/academic/report-settings', [ReportSettingsController::class, 'edit'])->name('report-settings.edit');
        Route::put('/academic/report-settings', [ReportSettingsController::class, 'update'])->name('report-settings.update');
        Route::get('/academic/report-settings/preview', [ReportSettingsController::class, 'preview'])->name('report-settings.preview');
        Route::get('/academic/report-settings/preview.pdf', [ReportSettingsController::class, 'previewPdf'])->name('report-settings.preview-pdf');
        Route::get('/academic/reports', [ReportCardController::class, 'index'])->name('reports.index');
        Route::get('/academic/reports/learners/{student}', [ReportCardController::class, 'show'])->name('reports.show');
        Route::put('/academic/reports/learners/{student}', [ReportCardController::class, 'update'])->name('reports.update');
        Route::post('/academic/reports/learners/{student}/publish', [ReportCardController::class, 'publish'])->name('reports.publish');
        Route::get('/academic/reports/learners/{student}/pdf', [ReportCardController::class, 'pdf'])->name('reports.pdf');
        Route::get('/academic/reports/learners/{student}/versions/{version}/pdf', [ReportCardController::class, 'versionPdf'])->name('reports.version');
        Route::get('/academic/reports/classes/{class}/pdf', [ReportCardController::class, 'classPdf'])->name('reports.class-pdf');
        Route::post('/academic/reports/classes/{class}/publish', [ReportCardController::class, 'publishClass'])->name('reports.class-publish');

        Route::get('/academic/attendance-settings', [AttendanceSettingsController::class, 'edit'])->name('attendance-settings.edit');
        Route::put('/academic/attendance-settings', [AttendanceSettingsController::class, 'update'])->name('attendance-settings.update');
        Route::get('/academic/attendance', [AttendanceRegisterController::class, 'index'])->name('attendance.index');
        Route::post('/academic/attendance', [AttendanceRegisterController::class, 'store'])->name('attendance.store');

        Route::get('/academic/{module}', [AcademicModulePlaceholderController::class, 'show'])
            ->where('module', 'cbc-curriculum|national-exams')
            ->name('academic.placeholder');

        Route::resource('teachers', TeacherController::class)->except(['show']);

        Route::get('/student', [StudentController::class, 'listStudents'])->name('listStudents');
        Route::get('/addstudent', [StudentController::class, 'addStudents'])->name('addStudents');
        Route::post('/addstudent', [StudentController::class, 'insertStudents'])->name('insertStudents');
        Route::get('/editstudent/{id}', [StudentController::class, 'editStudents'])->name('editStudents');
        Route::post('/editstudent/{id}', [StudentController::class, 'updateStudents'])->name('updateStudent');
        Route::get('/deletestudent/{id}', [StudentController::class, 'deleteStudent'])->name('deleteStudent');

        Route::resource('admins', AdminController::class);
        Route::resource('accountants', AccountantController::class);

        Route::post('/promotion/term', [PromotionController::class, 'promoteToNextTerm'])->name('promotion.term');
        Route::post('/promotion/class', [PromotionController::class, 'promoteToNextClass'])->name('promotion.class');

        Route::get('/promotion/{promotionRun}/progress', [PromotionProgressController::class, 'show'])
            ->name('promotion.progress');
        Route::get('/promotion/{promotionRun}/poll', [PromotionProgressController::class, 'poll'])
            ->name('promotion.poll');

        Route::post('/promotions/term', [PromotionController::class, 'promoteToNextTerm'])->name('promotions.term');
        Route::post('/promotions/class', [PromotionController::class, 'promoteToNextClass'])->name('promotions.class');

        Route::prefix('enrollment')
            ->name('enrollment.')
            ->group(function () {
                Route::get('/', [EnrollmentController::class, 'index'])->name('index');
                Route::post('/{enrollment}/status', [EnrollmentController::class, 'updateStatus'])->name('update-status');
                Route::get('/{enrollment}/correction', [EnrollmentController::class, 'showCorrection'])->name('show-correction');
                Route::post('/{enrollment}/correction', [EnrollmentController::class, 'executeCorrection'])->name('execute-correction');
                Route::post('/bulk-status', [EnrollmentController::class, 'bulkUpdateStatus'])->name('bulk-status');
            });
    });
});

Route::middleware(['auth', '2fa', 'role:platform'])
    ->prefix('platform')
    ->name('platform.')
    ->group(function () {
        Route::get('/school-modules', [SchoolModuleController::class, 'index'])->name('school-modules.index');
        Route::post('/schools/{school}/modules/{slug}/enable', [SchoolModuleController::class, 'enable'])->name('school-modules.enable');
        Route::post('/schools/{school}/modules/{slug}/disable', [SchoolModuleController::class, 'disable'])->name('school-modules.disable');
    });

Route::middleware(['auth', '2fa', 'role:platform'])
    ->prefix('platform')
    ->name('platform.')
    ->group(function () {
        Route::get('/school-modules', [SchoolModuleController::class, 'index'])->name('school-modules.index');
        Route::post('/schools/{school}/modules/{slug}/enable', [SchoolModuleController::class, 'enable'])->name('school-modules.enable');
        Route::post('/schools/{school}/modules/{slug}/disable', [SchoolModuleController::class, 'disable'])->name('school-modules.disable');
    });
