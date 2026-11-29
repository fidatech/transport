<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\BranchFundingController;
use App\Http\Controllers\CapitalController;
use App\Http\Controllers\Central\InvoiceController;
use App\Http\Controllers\Central\LoginController as CentralLoginController;
use App\Http\Controllers\ClosingController;
use App\Http\Controllers\Central\TenantController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepreciationController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FixedAssetController;
use App\Http\Controllers\Hr\AttendanceController;
use App\Http\Controllers\Hr\DesignationController;
use App\Http\Controllers\Hr\DistributionController;
use App\Http\Controllers\Hr\EmployeeController;
use App\Http\Controllers\Hr\LeaveController;
use App\Http\Controllers\Hr\PayrollController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\LiabilityController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShareholderController;
use App\Http\Controllers\Transport\AgentController;
use App\Http\Controllers\Transport\ContainerController;
use App\Http\Controllers\Transport\ContainerCostController;
use App\Http\Controllers\Transport\ContainerItemController;
use App\Http\Controllers\Transport\CustomerController;
use App\Http\Controllers\Transport\DeliveryNoteController;
use App\Http\Controllers\Transport\GrnController;
use App\Http\Controllers\Transport\OpeningBalanceController;
use App\Http\Controllers\Transport\PartyController;
use App\Http\Controllers\Transport\PortController;
use App\Http\Controllers\Transport\RateController;
use App\Http\Controllers\Transport\RouteController;
use App\Http\Controllers\Transport\StatementController;
use App\Http\Controllers\Transport\VoucherController;
use App\Http\Controllers\Transport\WarehouseController;
use Illuminate\Support\Facades\Route;

// The five routes of a paper that posts into the journal: list, form, record, cancel, receipt.
$paper = function (string $uri, string $controller, string $name): void {
    Route::get($uri, [$controller, 'index'])->name("$name.index");
    Route::get("$uri/create", [$controller, 'create'])->name("$name.create");
    Route::post($uri, [$controller, 'store'])->name("$name.store");
    Route::delete("$uri/{id}", [$controller, 'destroy'])->name("$name.destroy")->whereNumber('id');
    Route::get("$uri/{id}/receipt", [$controller, 'receipt'])->name("$name.receipt")->whereNumber('id');
};

// The six routes of a simple list-and-form screen.
$crud = function (string $uri, string $controller, string $name): void {
    Route::get($uri, [$controller, 'index'])->name("$name.index");
    Route::get("$uri/create", [$controller, 'create'])->name("$name.create");
    Route::post($uri, [$controller, 'store'])->name("$name.store");
    Route::get("$uri/{id}/edit", [$controller, 'edit'])->name("$name.edit")->whereNumber('id');
    Route::put("$uri/{id}", [$controller, 'update'])->name("$name.update")->whereNumber('id');
    Route::delete("$uri/{id}", [$controller, 'destroy'])->name("$name.destroy")->whereNumber('id');
};

// the language can be chosen before and after signing in, on every address
Route::post('language', [PreferenceController::class, 'locale'])->name('preferences.locale');

/*
|--------------------------------------------------------------------------
| System administrator panel (the central addresses only)
|--------------------------------------------------------------------------
*/
// what search engines may read: nothing, unless the system is set to be listed (APP_INDEXABLE)
Route::get('robots.txt', fn () => response("User-agent: *\n".(config('app.indexable') ? "Allow: /\n" : "Disallow: /\n"), 200, ['Content-Type' => 'text/plain']))->name('robots');

// the public website of the system, on the central addresses: what it is, what it costs, the request form
Route::middleware('central')->name('site.')->group(function () {
    Route::get('register', [\App\Http\Controllers\SiteController::class, 'register'])->name('register');
    Route::post('register', [\App\Http\Controllers\SiteController::class, 'store'])->name('register.store')->middleware('throttle:10,60');
    Route::get('register/{token}', [\App\Http\Controllers\SiteController::class, 'status'])->name('status')->where('token', '[a-z0-9]{32}');
    Route::get('open', [\App\Http\Controllers\SiteController::class, 'open'])->name('open');
    Route::get('register-check', [\App\Http\Controllers\SiteController::class, 'check'])->name('check')->middleware('throttle:90,1,check');
    // the Approve and Reject buttons of the email the administrator is sent (a signed address)
    Route::match(['get', 'post'], 'registration/{id}/{action}', [\App\Http\Controllers\SiteController::class, 'decide'])->name('decide')->whereNumber('id')->whereIn('action', ['approve', 'reject'])->middleware('throttle:30,10,decide');
});

