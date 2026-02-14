<?php

use App\Http\Controllers\Building\BuildingController;
use App\Http\Controllers\Building\BuildingSettingController;
use App\Http\Controllers\Floor\FloorController;
use App\Http\Controllers\Block\BlockController;

use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MemberAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\Properties\CategoryController;
use App\Http\Controllers\Finance\InvoiceController;
use App\Http\Controllers\Properties\ItemController;
use App\Http\Controllers\Properties\ProductGroupController;
use App\Http\Controllers\Properties\StoreLocationController;
use App\Http\Controllers\Properties\SuppliersController;
use App\Http\Controllers\Properties\UnitOfMeasureController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController; 
use App\Http\Controllers\Tenant\TenantController; 
use App\Http\Controllers\HR\EmployeeController; 
use App\Http\Controllers\Rental\RentalController;
use App\Http\Controllers\Tenant\TenantAttachementsController;
use App\Http\Controllers\HR\EmployeeAttachementsController;
use App\Http\Controllers\Rental\RentalAttachmentsController;
use App\Http\Controllers\UtilityController;
use App\Http\Controllers\Maintenance\MaintenanceRequestController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Properties\ReportController;
use App\Http\Controllers\Properties\StoreIssueController;
use App\Models\Procurement\ProductGroup;
use App\Models\Properties\Category;

