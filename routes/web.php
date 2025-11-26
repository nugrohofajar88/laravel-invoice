<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JasaController;
use App\Http\Controllers\PlatController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;

Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'loginProcess'])->name('loginProcess');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('checkLogin')->group(function () {
    Route::get('offices', function () {
        return redirect('office');
    });

    Route::get('machines', function () {
        return redirect('machine');
    });

    Route::get('customers', function () {
        return redirect('customer');
    });

    Route::get('price_plat', function () {
        return redirect('plat');
    });

    Route::get('price_service', function () {
        return redirect('service');
    });

    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('user', [UserController::class, 'index'])->name('user.index');
    Route::get('user/create', [UserController::class, 'create'])->name('userCreate');
    Route::post('user/create', [UserController::class, 'store'])->name('userStore');
    Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('userEdit');
    Route::post('user/update/{id}', [UserController::class, 'update'])->name('userUpdate');
    Route::post('user/destroy/{id}', [UserController::class, 'destroy'])->name('userDestroy');

    Route::get('office', [OfficeController::class, 'index'])->name('office.index');
    Route::get('office/create', [OfficeController::class, 'create'])->name('officeCreate');
    Route::post('office/create', [OfficeController::class, 'store'])->name('officeStore');
    Route::get('office/edit/{id}', [OfficeController::class, 'edit'])->name('officeEdit');
    Route::post('office/update/{id}', [OfficeController::class, 'update'])->name('officeUpdate');
    Route::post('office/destroy/{id}', [OfficeController::class, 'destroy'])->name('officeDestroy');

    Route::get('sales', [SalesController::class, 'index'])->name('sales.index');
    Route::get('sales/create', [SalesController::class, 'create'])->name('salesCreate');
    Route::post('sales/create', [SalesController::class, 'store'])->name('salesStore');
    Route::get('sales/edit/{id}', [SalesController::class, 'edit'])->name('salesEdit');
    Route::post('sales/update/{id}', [SalesController::class, 'update'])->name('salesUpdate');
    Route::post('sales/destroy/{id}', [SalesController::class, 'destroy'])->name('salesDestroy');

    Route::get('customer', [CustomerController::class, 'index'])->name('customer.index');
    Route::get('customer/create', [CustomerController::class, 'create'])->name('customerCreate');
    Route::post('customer/create', [CustomerController::class, 'store'])->name('customerStore');
    Route::get('customer/edit/{id}', [CustomerController::class, 'edit'])->name('customerEdit');
    Route::post('customer/update/{id}', [CustomerController::class, 'update'])->name('customerUpdate');
    Route::post('customer/destroy/{id}', [CustomerController::class, 'destroy'])->name('customerDestroy');

    Route::get('machine', [MachineController::class, 'index'])->name('machine.index');
    Route::post('machine/store', [MachineController::class, 'store'])->name('machineStore');
    Route::get('machine/edit/', [MachineController::class, 'edit'])->name('machineEdit');
    Route::post('machine/destroy/{id}', [MachineController::class, 'destroy'])->name('machineDestroy');

    Route::get('plat', [PlatController::class, 'index'])->name('plat.index');
    Route::post('plat/create', [PlatController::class, 'store'])->name('platStore');
    Route::get('plat/get_registered_plat', [PlatController::class, 'get_registered_plat'])->name('get_registered_plat');
    Route::post('plat/store', [PlatController::class, 'store'])->name('platStore');
    Route::get('plat/edit/{id}', [PlatController::class, 'edit'])->name('platEdit');
    Route::post('plat/update/{id}', [PlatController::class, 'update'])->name('platUpdate');
    Route::post('plat/destroy/{id}', [PlatController::class, 'destroy'])->name('platDestroy');

    Route::get('service', [JasaController::class, 'index'])->name('service.index');
    Route::get('service/create', [JasaController::class, 'create'])->name('serviceCreate');
    Route::post('service/store', [JasaController::class, 'store'])->name('serviceStore');
    Route::get('service/serviceGeneratePrice', [JasaController::class, 'serviceGeneratePrice'])->name('serviceGeneratePrice');
    Route::post('service/saveCustomSize', [JasaController::class, 'saveCustomSize'])->name('serviceaveCustomSize');
    Route::get('service/edit/{id}', [JasaController::class, 'edit'])->name('serviceEdit');
    Route::post('service/destroy/{id}', [JasaController::class, 'destroy'])->name('serviceDestroy');

    Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('invoices/index', [InvoiceController::class, 'index']);
    Route::get('invoices/get_offices', [InvoiceController::class, 'get_offices'])->name('getOffices');
    Route::get('invoices/get_customers', [InvoiceController::class, 'get_customers'])->name('getCustomers');
    Route::get('invoices/get_invoices', [InvoiceController::class, 'get_invoices'])->name('getInvoices');
    Route::get('invoices/calculate_invoices', [InvoiceController::class, 'calculate_invoices'])->name('calculateInvoices');
    Route::get('invoices/detail', [InvoiceController::class, 'detail'])->name('getInvoiceDetail');

    Route::get('invoices_confirm', function () {
        return redirect('invoices/index?type=confirm');
    });

    Route::get('invoices_requesttoken', function () {
        return redirect('invoices/index?type=requesttoken');
    });

    Route::get('invoices_waitinglist', function () {
        return redirect('invoices/index?type=waitinglist');
    });

    Route::get('invoices_processing', function () {
        return redirect('invoices/index?type=processing');
    });

    Route::get('invoices_done', function () {
        return redirect('invoices/index?type=done');
    });

    Route::get('invoices_cancelled', function () {
        return redirect('invoices/index?type=cancelled');
    });

    Route::get('orders', [OrderController::class, 'create'])->name('ordersCreate');
    Route::get('orders/create', [OrderController::class, 'create'])->name('ordersCreate');
    Route::post('orders/get_customer_rank', [OrderController::class, 'get_customer_rank'])->name('customerGetRank');
    Route::get('orders/get_product_list', [OrderController::class, 'get_product_list'])->name('getProductLists');
    Route::post('orders/add_to_cart', [OrderController::class, 'add_to_cart'])->name('addToCart');
    Route::post('orders/destroy_cart', [OrderController::class, 'destroy_cart'])->name('destroyCart');
    Route::post('orders/update_cart', [OrderController::class, 'update_cart'])->name('updateCart');
    Route::post('orders/checkout_cart', [OrderController::class, 'checkout_cart'])->name('checkoutCart');
    Route::post('orders/payment', [OrderController::class, 'payment'])->name('paymentCart');


});