Route::middleware('central')->prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [CentralLoginController::class, 'show'])->name('login');
    Route::post('login', [CentralLoginController::class, 'store'])->name('login.store');

    Route::middleware('auth:admin')->group(function () {
        $c = '\\App\\Http\\Controllers\\Central\\';
        Route::post('logout', [CentralLoginController::class, 'destroy'])->name('logout');
        Route::get('logo', [$c.'SettingsController', 'logo'])->name('logo');

        Route::get('/', [$c.'DashboardController', 'index'])->name('home');

        // clients
        Route::middleware('staff:clients.view')->group(function () use ($c) {
            Route::get('tenants', [TenantController::class, 'index'])->name('tenants.index');
            Route::get('tenants/{id}', [$c.'ClientController', 'show'])->name('tenants.show')->whereNumber('id');
        });
        Route::middleware('staff:clients.manage')->group(function () use ($c) {
            Route::get('tenants/create', [TenantController::class, 'create'])->name('tenants.create');
            Route::post('tenants', [TenantController::class, 'store'])->name('tenants.store');
            Route::get('tenants/{id}/edit', [TenantController::class, 'edit'])->name('tenants.edit')->whereNumber('id');
            Route::put('tenants/{id}', [TenantController::class, 'update'])->name('tenants.update')->whereNumber('id');
            Route::post('tenants/{id}/status', [TenantController::class, 'status'])->name('tenants.status')->whereNumber('id');
            Route::post('tenants/{id}/login', [$c.'ClientController', 'login'])->name('tenants.login')->whereNumber('id');
            Route::put('tenants/{id}/note', [$c.'ClientController', 'note'])->name('tenants.note')->whereNumber('id');
        });
        // requests made on the website
        Route::middleware('staff:clients.view')->get('signups', [$c.'SignupController', 'index'])->name('signups.index');
        Route::middleware('staff:clients.manage')->group(function () use ($c) {
            Route::post('signups/{id}/approve', [$c.'SignupController', 'approve'])->name('signups.approve')->whereNumber('id');
            Route::post('signups/{id}/reject', [$c.'SignupController', 'reject'])->name('signups.reject')->whereNumber('id');
            Route::post('signups/delete', [$c.'SignupController', 'destroy'])->name('signups.destroy');
        });
        Route::post('tenants/{id}/enter', [$c.'ClientController', 'enter'])->name('tenants.enter')->whereNumber('id')->middleware('staff:enter');

        // money
        Route::middleware('staff:billing.view')->group(function () use ($c) {
            Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
            Route::get('invoices/{id}', [InvoiceController::class, 'show'])->name('invoices.show')->whereNumber('id');
            Route::get('payments', [$c.'PaymentController', 'index'])->name('payments.index');
            Route::get('payments/{id}/receipt', [$c.'PaymentController', 'receipt'])->name('payments.receipt')->whereNumber('id');
            // who paid and who is due, branch by branch; the renewals of every year; the resellers and their accounts
            Route::get('subscriptions', [$c.'SubscriptionController', 'index'])->name('subscriptions.index');
            Route::get('renewals', [$c.'SubscriptionController', 'renewals'])->name('renewals.index');
            Route::get('sellers', [$c.'SellerController', 'index'])->name('sellers.index');
            Route::get('sellers/{id}', [$c.'SellerController', 'show'])->name('sellers.show')->whereNumber('id');
        });
        Route::middleware('staff:billing.manage')->group(function () use ($c) {
            Route::post('invoices', [InvoiceController::class, 'store'])->name('invoices.store');
            Route::post('invoices/{id}/status', [InvoiceController::class, 'status'])->name('invoices.status')->whereNumber('id');
            Route::put('prices', [InvoiceController::class, 'prices'])->name('prices.update');
            Route::post('payments', [$c.'PaymentController', 'store'])->name('payments.store');
            Route::delete('payments/{id}', [$c.'PaymentController', 'destroy'])->name('payments.destroy')->whereNumber('id');
            Route::post('sellers', [$c.'SellerController', 'store'])->name('sellers.store');
            Route::put('sellers/{id}', [$c.'SellerController', 'update'])->name('sellers.update')->whereNumber('id');
            Route::post('sellers/assign', [$c.'SellerController', 'assign'])->name('sellers.assign');
            Route::post('sellers/{id}/settlements', [$c.'SellerController', 'settle'])->name('sellers.settle')->whereNumber('id');
            Route::delete('sellers/{id}/settlements/{settlement}', [$c.'SellerController', 'cancel'])->name('sellers.cancel')->whereNumber('id')->whereNumber('settlement');
            Route::put('sellers/{id}/login', [$c.'SellerController', 'login'])->name('sellers.login')->whereNumber('id');
            Route::post('sellers/claims/{claim}/confirm', [$c.'SellerController', 'confirm'])->name('sellers.confirm')->whereNumber('claim');
            Route::post('sellers/claims/{claim}/reject', [$c.'SellerController', 'refuse'])->name('sellers.refuse')->whereNumber('claim');
        });
        Route::get('income', [$c.'IncomeController', 'index'])->name('income.index')->middleware('staff:reports');

        // talking to the clients
        Route::middleware('staff:announcements')->group(function () use ($c) {
            Route::get('announcements', [$c.'AnnouncementController', 'index'])->name('announcements.index');
            Route::post('announcements', [$c.'AnnouncementController', 'store'])->name('announcements.store');
            Route::put('announcements/{id}', [$c.'AnnouncementController', 'update'])->name('announcements.update')->whereNumber('id');
            Route::delete('announcements/{id}', [$c.'AnnouncementController', 'destroy'])->name('announcements.destroy')->whereNumber('id');
        });
        Route::middleware('staff:tickets')->group(function () use ($c) {
            Route::get('tickets', [$c.'TicketController', 'index'])->name('tickets.index');
            Route::get('tickets/{id}', [$c.'TicketController', 'show'])->name('tickets.show')->whereNumber('id');
            Route::put('tickets/{id}', [$c.'TicketController', 'update'])->name('tickets.update')->whereNumber('id');
        });

        // the system
        Route::middleware('staff:backups')->group(function () use ($c) {
            Route::get('backups', [$c.'BackupController', 'index'])->name('backups.index');
            Route::post('backups', [$c.'BackupController', 'store'])->name('backups.store');
            Route::get('backups/{id}/download', [$c.'BackupController', 'download'])->name('backups.download')->whereNumber('id');
            Route::post('backups/{id}/restore', [$c.'BackupController', 'restore'])->name('backups.restore')->whereNumber('id');
            Route::delete('backups/{id}', [$c.'BackupController', 'destroy'])->name('backups.destroy')->whereNumber('id');
        });
        Route::middleware('staff:health')->group(function () use ($c) {
            Route::get('health', [$c.'HealthController', 'index'])->name('health.index');
            Route::post('health/migrate', [$c.'HealthController', 'migrate'])->name('health.migrate');
            Route::post('health/clear', [$c.'HealthController', 'clear'])->name('health.clear');
        });
        Route::get('logs', [$c.'LogController', 'index'])->name('logs.index')->middleware('staff:logs');
        Route::middleware('staff:staff')->group(function () use ($c) {
            Route::get('staff', [$c.'StaffController', 'index'])->name('staff.index');
            Route::post('staff', [$c.'StaffController', 'store'])->name('staff.store');
            Route::put('staff/{id}', [$c.'StaffController', 'update'])->name('staff.update')->whereNumber('id');
        });
        Route::middleware('staff:settings')->group(function () use ($c) {
            Route::get('settings', [$c.'SettingsController', 'edit'])->name('settings.edit');
            Route::put('settings', [$c.'SettingsController', 'update'])->name('settings.update');
        });
    });
});