// Permission routes
Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
Route::get('/permissions/{id}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
Route::put('/permissions/{id}', [PermissionController::class, 'update'])->name('permissions.update');
Route::delete('/permissions/{id}', [PermissionController::class, 'destroy'])->name('permissions.destroy');

// Role routes
Route::resource('roles', RoleController::class); 

// Route for the welcome page
Route::get('/', function () {
    return view('welcome');
});

// Route for the landing page
Route::get('/landing', function () {
    return view('landing');
});

// Authentication routes
Auth::routes();

Route::resource('users', UserController::class);
Route::post( 'users-store', [UserController::class,'store'])->name('store-users');
// Home route
Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');


Route::get('/login', [MemberAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [MemberAuthController::class, 'login']); 
Route::get('/logout', [MemberAuthController::class, 'logout'])->name('logout');
Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
Route::resource('permissions', PermissionController::class);
Route::resource('users', UserController::class);

//Password routes

Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');




//uitilities



// Building Route GROUP
Route::group(['middleware' => 'auth'], function () {

Route::resource('buildings',BuildingController::class);
Route::get('/api/buildings', [BuildingController::class, 'autocomplete']);

Route::resource('blocks',BlockController::class);
Route::resource('floor',FloorController::class);
Route::resource('rentals', RentalController::class);
Route::resource('building-settings', BuildingSettingController::class);
Route::get('building-settings/floors/{buildingId}', [BuildingSettingController::class, 'getFloorsByBuilding']);
Route::get('/get-floors/{buildingId}', [BuildingSettingController::class, 'getFloorsByBuilding']);

Route::get('/get-floors/{buildingId}', [RentalController::class, 'getFloorsByBuilding']);
Route::get('/get-blocks/{floorId}', [RentalController::class, 'getBlocksByFloor']);

});



//tenant route group

Route::group(['middleware' => 'auth'], function () {

Route::resource('tenant-attachements', TenantAttachementsController::class);
//Tenants
Route::get('/tenants', [TenantController::class, 'index'])->name('tenants.index');
Route::get('/tenants/create', [TenantController::class, 'create'])->name('tenants.create');
Route::post('/tenants', [TenantController::class, 'store'])->name('tenants.store');
Route::get('/tenants/{id}/edit', [TenantController::class, 'edit'])->name('tenants.edit');
Route::put('/tenants/{id}', [TenantController::class, 'update'])->name('tenants.update');
Route::resource('tenants', TenantController::class);
Route::get('/tenants/{id}', [TenantController::class, 'show'])->name('tenants.show');
Route::get('/tenant/ledger', [App\Http\Controllers\Tenant\Reports\TenantLedgerEntryController::class, 'index'])->name('tenant.ledger.index');
Route::get('/tenant/ledger/autocomplete', [App\Http\Controllers\Tenant\Reports\TenantLedgerEntryController::class, 'autocomplete'])->name('tenant.ledger.autocomplete');
Route::get('/tenant-ledger/export', [App\Http\Controllers\Tenant\Reports\TenantLedgerEntryController::class, 'export'])->name('tenant-ledger.export');

});



// Properties Route GROUP

Route::group(['middleware' => 'auth'], function () {
Route::get('purchase/items', [App\Http\Controllers\Properties\PurchaseController::class, 'getItems'])->name('purchase.items'); 
Route::get('purchase/{id}/items', [App\Http\Controllers\Properties\PurchaseController::class, 'getItems'])->name('purchase.items'); 
Route::resource('suppliers',SuppliersController::class);
Route::resource('unitofmeasure', UnitOfMeasureController::class);
Route::resource('locations', StoreLocationController::class);
Route::resource('categories', CategoryController::class);
Route::resource('product-groups', ProductGroupController::class);
Route::resource('item', ItemController::class);
Route::post('item/import', 'App\Http\Controllers\Properties\ItemController@import')->name('item.import');
Route::get('item-auto-complete', [App\Http\Controllers\Properties\ItemController::class, 'getAutocompleteResults'])->name('item-auto-complete');
Route::resource('purchase', App\Http\Controllers\Properties\PurchaseController::class);
Route::get('purchase-auto-complete', [App\Http\Controllers\Properties\PurchaseController::class, 'getAutocompleteResults'])->name('purchase-auto-complete');
Route::get('generatePurchase-PDF/{id}', [App\Http\Controllers\Properties\PurchaseController::class, 'generatePurchasePDF'])->name('generatePurchase-PDF');
Route::resource('receive', App\Http\Controllers\Properties\PurchaseReceiveController::class);
Route::get('/grn-list/{id}', [App\Http\Controllers\Properties\ReportController::class, 'grnlist'])->name('grn-list');
Route::get('/grn-delete/{id}', [App\Http\Controllers\Properties\PurchaseReceiveController::class, 'deletegrn'])->name('delete-grn');
Route::get('store-issue/items', [App\Http\Controllers\Properties\StoreIssueController::class, 'getItems'])->name('store-issue.items'); 
Route::get('store-issue/{id}/items', [App\Http\Controllers\Properties\StoreIssueController::class, 'getItems'])->name('store-issue.items'); 
Route::get('siv-create/items', [App\Http\Controllers\Properties\StoreIssueController::class, 'getItems'])->name('siv-create.items'); 
Route::resource('store-issue',StoreIssueController::class);
Route::get('siv-create/{id?}',[StoreIssueController::class,'createForMaintainers'])->name('siv-create');
Route::post('siv-approve/{id}',[StoreIssueController::class,'approve'])->name('siv-approve');

Route::get('bincard',[ReportController::class,'bincardReport'])->name('bincard');
});
Route::get('/item-ledger', [App\Http\Controllers\Properties\Reports\ItemLedgerController::class, 'index'])->name('item-ledger.index');
Route::get('/item-ledger/autocomplete', [App\Http\Controllers\Properties\Reports\ItemLedgerController::class, 'autocomplete'])->name('item-ledger.autocomplete');
Route::get('item-ledger/export', [App\Http\Controllers\Properties\Reports\ItemLedgerController::class, 'export'])->name('item-ledger.export');
Route::get('purchase_requests/items', [App\Http\Controllers\Properties\PurchaseRequestController::class, 'getItems'])->name('purchase_requests.items');
Route::get('purchase_requests/{id}/items', [App\Http\Controllers\Properties\PurchaseRequestController::class, 'getItems'])->name('purchase_requests.items');
Route::get('purchase-requests', [App\Http\Controllers\Properties\PurchaseRequestController::class, 'index'])->name('purchase-requests.index');


Route::get('grn-report', [App\Http\Controllers\Properties\Reports\GrnController::class, 'index'])->name('grn-report.index');
Route::get('/grn/print/{grnNumber}', [App\Http\Controllers\Properties\Reports\GrnController::class, 'print'])->name('grn.print');
Route::get('/grn/{grnNumber}', [App\Http\Controllers\Properties\Reports\GrnController::class, 'show'])->name('grn.show');
Route::get('purchase-report', [App\Http\Controllers\Properties\Reports\PurchaseReportController::class, 'index'])->name('purchase-report.index');
Route::get('/purchase/report/print', [App\Http\Controllers\Properties\Reports\PurchaseReportController::class, 'print'])->name('purchase.report.print');
Route::get('/suppliers/autocomplete', [SuppliersController::class, 'autocomplete'])->name('suppliers.autocomplete');

Route::resource('purchase_requests', App\Http\Controllers\Properties\PurchaseRequestController::class);
Route::get('purchase_requests/{id}/makeOrder', [App\Http\Controllers\Properties\PurchaseRequestController::class, 'makeOrder'])->name('purchase_requests.makeOrder');
Route::get('/purchase-requests/{id}/approve', [App\Http\Controllers\Properties\PurchaseRequestController::class, 'approve'])->name('purchase_requests.approve');
Route::get('/purchase-requests/{id}/reject', [App\Http\Controllers\Properties\PurchaseRequestController::class, 'reject'])->name('purchase_requests.reject');
Route::post('/purchase_requests/{id}/ownerApprove', [App\Http\Controllers\Properties\PurchaseRequestController::class, 'ownerApprove'])->name('purchase_requests.ownerApprove');
Route::get('/purchase/{id}/approve', [App\Http\Controllers\Properties\PurchaseController::class, 'approve'])->name('purchase.approve');


Route::group(['middleware' => 'auth'], function () {
    Route::resource('activitylog', App\Http\Controllers\ActivityLogController::class);
    Route::get('datesearch', 'App\Http\Controllers\ActivityLogController@datesearch')->name('datesearch');
    Route::get('login-activity', 'App\Http\Controllers\UserController@LoginActivity')->name('login-activity');
});


        





// Finance route GROUP

Route::group(['middleware' => 'auth'], function () {
    Route::resource('accountingperiod', App\Http\Controllers\Finance\AccountingPeriodController::class);
    Route::get('holiday-create/{id}', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'createHoliday'])->name('holiday-create');
    Route::post('accountingperiod/createmonth/{id}', 'App\Http\Controllers\Finance\AccountingPeriodController@createmonth')->name('accountingperiod.createmonth');
    Route::post('accountingperiod/createquarter/{id}', 'App\Http\Controllers\Finance\AccountingPeriodController@createquarter')->name('accountingperiod.createquarter');
    
    Route::put('accountingperiod/monthstore/{id}', 'App\Http\Controllers\Finance\AccountingPeriodController@monthstore')->name('accountingperiod.monthstore');
    Route::put('accountingperiod/quarterstore/{id}', 'App\Http\Controllers\Finance\AccountingPeriodController@quarterstore')->name('accountingperiod.quarterstore');
    Route::get('accountingperiod/showmonth/{id}', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'showmonth'])->name('showmonth');
    Route::get('accountingperiod/editmonth/{id}', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'editmonth'])->name('accountingperiod.editmonth');
    Route::put('accountingperiod/destroymonth/{id}', 'App\Http\Controllers\Finance\AccountingPeriodController@destroymonth')->name('accountingperiod.destroymonth');
    Route::get('accountingperiod/editquarter/{id}', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'editquarter'])->name('accountingperiod.editquarter');
    Route::put('accountingperiod/destroyquarter/{id}', 'App\Http\Controllers\Finance\AccountingPeriodController@destroyquarter')->name('accountingperiod.destroyquarter');
    Route::get('holiday-create/{id}', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'createHoliday'])->name('holiday-create');
    Route::post('holiday-store', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'storeHoliday'])->name('holiday-store');
    Route::get('holiday-edit/{id}', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'editHoliday'])->name('holiday-edit');
    Route::post('holiday-update/{id}', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'updateHoliday'])->name('holiday-update');
    Route::delete('holiday-delete/{id}', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'deleteHoliday'])->name('holiday-delete');
    Route::put('accountingperiod/updatemonth/{id}', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'updatemonth'])->name('updatemonth');
    Route::put('accountingperiod/updatequarter/{id}', [App\Http\Controllers\Finance\AccountingPeriodController::class, 'updatequarter'])->name('updatequarter');
    Route::resource('invoice',InvoiceController::class);
    Route::post('generate-invoice',[InvoiceController::class,'generate'])->name('generate-invoice');

