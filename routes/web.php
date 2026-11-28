<?php

use App\Http\Controllers\AgentsController;
use App\Http\Controllers\AgentTypesController;
use App\Http\Controllers\ContainerItemsController;
use App\Http\Controllers\ContainersController;
use App\Http\Controllers\CurrenciesController;
use App\Http\Controllers\CustomerCategoriesController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\CustomExpenseController;
use App\Http\Controllers\CustomsController;
use App\Http\Controllers\ExpenseCategoriesController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\LabourerRentController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\OtherExpenseController;
use App\Http\Controllers\ExtraExpenseController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\PortsController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\RoutesController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\TransportExpenseController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\WarehousesController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\SarafController;
use App\Http\Controllers\TransactionsController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\ConsigneeController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\NotifyPartyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Route::get('language/{locale}', [LocalizationCollector::class, 'index']);
Route::post('/locale', LocalizationController::class)->name('locale.change');

Route::get('run-command', function () {
    /* php artisan migrate */
    Artisan::call('optimize');
    exit("Command executed successfully");
});

Route::resource('/', HomeController::class)->middleware(['auth']);

//Customer Routes
Route::resource('customers', CustomersController::class)->middleware(['auth']);
Route::get('debitors', [CustomersController::class, 'debitors'])->name('customers.debitors')->middleware(['auth']);
Route::post('update-customer', [CustomersController::class, 'updateCustomer'])->middleware(['auth']);
Route::get('deleteCustomer/{id}', [CustomersController::class, 'deleteCustomer'])->middleware(['auth']);

//Containers Routes
Route::resource('/containers', ContainersController::class)->middleware(['auth']);
Route::get('/viewcontainer/{id}', [ContainersController::class, 'viewcontainer'])->middleware(['auth']);
Route::post('update-container', [ContainersController::class, 'updateContainer'])->middleware(['auth']);
Route::get('deleteContainer/{id}', [ContainersController::class, 'deleteContainer'])->middleware(['auth']);
Route::get('/load-container/{id}', [ContainersController::class, 'load'])->middleware(['auth']);
Route::post('/store-container', [ContainerItemsController::class, 'store'])->name('store-container')->middleware(['auth']);
Route::post('/containers/{container}/update-status', [ContainersController::class, 'updateStatus'])->name('containers.update-status');
Route::post('/containers/{container}/update-payment-status', [ContainersController::class, 'updatePaymentStatus'])->name('containers.update-payment-status');


Route::resource('customer-categories', CustomerCategoriesController::class)->middleware(['auth']);
Route::get('/view-customer/{id}', [CustomersController::class, 'view'])->middleware(['auth']);
Route::get('/get-customers', [CustomersController::class, 'getCustomers'])->middleware(['auth']);
Route::get('/viewcustomer/{id}', [CustomersController::class, 'viewcustomer'])->middleware(['auth']);
Route::get('/printDebitorsReportExcel', [CustomersController::class, 'printDebitorsReportExcel'])->middleware(['auth']);
Route::get('/printCustomerReport/{id}', [CustomersController::class, 'printCustomerReport'])->middleware(['auth']);
Route::get('/printCustomerPaymentReport/{id}', [CustomersController::class, 'printCustomerPaymentReport'])->middleware(['auth']);
Route::get('/print-container-items/{id}', [ContainerItemsController::class, 'printItemsReport'])->middleware(['auth']);


Route::resource('/payments', PaymentsController::class)->middleware(['role:admin']);
Route::get('/viewPayment/{id}', [PaymentsController::class, 'viewPayment'])->name('view-payment')->middleware(['auth']);
Route::post('update-payment', [PaymentsController::class, 'updatePayment'])->middleware(['auth']);
Route::delete('/deletePayment/{id}', [PaymentsController::class, 'destroy'])->name('payments.destroy');
// Route::get('/customer-hawala/{id}', [HawalaController::class, 'customersHawala'])->middleware(['auth']);
Route::resource('/containers-tracking', TrackingController::class)->middleware(['auth']);
Route::post('update-tracking', [ContainersController::class, 'updateTracking'])->middleware(['auth']);
Route::get('/print-payment/{id}', [PaymentsController::class, 'printPayment'])->middleware(['auth']);


Route::resource('/agents', AgentsController::class)->middleware(['auth']);
// Route::resource('/saraf', SarafController::class)->middleware(['auth']);
Route::resource('/routes', RoutesController::class)->middleware(['auth']);
Route::post('storeRoute', [RoutesController::class, 'store'])->middleware(['auth']);
Route::resource('/warehouse', WarehousesController::class)->middleware(['auth']);
Route::get('/warehouse-payment/{id}', [WarehousesController::class, 'show'])->middleware(['auth']);
Route::get('/view-expense/{id}', [ExpenseController::class, 'viewExpense'])->middleware(['auth']);
Route::resource('/expense', ExpenseController::class)->middleware(['auth']);
Route::resource('/labourer-rent', LabourerRentController::class)->middleware(['auth']);


Route::resource('/users', UsersController::class)->middleware(['auth']);
Route::post('/change-password', [UsersController::class, 'changePassword'])->name('change-password');
Route::resource('/customs', CustomsController::class)->middleware(['auth']);
Route::resource('/roles', RolesController::class)->middleware(['auth']);
Route::resource('/master', MasterController::class)->middleware(['auth']);
Route::resource('/settings', SettingsController::class)->middleware(['auth']);