/*
|--------------------------------------------------------------------------
| The panel of the resellers (salesmen and marketing agents)
|--------------------------------------------------------------------------
| Each sees only his own: the companies he sold, their payments, his commission and his account.
*/
Route::middleware('central')->prefix('reseller')->name('reseller.')->group(function () {
    $r = '\\App\\Http\\Controllers\\Reseller\\';
    Route::get('login', [$r.'LoginController', 'show'])->name('login');
    Route::post('login', [$r.'LoginController', 'store'])->name('login.store');

    Route::middleware(['auth:seller', \App\Http\Middleware\ActiveSeller::class])->group(function () use ($r) {
        Route::post('logout', [$r.'LoginController', 'destroy'])->name('logout');
        Route::get('/', [$r.'PanelController', 'home'])->name('home');
        Route::get('sarafis', [$r.'PanelController', 'clients'])->name('clients');
        Route::get('activation', [$r.'PanelController', 'activations'])->name('activations');
        Route::post('activation', [$r.'PanelController', 'activate'])->name('activate')->middleware('throttle:20,60,activate');
        Route::get('payments', [$r.'PanelController', 'payments'])->name('payments');
        Route::post('payments', [$r.'PanelController', 'report'])->name('report');
        Route::delete('payments/{id}', [$r.'PanelController', 'withdraw'])->name('withdraw')->whereNumber('id');
        Route::get('commissions', [$r.'PanelController', 'commissions'])->name('commissions');
        Route::get('finances', [$r.'PanelController', 'finances'])->name('finances');
        Route::match(['get', 'put'], 'account', [$r.'PanelController', 'account'])->name('account');
    });
});