Route::get('/income-statement', [App\Http\Controllers\Finance\Reports\IncomeStatementController::class, 'index'])->name('income.statement');
Route::get('maintainance-cost',[\App\Http\Controllers\Finance\ReportController::class, 'maintainanceCost'])->name('maintainance-cost');
Route::get('maintainance-cost-analysis',[\App\Http\Controllers\Finance\ReportController::class, 'maintainanceCostAnalysis'])->name('maintainance-cost-analysis');

});

//maintenance route group
Route::get('maintenance_requests/autocomplete', [MaintenanceRequestController::class, 'autocomplete'])->name('maintenance_requests.autocomplete');

Route::resource('maintenance_requests', MaintenanceRequestController::class);
Route::post('maintenance_requests/{id}/approve', [MaintenanceRequestController::class, 'approve'])->name('maintenance_requests.approve');
Route::post('/maintenance_requests/{id}/complete', [MaintenanceRequestController::class, 'complete'])->name('maintenance_requests.complete');

Route::get('/rentals/{id}', [RentalController::class, 'show'])->name('rental.show');
Route::get('/invoice/{id}', [InvoiceController::class, 'show'])->name('invoice.show');
Route::resource('rental-attachments', RentalAttachmentsController::class);
Route::put('rental-attachments/{rental_attachment}', [RentalAttachmentsController::class, 'update'])->name('rental-attachments.update');
Route::post('invoices/update-paid-amount', [InvoiceController::class, 'updatePaidAmount'])->name('invoices.updatePaidAmount');
Route::post('pay', [PaymentController::class,'initialize'])->name('pay');
Route::post('callback/{reference}', 'App\Http\Controllers\PaymentController@callback')->name('callback');
Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoice.print');




