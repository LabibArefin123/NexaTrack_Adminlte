<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\SidebarPermissionController;
use App\Http\Controllers\SystemUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DataTableController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PipelineController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes([
    'register' => false, // disables register
]);


Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/user_profile', [ProfileController::class, 'user_profile'])->name('profile');
    Route::get('/user_profile_edit', [ProfileController::class, 'user_profile_edit'])->name('user_profile_edit');
    Route::put('/user_profile_update', [ProfileController::class, 'user_profile_update'])->name('user_profile_update');
    Route::put('/user_password_update', [ProfileController::class, 'updatePassword'])->name('user_password_update');
    Route::middleware('check_permission')->group(function () {
        // Role & Permission & User

        Route::resource('users', UserController::class);

        //Organization
        Route::resource('organizations', OrganizationController::class);

        //Customer
        Route::get('customers/filter', [CustomerController::class, 'filter'])->name('customers.filter');
        Route::get('customers/export/pdf', [CustomerController::class, 'exportPdf'])->name('customers.export.pdf');
        Route::get('customers/export/excel', [CustomerController::class, 'exportExcel'])->name('customers.export.excel');
        Route::get('/customer-memo/{id}', [CustomerController::class, 'memo'])->name('customer_memos.memo');
        Route::post('/customer-memo-store/{id}', [CustomerController::class, 'memoStore'])->name('customer_memos.memo.store');
        Route::get('/customer-memo-edit/{id}', [CustomerController::class, 'memoEdit'])->name('customer_memos.memo.edit');
        Route::put('/customer-memo-update/{id}', [CustomerController::class, 'memoUpdate'])->name('customer_memos.memo.update');
        Route::delete('/customer-memo-delete/{id}', [CustomerController::class, 'memoDestroy'])->name('customer_memos.memo.destroy');
        Route::post('/customers/delete-selected', [CustomerController::class, 'deleteSelected'])->name('customers.deleteSelected');
        Route::post('/customers/{customer}/mark-read', [CustomerController::class, 'markRead'])->name('customers.markRead');
        Route::resource('customers', CustomerController::class);

        //Plan
        Route::get('plans/filter', [PlanController::class, 'filter'])->name('plans.filter');
        Route::get('plans/export/pdf', [PlanController::class, 'exportPdf'])->name('plans.export.pdf');
        Route::get('plans/export/excel', [PlanController::class, 'exportExcel'])->name('plans.export.excel');
        Route::get('/plan-memo/{id}', [PlanController::class, 'memo'])->name('plan_memos.memo');
        Route::post('/plan-memo-store/{id}', [PlanController::class, 'memoStore'])->name('plan_memos.memo.store');
        Route::get('/plan-memo-edit/{id}', [PlanController::class, 'memoEdit'])->name('plan_memos.memo.edit');
        Route::put('/plan-memo-update/{id}', [PlanController::class, 'memoUpdate'])->name('plan_memos.memo.update');
        Route::delete('/plan-memo-delete/{id}', [PlanController::class, 'memoDestroy'])->name('plan_memos.memo.destroy');
        Route::post('/plans/delete-selected', [PlanController::class, 'deleteSelected'])->name('plans.deleteSelected');
        Route::post('/plans/{customer}/mark-read', [PlanController::class, 'markRead'])->name('plans.markRead');
        Route::resource('plans', PlanController::class);

        //Deal
        Route::resource('deals', DealController::class);

        //Todo
        Route::delete('todos/delete_selected', [TodoController::class, 'deleteSelected'])->name('todos.delete_selected');
        Route::resource('todos', TodoController::class);

        //Lead
        Route::resource('leads', LeadController::class);

        //Pipeline
        Route::resource('pipelines', PipelineController::class);

        //Campaign
        Route::resource('campaigns', CampaignController::class);

        //Setting  Management
        Route::resource('sidebar_permissions', SidebarPermissionController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::resource('system_users', SystemUserController::class);

        // Sidemenu Section
        Route::get('/organization_menu', fn() => abort(403))->name('menu.organization')->middleware(['auth', 'permission:menu.organization']);
        Route::get('/customer_menu', fn() => abort(403))->name('menu.customer')->middleware(['auth', 'permission:menu.customer']);
        Route::get('/plan_menu', fn() => abort(403))->name('menu.plan')->middleware(['auth', 'permission:menu.plan']);
        Route::get('/deal_menu', fn() => abort(403))->name('menu.deal')->middleware(['auth', 'permission:menu.deal']);
        Route::get('/todo_menu', fn() => abort(403))->name('menu.todo')->middleware(['auth', 'permission:menu.todo']);
        Route::get('/lead_menu', fn() => abort(403))->name('menu.lead')->middleware(['auth', 'permission:menu.lead']);
        Route::get('/campaign_menu', fn() => abort(403))->name('menu.campaign')->middleware(['auth', 'permission:menu.campaign']);
        Route::get('/pipeline_menu', fn() => abort(403))->name('menu.pipeline')->middleware(['auth', 'permission:menu.pipeline']);
        Route::get('/setting_menu', fn() => abort(403))->name('menu.setting')->middleware(['auth', 'permission:menu.setting']);
    });
});