/*
|--------------------------------------------------------------------------
| A transport company (every other address)
|--------------------------------------------------------------------------
*/
Route::middleware('tenant')->group(function () use ($crud, $paper) {
    // the support staff of Fida Technologies come in from the administration panel, with their reason
    Route::get('support-enter', [LoginController::class, 'support'])->name('support.enter');

    // the logo of the company is also the icon of its browser tab, so the sign-in page can ask for it too
    Route::get('company-logo', [\App\Http\Controllers\SettingsController::class, 'logo'])->name('settings.logo');

    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'show'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');
    });

    Route::middleware('auth')->group(function () use ($crud, $paper) {
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

        // the service of Fida Technologies, seen from inside the company
        Route::get('service/licence', [\App\Http\Controllers\ServiceController::class, 'licence'])->name('service.licence');
        Route::get('service/invoices/{id}', [\App\Http\Controllers\ServiceController::class, 'invoice'])->name('service.invoice')->whereNumber('id');
        Route::get('service/support', [\App\Http\Controllers\ServiceController::class, 'tickets'])->name('service.tickets');
        Route::post('service/support', [\App\Http\Controllers\ServiceController::class, 'open'])->name('service.tickets.open');
        Route::get('service/support/{id}', [\App\Http\Controllers\ServiceController::class, 'ticket'])->name('service.ticket')->whereNumber('id');
        Route::post('service/support/{id}', [\App\Http\Controllers\ServiceController::class, 'reply'])->name('service.ticket.reply')->whereNumber('id');

        Route::post('calendar', [PreferenceController::class, 'calendar'])->name('preferences.calendar');
        Route::get('profile', [PreferenceController::class, 'profile'])->name('profile.edit');
        Route::put('profile', [PreferenceController::class, 'updateProfile'])->name('profile.update');
        Route::get('password', [PreferenceController::class, 'password'])->name('password.edit');
        Route::put('password', [PreferenceController::class, 'updatePassword'])->name('password.update');
        Route::post('refresh', [PreferenceController::class, 'refresh'])->name('system.refresh');
        Route::get('messages', [PreferenceController::class, 'notices'])->name('notices.index');
        Route::get('messages/{id}', [PreferenceController::class, 'openNotice'])->name('notices.open')->whereNumber('id');
        Route::post('messages/read', [PreferenceController::class, 'readNotices'])->name('notices.read');

        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('search', [DashboardController::class, 'search'])->name('search');
        Route::get('rates', [RateController::class, 'index'])->name('rates.index');
        Route::put('rates', [RateController::class, 'update'])->name('rates.update');

        // containers, their goods, tracking, papers and documents
        Route::get('containers', [ContainerController::class, 'index'])->name('containers.index');
        Route::get('containers/create', [ContainerController::class, 'create'])->name('containers.create');
        Route::post('containers', [ContainerController::class, 'store'])->name('containers.store');
        Route::get('containers/{id}', [ContainerController::class, 'show'])->name('containers.show')->whereNumber('id');
        Route::get('containers/{id}/edit', [ContainerController::class, 'edit'])->name('containers.edit')->whereNumber('id');
        Route::put('containers/{id}', [ContainerController::class, 'update'])->name('containers.update')->whereNumber('id');
        Route::delete('containers/{id}', [ContainerController::class, 'destroy'])->name('containers.destroy')->whereNumber('id');
        Route::post('containers/{id}/status', [ContainerController::class, 'status'])->name('containers.status')->whereNumber('id');
        Route::get('containers/{id}/papers/{paper}', [ContainerController::class, 'paper'])->name('containers.paper')->whereNumber('id')->whereIn('paper', ['invoice', 'packing', 'samples', 'loading']);
        Route::post('containers/{id}/items', [ContainerItemController::class, 'store'])->name('containers.items.store')->whereNumber('id');
        Route::put('containers/{id}/items/{item}', [ContainerItemController::class, 'update'])->name('containers.items.update')->whereNumber(['id', 'item']);
        Route::delete('containers/{id}/items/{item}', [ContainerItemController::class, 'destroy'])->name('containers.items.destroy')->whereNumber(['id', 'item']);
        Route::post('containers/{id}/documents', [ContainerController::class, 'storeDocument'])->name('containers.documents.store')->whereNumber('id');
        Route::get('containers/{id}/documents/{document}', [ContainerController::class, 'document'])->name('containers.documents.show')->whereNumber(['id', 'document']);
        Route::delete('containers/{id}/documents/{document}', [ContainerController::class, 'destroyDocument'])->name('containers.documents.destroy')->whereNumber(['id', 'document']);
        Route::get('tracking', [ContainerController::class, 'tracking'])->name('tracking.index');
        $paper('container-costs', ContainerCostController::class, 'container-costs');

        // customers and agents
        $crud('customers', CustomerController::class, 'customers');
        Route::get('customers/{id}', [CustomerController::class, 'show'])->name('customers.show')->whereNumber('id');
        $crud('agents', AgentController::class, 'agents');
        Route::get('agents/{id}', [AgentController::class, 'show'])->name('agents.show')->whereNumber('id');
        Route::get('parties/{type}/{id}/statement', [StatementController::class, 'show'])->name('statements.show')->whereIn('type', ['customer', 'agent', 'employee'])->whereNumber('id');

        // money in and out
        Route::get('vouchers/{kind}', [VoucherController::class, 'index'])->name('vouchers.index')->whereIn('kind', ['receipt', 'payment']);
        Route::get('vouchers/{kind}/create', [VoucherController::class, 'create'])->name('vouchers.create')->whereIn('kind', ['receipt', 'payment']);
        Route::post('vouchers/{kind}', [VoucherController::class, 'store'])->name('vouchers.store')->whereIn('kind', ['receipt', 'payment']);
        Route::get('vouchers/{kind}/{id}', [VoucherController::class, 'show'])->name('vouchers.show')->whereIn('kind', ['receipt', 'payment'])->whereNumber('id');
        Route::get('vouchers/{kind}/{id}/whatsapp', [VoucherController::class, 'whatsapp'])->name('vouchers.whatsapp')->whereIn('kind', ['receipt', 'payment'])->whereNumber('id');
        Route::delete('vouchers/{kind}/{id}', [VoucherController::class, 'destroy'])->name('vouchers.destroy')->whereIn('kind', ['receipt', 'payment'])->whereNumber('id');
        Route::get('party-accounts', [VoucherController::class, 'parties'])->name('vouchers.parties');
        $paper('opening-balances', OpeningBalanceController::class, 'opening-balances');

        // warehouses, stock and GRNs
        $crud('warehouses', WarehouseController::class, 'warehouses');
        Route::get('stock', [WarehouseController::class, 'stock'])->name('stock.index');
        Route::get('grns', [GrnController::class, 'index'])->name('grns.index');
        Route::get('grns/create', [GrnController::class, 'create'])->name('grns.create');
        Route::post('grns', [GrnController::class, 'store'])->name('grns.store');
        Route::get('grns/{id}', [GrnController::class, 'show'])->name('grns.show')->whereNumber('id');
        Route::get('grns/{id}/print', [GrnController::class, 'print'])->name('grns.print')->whereNumber('id');
        Route::post('grns/{id}/deliveries', [GrnController::class, 'deliver'])->name('grns.deliver')->whereNumber('id');
        Route::post('grns/{id}/close', [GrnController::class, 'close'])->name('grns.close')->whereNumber('id');
        Route::delete('grns/{id}', [GrnController::class, 'destroy'])->name('grns.destroy')->whereNumber('id');
        Route::get('delivery-notes', [DeliveryNoteController::class, 'index'])->name('dns.index');
        Route::get('delivery-notes/{id}', [DeliveryNoteController::class, 'show'])->name('dns.show')->whereNumber('id');
        Route::delete('delivery-notes/{id}', [DeliveryNoteController::class, 'destroy'])->name('dns.destroy')->whereNumber('id');

        // accounting
        Route::get('journal', [JournalController::class, 'index'])->name('journal.index');
        $crud('accounts', AccountController::class, 'accounts');
        Route::get('accounts/{id}/statement', [AccountController::class, 'statement'])->name('accounts.statement')->whereNumber('id');
        Route::get('chart-of-accounts', [ChartController::class, 'index'])->name('chart.index');
        Route::get('treasury', [\App\Http\Controllers\TreasuryController::class, 'index'])->name('treasury.index');
        $crud('expense-categories', ExpenseCategoryController::class, 'expense-categories');
        $paper('expenses', ExpenseController::class, 'expenses');
        $paper('liabilities', LiabilityController::class, 'liabilities');
        $paper('assets', FixedAssetController::class, 'assets');
        $paper('depreciation', DepreciationController::class, 'depreciation');

        // reports
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/trial-balance', [ReportController::class, 'trial'])->name('reports.trial');
        Route::get('reports/{report}', [ReportController::class, 'show'])->name('reports.show')->where('report', '[a-z-]+');

        // capital
        $crud('shareholders', ShareholderController::class, 'shareholders');
        $paper('capital', CapitalController::class, 'capital');
        $paper('funding', BranchFundingController::class, 'funding');
        $paper('distributions', DistributionController::class, 'distributions');

        // people
        $crud('designations', DesignationController::class, 'designations');
        $crud('employees', EmployeeController::class, 'employees');
        $crud('attendance', AttendanceController::class, 'attendance');
        $crud('leaves', LeaveController::class, 'leaves');
        $paper('payroll', PayrollController::class, 'payroll');
        Route::get('payroll/{id}', [PayrollController::class, 'show'])->name('payroll.show')->whereNumber('id');
        Route::get('payslips', [PayrollController::class, 'payslips'])->name('payslips.index');
        Route::get('payslips/{id}', [PayrollController::class, 'payslips'])->name('payslips.show')->whereNumber('id');
        Route::get('company-licence', [\App\Http\Controllers\SettingsController::class, 'licence'])->name('settings.licence');

        // setup
        $crud('ports', PortController::class, 'ports');
        $crud('routes', RouteController::class, 'routes');
        $crud('parties', PartyController::class, 'parties');

        // administration
        $crud('currencies', CurrencyController::class, 'currencies');
        $crud('branches', BranchController::class, 'branches');
        $crud('users', UserController::class, 'users');

        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('roles/{id}/edit', [RoleController::class, 'edit'])->name('roles.edit')->whereNumber('id');
        Route::put('roles/{id}', [RoleController::class, 'update'])->name('roles.update')->whereNumber('id');
        Route::delete('roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy')->whereNumber('id');
        Route::get('permissions', [RoleController::class, 'permissions'])->name('permissions.index');

        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

        Route::get('closing', [ClosingController::class, 'index'])->name('closing.index');
        Route::post('closing', [ClosingController::class, 'store'])->name('closing.store');

        Route::get('audit', [AuditController::class, 'index'])->name('audit.index');
    });
});
