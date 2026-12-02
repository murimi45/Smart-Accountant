<div class="sidebar_blog_2">
    <h4>Accounts</h4>
    <ul class="list-unstyled components">
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa fa-tachometer"></i>
                <span>Home</span>
            </a>
        </li>
        <li>
            <a href="#feeMenu" data-toggle="collapse" aria-expanded="{{ request()->is('classfee*', 'extrafee*', 'listextrafeestudents*', 'invoices*', 'waivers*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fa fa-credit-card-alt"></i>
                <span>Fees</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->is('classfee*', 'extrafee*', 'listextrafeestudents*', 'invoices*', 'waivers*') ? 'show' : '' }}" id="feeMenu">
                <li><a class="{{ request()->is('invoices*') ? 'active' : '' }}" href="{{ route('invoices.index') }}">Fee summary</a></li>
                <li><a class="{{ request()->is('classfee*') ? 'active' : '' }}" href="{{ route('classfeelist') }}">Class fees</a></li>
                <li><a class="{{ request()->is('extrafee*') ? 'active' : '' }}" href="{{ route('extrafeelist') }}">Extra fees</a></li>
                <li><a class="{{ request()->is('listextrafeestudents*') ? 'active' : '' }}" href="{{ route('listextrafeestudents') }}">Assign extra fees</a></li>
                <li><a class="{{ request()->is('waivers*') ? 'active' : '' }}" href="{{ route('waivers.index') }}">Fee waivers</a></li>
            </ul>
        </li>
        <li>
            <a href="#moneyMenu" data-toggle="collapse" aria-expanded="{{ request()->is('other_incomes*', 'expenses*', 'budgets*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fa fa-line-chart"></i>
                <span>Income &amp; expenses</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->is('other_incomes*', 'expenses*', 'budgets*') ? 'show' : '' }}" id="moneyMenu">
                <li><a class="{{ request()->is('other_incomes*') ? 'active' : '' }}" href="{{ route('other_incomes.index') }}">Other income</a></li>
                <li><a class="{{ request()->is('expenses*') && ! request()->is('budgets*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">Expenses</a></li>
                <li><a class="{{ request()->is('budgets*') ? 'active' : '' }}" href="{{ route('budgets.index') }}">Budgets</a></li>
            </ul>
        </li>
        <li>
            <a href="#booksMenu" data-toggle="collapse" aria-expanded="{{ request()->is('cashbook*', 'reconciliation*', 'ledger*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fa fa-book"></i>
                <span>Books</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->is('cashbook*', 'reconciliation*', 'ledger*') ? 'show' : '' }}" id="booksMenu">
                <li><a class="{{ request()->is('cashbook*') ? 'active' : '' }}" href="{{ route('cashbook.index') }}">Cashbook</a></li>
                <li><a class="{{ request()->is('reconciliation*') ? 'active' : '' }}" href="{{ route('reconciliation.index') }}">Bank reconciliation</a></li>
                <li><a class="{{ request()->is('ledger*') ? 'active' : '' }}" href="{{ route('ledger.index') }}">General ledger</a></li>
            </ul>
        </li>
        <li>
            <a href="#payrollMenu" data-toggle="collapse" aria-expanded="{{ request()->is('payroll/*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fa fa-id-badge"></i>
                <span>Payroll</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->is('payroll/*') ? 'show' : '' }}" id="payrollMenu">
                <li><a class="{{ request()->is('payroll/runs*') ? 'active' : '' }}" href="{{ route('payroll.runs.index') }}">Payroll months</a></li>
                <li><a class="{{ request()->is('payroll/employees*') ? 'active' : '' }}" href="{{ route('employees.index') }}">Employees</a></li>
                <li><a class="{{ request()->is('payroll/grades*') ? 'active' : '' }}" href="{{ route('salary_grades.index') }}">Salary grades</a></li>
            </ul>
        </li>
        <li>
            <a href="#reportsMenu" data-toggle="collapse" aria-expanded="{{ request()->is('reports/*', 'audit-log*') ? 'true' : 'false' }}" class="dropdown-toggle">
                <i class="fa fa-bar-chart"></i>
                <span>Reports</span>
            </a>
            <ul class="collapse list-unstyled {{ request()->is('reports/*', 'audit-log*') ? 'show' : '' }}" id="reportsMenu">
                <li><a class="{{ request()->is('reports/financial*') ? 'active' : '' }}" href="{{ route('reports.financial') }}">Financial reports</a></li>
                <li><a class="{{ request()->is('reports/budget-variance*') ? 'active' : '' }}" href="{{ route('reports.budget-variance') }}">Budget variance</a></li>
                <li><a class="{{ request()->is('reports/aged-debtors*') ? 'active' : '' }}" href="{{ route('reports.aged-debtors') }}">Aged debtors</a></li>
                <li><a class="{{ request()->is('audit-log*') ? 'active' : '' }}" href="{{ route('audit.index') }}">Audit log</a></li>
            </ul>
        </li>
        <li>
            <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="fa fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
    </ul>
</div>