Route::get('/getmonths', [App\Http\Controllers\Properties\ReportController::class, 'getmonths'])->name('get-months');

//Employees route group
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('/employees/{id}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
Route::get('/employees/{id}', [EmployeeController::class, 'show'])->name('employees.show');


// Employee Attachment Routes
Route::post('/attachments', [EmployeeAttachementsController::class, 'store'])->name('attachments.store');
Route::delete('/attachments/{id}', [EmployeeAttachementsController::class, 'destroy'])->name('attachments.destroy');
Route::put('/attachments/{id}', [EmployeeAttachementsController::class, 'update'])->name('attachments.update');

Route::get('/maintenance/dashboard', [HomeController::class, 'maintenanceDashboard'])->name('maintenance.dashboard');
Route::get('/storekeeper/dashboard', [HomeController::class, 'storekeeperDashboard'])->name('storekeeper.dashboard');


//reports
Route::get('/rental/reports', [App\Http\Controllers\Rental\Reports\RentalReportsController::class, 'index'])->name('rental.reports');
Route::get('/api/tenants', [App\Http\Controllers\Rental\Reports\RentalReportsController::class, 'autocomplete'])->name('rental-autocomplete');


//Utility route

Route::resource('utilities', App\Http\Controllers\Utilities\UtilitiesController::class);


Route::resource('/feedback', App\Http\Controllers\HR\FeedbackController::class);
Route::put('statusUpdate/{id}', [App\Http\Controllers\HR\FeedbackController::class, 'statusupdate'])->name('statusUpdate');