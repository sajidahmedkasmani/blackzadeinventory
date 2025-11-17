<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Demo\DemoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Pos\SupplierController;
use App\Http\Controllers\Pos\CustomerController;
use App\Http\Controllers\Pos\UnitController;
use App\Http\Controllers\Pos\CategoryController;
use App\Http\Controllers\Pos\ProductController;
use App\Http\Controllers\Pos\PurchaseController;
use App\Http\Controllers\Pos\DefaultController;
use App\Http\Controllers\Pos\InvoiceController;
use App\Http\Controllers\Pos\StockController;
use Illuminate\Support\Facades\Route;
use App\Models\PaymentDetail;
use App\Models\Customer;
use App\Models\Payment;

Route::get('/', function () {
    return view('welcome');
});

// PAGES ROUTES
Route::controller(DemoController::class)->group(function () {
    Route::get('/about', 'Index')->name('about.page')->middleware('check');
    Route::get('/contact', 'ContactMethod')->name('contact.page');
    Route::get('/front', 'front')->name('front.page');
});

// MIDDLEWARE ROUTE
Route::middleware('auth')->group(function () {

// ADMIN ROUTES
Route::controller(AdminController::class)->group(function () {
    Route::get('/admin/logout', 'destroy')->name('admin.logout');
    Route::get('/admin/profile', 'profile')->name('admin.profile');
    Route::get('/edit/profile', 'editProfile')->name('edit.profile');
    Route::post('/store/profile', 'storeProfile')->name('store.profile');

    Route::get('/change/password', 'changePassword')->name('change.password');
    Route::post('/update/password', 'updatePassword')->name('update.password');
});

// SUPPLIER ROUTES
Route::controller(SupplierController::class)->group(function () {
    Route::get('/supplier/all', 'supplierAll')->name('supplier.all');
    Route::get('/supplier/add', 'supplierAdd')->name('supplier.add');
    Route::post('/supplier/store', 'supplierStore')->name('supplier.store');
    Route::get('/supplier/edit/{id}', 'supplierEdit')->name('supplier.edit');
    Route::post('/supplier/update', 'supplierUpdate')->name('supplier.update');
    Route::get('/supplier/delete/{id}', 'supplierDelete')->name('supplier.delete');
});

// CUSTOMER ROUTES
Route::controller(CustomerController::class)->group(function () {
    Route::get('/customer/all', 'customerAll')->name('customer.all');
    Route::get('/customer/add', 'customerAdd')->name('customer.add');
    Route::post('/customer/store', 'customerStore')->name('customer.store');
    Route::get('/customer/edit/{id}', 'customerEdit')->name('customer.edit');
    Route::post('/customer/update', 'customerUpdate')->name('customer.update');
    Route::get('/customer/delete/{id}', 'customerDelete')->name('customer.delete');

    Route::get('/customer/credit', 'customerCredit')->name('customer.credit');
    Route::get('/customer/credit/print/pdf', 'customerCreditPrintPdf')->name('credit.customer.print.pdf');
    Route::get('/customer/edit/invoice/{invoice_id}', 'customerEditInvoice')->name('customer.edit.invoice');
    Route::post('/customer/update/invoice/{invoice_id}', 'customerUpdateInvoice')->name('customer.update.invoice');
    Route::get('/customer/invoice/details/{invoice_id}', 'customerInvoiceDetails')->name('customer.invoice.details.pdf');

    Route::get('/customer/paid', 'customerPaid')->name('customer.paid');
    Route::get('/customer/paid/print/pdf', 'customerPaidPrintPdf')->name('customer.paid.print.pdf');

    Route::get('/customer/wise/report', 'customerWiseReport')->name('customer.wise.report');
    Route::get('/customer/wise/credit/report', 'customerWiseCreditReport')->name('customer.wise.credit.report');
    Route::get('/customer/wise/paid/report', 'customerWisePaidReport')->name('customer.wise.paid.report');
});

// UNIT ROUTES
Route::controller(UnitController::class)->group(function () {
    Route::get('/unit/all', 'unitAll')->name('unit.all');
    Route::get('/unit/add', 'unitAdd')->name('unit.add');
    Route::post('/unit/store', 'unitStore')->name('unit.store');
    Route::get('/unit/edit/{id}', 'unitEdit')->name('unit.edit');
    Route::post('/unit/update', 'unitUpdate')->name('unit.update');
    Route::get('/unit/delete/{id}', 'unitDelete')->name('unit.delete');
});

// CATEGORY ROUTES
Route::controller(CategoryController::class)->group(function () {
    Route::get('/category/all', 'categoryAll')->name('category.all');
    Route::get('/category/add', 'categoryAdd')->name('category.add');
    Route::post('/category/store', 'categoryStore')->name('category.store');
    Route::get('/category/edit/{id}', 'categoryEdit')->name('category.edit');
    Route::post('/category/update', 'categoryUpdate')->name('category.update');
    Route::get('/category/delete/{id}', 'categoryDelete')->name('category.delete');
});

// PRODUCT ROUTES
Route::controller(ProductController::class)->group(function () {
    Route::get('/product/all', 'productAll')->name('product.all');
    Route::get('/product/add', 'productAdd')->name('product.add');
    Route::post('/product/store', 'productStore')->name('product.store');
    Route::get('/product/edit/{id}', 'productEdit')->name('product.edit');
    Route::post('/product/update', 'productUpdate')->name('product.update');
    Route::get('/product/delete/{id}', 'productDelete')->name('product.delete');
});

// PURCHASE ROUTES
Route::controller(PurchaseController::class)->group(function () {
    Route::get('/purchase/all', 'purchaseAll')->name('purchase.all');
    Route::get('/purchase/add', 'purchaseAdd')->name('purchase.add');
    Route::post('/purchase/store', 'purchaseStore')->name('purchase.store');
    Route::get('/purchase/delete/{id}', 'purchaseDelete')->name('purchase.delete');
    Route::get('/purchase/pending', 'purchasePending')->name('purchase.pending');
    Route::get('/purchase/approve/{id}', 'purchaseApprove')->name('purchase.approve');
    Route::get('/daily/purchase/report', 'dailyPurchaseReport')->name('daily.purchase.report');
    Route::get('/daily/purchase/pdf', 'dailyPurchasePdf')->name('daily.purchase.pdf');
});

// INVOICE ROUTES
Route::controller(InvoiceController::class)->group(function () {
    Route::get('/invoice/all', 'invoiceAll')->name('invoice.all');
    Route::get('/invoice/add', 'invoiceAdd')->name('invoice.add');
    Route::post('/invoice/store', 'invoiceStore')->name('invoice.store');
    Route::get('/invoice/pending/list', 'invoicePendingList')->name('invoice.pending.list');
    Route::get('/invoice/delete/{id}', 'invoiceDelete')->name('invoice.delete');
    
    Route::get('/invoice/approve/{id}', 'invoiceApprove')->name('invoice.approve');
    Route::post('/approval/store/{id}', 'approvalStore')->name('approval.store');
    Route::get('/print/invoice/list', 'printInvoiceList')->name('print.invoice.list');
    Route::get('/print/invoice/{id}', 'printInvoice')->name('print.invoice');
    Route::get('/daily/invoice/report', 'dailyInvoiceReport')->name('daily.invoice.report');
    Route::get('/daily/invoice/pdf', 'dailyInvoicePdf')->name('daily.invoice.pdf');

});

// STOCK ROUTES
Route::controller(StockController::class)->group(function () {
    Route::get('/stock/report', 'stockReport')->name('stock.report');
    Route::get('/stock/report/pdf', 'stockReportPdf')->name('stock.report.pdf');
    Route::get('/stock/supplier/wise', 'stockSupplierWise')->name('stock.supplier.wise');
    Route::get('/supplier/wise/pdf', 'supplierWisePdf')->name('supplier.wise.pdf');
    Route::get('/product/wise/pdf', 'productWisePdf')->name('product.wise.pdf');

});

});
// END MIDDLEWARE

// DEFAULT ROUTES
Route::controller(DefaultController::class)->group(function () {
    Route::get('/get-category', 'getCategory')->name('get.category');
    Route::get('/get-product', 'getProduct')->name('get.product');
    Route::get('/get-stock', 'getStock')->name('check.product.stock');
});



Route::get('/dashboard', function () {
    $transactions = PaymentDetail::all();
    $customers = Payment::all();

    return view('admin.index',compact('customers'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