Route::get('/containers-report', [ReportsController::class, 'ContainersReport'])->middleware(['auth']);
Route::get('/payments-report', [ReportsController::class, 'PaymentsReport'])->middleware(['auth']);
Route::get('/customers-report', [ReportsController::class, 'CustomersReport'])->middleware(['auth']);
Route::get('/agents-report', [ReportsController::class, 'AgentsReport'])->middleware(['auth']);
Route::get('/warehouse-report', [ReportsController::class, 'WarehouseReport'])->middleware(['auth']);
Route::get('/expense-report', [ReportsController::class, 'ExpenseReport'])->middleware(['auth']);

Route::get('/autocompleteSearch', [ContainersController::class, 'autocompleteSearch'])->middleware(['auth']);
Route::get('/sealContainer/{id}', [ContainersController::class, 'sealContainer'])->middleware(['auth']);
Route::get('/unloadContainer/{id}', [ContainersController::class, 'unloadContainer'])->middleware(['auth']);

Route::get('/printList/{id}', [ContainersController::class, 'printList'])->middleware(['auth']);
Route::get('/downloadPackingList/{id}', [ContainersController::class, 'downloadPackingList'])->middleware(['auth']);
Route::get('/downloadInvoice/{id}', [ContainersController::class, 'downloadInvoice'])->middleware(['auth']);
Route::resource('/container-items', ContainerItemsController::class)->middleware(['auth']);
Route::delete('delete-item/{id}', [ContainerItemsController::class, 'destroy'])->middleware(['auth']);
Route::post('update-container-items', [ContainerItemsController::class, 'updateItems'])->middleware(['auth']);
Route::post('update-warehouse-items', [WarehousesController::class, 'updateItems'])->middleware(['auth']);
Route::post('item_store', [WarehousesController::class, 'itemStore'])->middleware(['auth']);
Route::post('move-item', [WarehousesController::class, 'moveItem'])->middleware(['auth']);
Route::get('load-warehouse-item', [WarehousesController::class, 'itemLoad'])->middleware(['auth']);
Route::get('/autocomplete-search', [WarehousesController::class, 'autoComplete'])->middleware(['auth']);

Route::get('/view-item/{id}', [ContainerItemsController::class, 'viewitem'])->middleware(['auth']);
Route::get('/edit-tracking/{id}', [TrackingController::class, 'edit'])->middleware(['auth']);
Route::get('/view-agent/{id}', [AgentsController::class, 'view'])->middleware(['auth']);
// Route::get('/view-saraf/{id}', [SarafController::class, 'view'])->middleware(['auth']);
Route::get('delete-tracking/{id}', [TrackingController::class, 'deleteTracking'])->middleware(['auth']);

Route::get('/approveAll/{id}', [ContainerItemsController::class, 'approveAll'])->middleware(['auth']);




//Container Expense
Route::resource('/journal', JournalController::class)->middleware(['auth']);
Route::resource('/custom', CustomExpenseController::class)->middleware(['auth']);
Route::get('/custom-expense/{id}', [CustomExpenseController::class, 'index'])->middleware(['auth']);

Route::resource('/transport', TransportExpenseController::class)->middleware(['auth']);
Route::get('/transport-expense/{id}', [TransportExpenseController::class, 'index'])->middleware(['auth']);

Route::resource('/other', OtherExpenseController::class)->middleware(['auth']);
Route::get('/other-expense/{id}', [OtherExpenseController::class, 'index'])->middleware(['auth']);

//container extra expenses
Route::resource('/extra', ExtraExpenseController::class)->middleware(['auth']);
Route::get('/extra-expense/{id}', [ExtraExpenseController::class, 'index'])->middleware(['auth']);


//Master
Route::resource('/currencies', CurrenciesController::class)->middleware(['auth']);
Route::resource('/consignee', ConsigneeController::class)->middleware(['auth']);
Route::resource('/notify-party', NotifyPartyController::class)->middleware(['auth']);
Route::resource('/ports', PortsController::class)->middleware(['auth']);
Route::resource('/warehouses', WarehousesController::class)->middleware(['auth']);
Route::resource('/expense-categories', ExpenseCategoriesController::class)->middleware(['auth']);
Route::resource('/agent-types', AgentTypesController::class)->middleware(['auth']);

//roznamcha
Route::resource('/roznamcha', JournalController::class)->middleware(['auth']);
Route::resource('/quotations', QuotationController::class)->middleware(['auth']);

//Safe (Main Account)
Route::get('/safe',[HomeController::class, 'getSafe'])->middleware(['auth']);

//Saraf & Transactions
// Route::resource('/saraf',SarafController::class)->middleware(['auth']);
Route::resource('/transaction',TransactionsController::class)->middleware(['auth']);


//ajax
Route::get('/customer-dropdown/{id}', [AjaxController::class, 'customerAjax'])->middleware(['auth']);
Route::get('/agent-dropdown/{id}', [AjaxController::class, 'agentAjax'])->middleware(['auth']);
Route::get('/all-customer-dropdown/{id}', [AjaxController::class, 'allCustomerAjax'])->middleware(['auth']);
Route::get('/safe-dropdown/{id}', [AjaxController::class, 'getSafeAjax'])->middleware(['auth']);
Route::get('/payment-exchange/{id}', [AjaxController::class, 'paymentExchangeAjax'])->middleware(['auth']);
Route::get('/receiving-exchange/{id}', [AjaxController::class, 'receivingExchangeAjax'])->middleware(['auth']);
Route::get('generate-pdf/{id}', [QuotationController::class, 'generatePDF'])->middleware(['auth']);

Route::get('/data-filter', [AjaxController::class, 'filterDate'])->middleware(['auth']);
//Route::post('/data/filter', 'DataController@filter')->name('data.filter');
Route::middleware('auth')->post('/ajaxController', [AjaxController::class, 'filterDate'])->name('ajaxController.filterDate');
require __DIR__.'/auth.php';
