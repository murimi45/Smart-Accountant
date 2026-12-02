<div class="sidebar_blog_2">
    <h4>Accounts</h4>
    <ul class="list-unstyled components">
        <li>
            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="fa fa-tachometer"></i>
                <span>Home</span>
            </a>
        </li>
        <li>
            <a href="#feeMenu" data-toggle="collapse" aria-expanded="<?php echo e(request()->is('classfee*', 'extrafee*', 'listextrafeestudents*', 'invoices*', 'waivers*') ? 'true' : 'false'); ?>" class="dropdown-toggle">
                <i class="fa fa-credit-card-alt"></i>
                <span>Fees</span>
            </a>
            <ul class="collapse list-unstyled <?php echo e(request()->is('classfee*', 'extrafee*', 'listextrafeestudents*', 'invoices*', 'waivers*') ? 'show' : ''); ?>" id="feeMenu">
                <li><a class="<?php echo e(request()->is('invoices*') ? 'active' : ''); ?>" href="<?php echo e(route('invoices.index')); ?>">Fee summary</a></li>
                <li><a class="<?php echo e(request()->is('classfee*') ? 'active' : ''); ?>" href="<?php echo e(route('classfeelist')); ?>">Class fees</a></li>
                <li><a class="<?php echo e(request()->is('extrafee*') ? 'active' : ''); ?>" href="<?php echo e(route('extrafeelist')); ?>">Extra fees</a></li>
                <li><a class="<?php echo e(request()->is('listextrafeestudents*') ? 'active' : ''); ?>" href="<?php echo e(route('listextrafeestudents')); ?>">Assign extra fees</a></li>
                <li><a class="<?php echo e(request()->is('waivers*') ? 'active' : ''); ?>" href="<?php echo e(route('waivers.index')); ?>">Fee waivers</a></li>
            </ul>
        </li>
        <li>
            <a href="#moneyMenu" data-toggle="collapse" aria-expanded="<?php echo e(request()->is('other_incomes*', 'expenses*', 'budgets*') ? 'true' : 'false'); ?>" class="dropdown-toggle">
                <i class="fa fa-line-chart"></i>
                <span>Income &amp; expenses</span>
            </a>
            <ul class="collapse list-unstyled <?php echo e(request()->is('other_incomes*', 'expenses*', 'budgets*') ? 'show' : ''); ?>" id="moneyMenu">
                <li><a class="<?php echo e(request()->is('other_incomes*') ? 'active' : ''); ?>" href="<?php echo e(route('other_incomes.index')); ?>">Other income</a></li>
                <li><a class="<?php echo e(request()->is('expenses*') && ! request()->is('budgets*') ? 'active' : ''); ?>" href="<?php echo e(route('expenses.index')); ?>">Expenses</a></li>
                <li><a class="<?php echo e(request()->is('budgets*') ? 'active' : ''); ?>" href="<?php echo e(route('budgets.index')); ?>">Budgets</a></li>
            </ul>
        </li>
        <li>
            <a href="#booksMenu" data-toggle="collapse" aria-expanded="<?php echo e(request()->is('cashbook*', 'reconciliation*', 'ledger*') ? 'true' : 'false'); ?>" class="dropdown-toggle">
                <i class="fa fa-book"></i>
                <span>Books</span>
            </a>
            <ul class="collapse list-unstyled <?php echo e(request()->is('cashbook*', 'reconciliation*', 'ledger*') ? 'show' : ''); ?>" id="booksMenu">
                <li><a class="<?php echo e(request()->is('cashbook*') ? 'active' : ''); ?>" href="<?php echo e(route('cashbook.index')); ?>">Cashbook</a></li>
                <li><a class="<?php echo e(request()->is('reconciliation*') ? 'active' : ''); ?>" href="<?php echo e(route('reconciliation.index')); ?>">Bank reconciliation</a></li>
                <li><a class="<?php echo e(request()->is('ledger*') ? 'active' : ''); ?>" href="<?php echo e(route('ledger.index')); ?>">General ledger</a></li>
            </ul>
        </li>
        <li>
            <a href="#payrollMenu" data-toggle="collapse" aria-expanded="<?php echo e(request()->is('payroll/*') ? 'true' : 'false'); ?>" class="dropdown-toggle">
                <i class="fa fa-id-badge"></i>
                <span>Payroll</span>
            </a>
            <ul class="collapse list-unstyled <?php echo e(request()->is('payroll/*') ? 'show' : ''); ?>" id="payrollMenu">
                <li><a class="<?php echo e(request()->is('payroll/runs*') ? 'active' : ''); ?>" href="<?php echo e(route('payroll.runs.index')); ?>">Payroll months</a></li>
                <li><a class="<?php echo e(request()->is('payroll/employees*') ? 'active' : ''); ?>" href="<?php echo e(route('employees.index')); ?>">Employees</a></li>
                <li><a class="<?php echo e(request()->is('payroll/grades*') ? 'active' : ''); ?>" href="<?php echo e(route('salary_grades.index')); ?>">Salary grades</a></li>
            </ul>
        </li>
        <li>
            <a href="#reportsMenu" data-toggle="collapse" aria-expanded="<?php echo e(request()->is('reports/*', 'audit-log*') ? 'true' : 'false'); ?>" class="dropdown-toggle">
                <i class="fa fa-bar-chart"></i>
                <span>Reports</span>
            </a>
            <ul class="collapse list-unstyled <?php echo e(request()->is('reports/*', 'audit-log*') ? 'show' : ''); ?>" id="reportsMenu">
                <li><a class="<?php echo e(request()->is('reports/financial*') ? 'active' : ''); ?>" href="<?php echo e(route('reports.financial')); ?>">Financial reports</a></li>
                <li><a class="<?php echo e(request()->is('reports/budget-variance*') ? 'active' : ''); ?>" href="<?php echo e(route('reports.budget-variance')); ?>">Budget variance</a></li>
                <li><a class="<?php echo e(request()->is('reports/aged-debtors*') ? 'active' : ''); ?>" href="<?php echo e(route('reports.aged-debtors')); ?>">Aged debtors</a></li>
                <li><a class="<?php echo e(request()->is('audit-log*') ? 'active' : ''); ?>" href="<?php echo e(route('audit.index')); ?>">Audit log</a></li>
            </ul>
        </li>
        <li>
            <a href="<?php echo e(route('settings.index')); ?>" class="<?php echo e(request()->routeIs('settings.*') ? 'active' : ''); ?>">
                <i class="fa fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
    </ul>
</div>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/layouts/partials/sidebar/accountant.blade.php ENDPATH**/ ?>