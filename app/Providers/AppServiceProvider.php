<?php

namespace App\Providers;
use App\Models\Student; 
use App\Models\Expense;
use App\Models\ClassFee; 
use App\Observers\ClassFeeObserver;
use App\Models\StudentExtraFee; 
use App\Observers\ExtraFeeAssignmentObserver;
use Illuminate\Support\ServiceProvider;
use App\Models\OtherIncome;
use App\Observers\OtherIncomeObserver;
use App\Models\InvoicePayment;
use App\Observers\InvoicePaymentObserver;
use App\Observers\ExpenseObserver;
use App\Observers\StudentObserver;
use App\Models\StudentEnrollment;
use App\Observers\EnrollmentObserver;
use App\Core\Modules\ModuleRegistry;
use Illuminate\Support\Facades\Blade;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Student::observe(StudentObserver::class);
        ClassFee::observe(ClassFeeObserver::class);
        StudentExtraFee::observe(ExtraFeeAssignmentObserver::class);
        Expense::observe(ExpenseObserver::class);
        OtherIncome::observe(OtherIncomeObserver::class);
        InvoicePayment::observe(InvoicePaymentObserver::class);
        StudentEnrollment::observe(EnrollmentObserver::class);

        Blade::if('module', function (string $slug) {
            $schoolId = auth()->user()?->school_id;

            return $schoolId && ModuleRegistry::schoolHas((int) $schoolId, $slug);
        });

        Blade::if('role', function (string ...$roles) {
            $user = auth()->user();

            return $user && $user->hasRole(...$roles);
        });
    }
}
