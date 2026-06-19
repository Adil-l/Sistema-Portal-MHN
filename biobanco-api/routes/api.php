<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FreezerController;
use App\Http\Controllers\ContainerController;
use App\Http\Controllers\SampleController;
use App\Http\Controllers\ProcessingController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProblemReportController;
use App\Http\Controllers\ContractTermController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\WebsiteSettingController;
use App\Http\Controllers\Website\SampleController   as WebSampleController;
use App\Http\Controllers\Website\NewsController     as WebNewsController;
use App\Http\Controllers\Website\GalleryController  as WebGalleryController;
use App\Http\Controllers\Website\ArticleController  as WebArticleController;
use App\Http\Controllers\Website\InboxController    as WebInboxController;
use App\Http\Controllers\Website\PublicPortalController;

Route::post('/login', [AuthController::class, 'login']);

Route::prefix('portal')->group(function () {
    Route::get('/home', [PublicPortalController::class, 'home']);
    Route::get('/news', [PublicPortalController::class, 'news']);
    Route::get('/news/{news}', [PublicPortalController::class, 'newsShow']);
    Route::get('/articles', [PublicPortalController::class, 'articles']);
    Route::get('/articles/{article}', [PublicPortalController::class, 'articleShow']);
    Route::get('/gallery', [App\Http\Controllers\Website\GalleryController::class, 'index']);
    Route::get('/samples', [PublicPortalController::class, 'samples']);
    Route::post('/contact', [PublicPortalController::class, 'contact'])->middleware('throttle:8,1');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::get('/list-active-freezers', [FreezerController::class, 'listActive']);
    Route::get('/list-active-containers', [ContainerController::class, 'listActive']);

    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])
        ->middleware('permission:dashboard.view');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware('permission:reports.view');
    Route::get('/reports/{resource}/export', [ReportController::class, 'export'])
        ->middleware('permission:reports.view');

    Route::group(['middleware' => ['permission:users.manage']], function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{user}', [UserController::class, 'show']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::patch('/users/{user}/password', [UserController::class, 'resetPassword']);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus']);
    });

    Route::get('/samples', [SampleController::class, 'index'])
        ->middleware('permission:samples.view');
    Route::post('/samples', [SampleController::class, 'store'])
        ->middleware('permission:samples.create');
    Route::get('/samples/{sample}', [SampleController::class, 'show'])
        ->middleware('permission:samples.view');
    Route::put('/samples/{sample}', [SampleController::class, 'update'])
        ->middleware('permission:samples.edit');
    Route::delete('/samples/{sample}', [SampleController::class, 'destroy'])
        ->middleware('permission:samples.delete');

    Route::get('/freezers', [FreezerController::class, 'index'])
        ->middleware('permission:freezers.view');
    Route::get('/freezers/{freezer}', [FreezerController::class, 'show'])
        ->middleware('permission:freezers.view');

    Route::group(['middleware' => ['permission:freezers.manage']], function () {
        Route::post('/freezers', [FreezerController::class, 'store']);
        Route::put('/freezers/{freezer}', [FreezerController::class, 'update']);
        Route::delete('/freezers/{freezer}', [FreezerController::class, 'destroy']);
        Route::patch('/freezers/{freezer}/toggle-status', [FreezerController::class, 'toggleStatus']);
        Route::post('/freezers/{freezer}/generate', [FreezerController::class, 'generateContainers']);

        Route::get('/containers', [ContainerController::class, 'index']);
        Route::post('/containers', [ContainerController::class, 'store']);
        Route::put('/containers/{container}', [ContainerController::class, 'update']);
        Route::delete('/containers/{container}', [ContainerController::class, 'destroy']);
    });

    Route::get('/processings', [ProcessingController::class, 'index'])
        ->middleware('permission:processing.view');
    Route::get('/processings/stats', [ProcessingController::class, 'getStats'])
        ->middleware('permission:processing.view');
    Route::post('/processings', [ProcessingController::class, 'store'])
        ->middleware('permission:processing.create');
    Route::get('/processings/{processing}', [ProcessingController::class, 'show'])
        ->middleware('permission:processing.view');
    Route::put('/processings/{processing}', [ProcessingController::class, 'update'])
        ->middleware('permission:processing.create');

    Route::get('/equipment', [EquipmentController::class, 'index'])
        ->middleware('permission:equipment.view');

    Route::group(['middleware' => ['permission:equipment.manage']], function () {
        Route::post('/equipment', [EquipmentController::class, 'store']);
        Route::put('/equipment/{equipment}', [EquipmentController::class, 'update']);
        Route::delete('/equipment/{equipment}', [EquipmentController::class, 'destroy']);
    });

    Route::get('/search', [SearchController::class, 'globalSearch'])
        ->middleware('permission:samples.view');

    Route::get('/problems', [ProblemReportController::class, 'index'])
        ->middleware('permission:problems.view');
    Route::post('/problems', [ProblemReportController::class, 'store'])
        ->middleware('permission:problems.create');
    Route::patch('/problems/{problem}/status', [ProblemReportController::class, 'updateStatus'])
        ->middleware('permission:problems.manage');

    // ── CONTRATOS / TERMOS ──────────────────────────────────────────
    Route::get('/contracts', [ContractTermController::class, 'index'])
        ->middleware('permission:contracts.view');
    Route::get('/contracts/{contract}/download', [ContractTermController::class, 'download'])
        ->middleware('permission:contracts.view');
    Route::post('/contracts', [ContractTermController::class, 'store'])
        ->middleware('permission:contracts.manage');
    Route::put('/contracts/{contract}', [ContractTermController::class, 'update'])
        ->middleware('permission:contracts.manage');
    Route::delete('/contracts/{contract}', [ContractTermController::class, 'destroy'])
        ->middleware('permission:contracts.manage');

    // ── EMPRÉSTIMOS ─────────────────────────────────────────────────
    Route::get('/loans', [LoanController::class, 'index'])
        ->middleware('permission:contracts.view');
    Route::post('/loans', [LoanController::class, 'store'])
        ->middleware('permission:contracts.manage');
    Route::get('/loans/{loan}', [LoanController::class, 'show'])
        ->middleware('permission:contracts.view');
    Route::put('/loans/{loan}', [LoanController::class, 'update'])
        ->middleware('permission:contracts.manage');
    Route::delete('/loans/{loan}', [LoanController::class, 'destroy'])
        ->middleware('permission:contracts.manage');
    Route::post('/loans/{loan}/return', [LoanController::class, 'registerReturn'])
        ->middleware('permission:contracts.manage');
    Route::get('/loans/{loan}/download', [LoanController::class, 'download'])
        ->middleware('permission:contracts.view');
    Route::post('/loans/{loan}/notify', [LoanController::class, 'notify'])
        ->middleware('permission:contracts.manage');

    // ── DOAÇÕES ─────────────────────────────────────────────────────
    Route::get('/donations', [DonationController::class, 'index'])
        ->middleware('permission:contracts.view');
    Route::post('/donations', [DonationController::class, 'store'])
        ->middleware('permission:contracts.manage');
    Route::get('/donations/{donation}', [DonationController::class, 'show'])
        ->middleware('permission:contracts.view');
    Route::put('/donations/{donation}', [DonationController::class, 'update'])
        ->middleware('permission:contracts.manage');
    Route::delete('/donations/{donation}', [DonationController::class, 'destroy'])
        ->middleware('permission:contracts.manage');
    Route::get('/donations/{donation}/download', [DonationController::class, 'download'])
        ->middleware('permission:contracts.view');

    // ── CONFIGURAÇÕES ─────────────────────────────────────────────
    Route::get('/settings/{key}', [WebsiteSettingController::class, 'getSettings']);
    Route::post('/settings/{key}', [WebsiteSettingController::class, 'updateSettings']);

    // ── PORTAL WEBSITE ─────────────────────────────────────────────
    Route::prefix('website')->middleware('permission:website.view')->group(function () {
        Route::get('samples', [WebSampleController::class, 'index']);
        Route::get('news', [WebNewsController::class, 'index']);
        Route::get('news/{news}', [WebNewsController::class, 'show']);
        Route::get('gallery', [WebGalleryController::class, 'index']);
        Route::get('articles', [WebArticleController::class, 'index']);
        Route::get('articles/{article}', [WebArticleController::class, 'show']);

        Route::middleware('permission:website.manage')->group(function () {
            Route::post('samples/{sample}/publish', [WebSampleController::class, 'publish']);
            Route::post('samples/{sample}/private', [WebSampleController::class, 'makePrivate']);
            Route::put('samples/{sample}/visibility', [App\Http\Controllers\SampleVisibilityController::class, 'updateVisibility']);
            Route::post('samples/{sample}/image', [WebSampleController::class, 'uploadImage']);

            Route::post('news', [WebNewsController::class, 'store']);
            Route::put('news/{news}', [WebNewsController::class, 'update']);
            Route::delete('news/{news}', [WebNewsController::class, 'destroy']);

            Route::post('gallery', [WebGalleryController::class, 'store']);
            Route::put('gallery/{gallery}', [WebGalleryController::class, 'update']);
            Route::delete('gallery/{gallery}', [WebGalleryController::class, 'destroy']);
            Route::post('gallery/reorder', [WebGalleryController::class, 'reorder']);

            Route::post('articles', [WebArticleController::class, 'store']);
            Route::put('articles/{article}', [WebArticleController::class, 'update']);
            Route::delete('articles/{article}', [WebArticleController::class, 'destroy']);
            Route::post('articles/{article}/toggle', [WebArticleController::class, 'toggleVisibility']);
        });

        Route::middleware('permission:website.inbox.manage')->group(function () {
            Route::get('inbox/agendamentos', [WebInboxController::class, 'agendamentos']);
            Route::get('inbox/pedidos', [WebInboxController::class, 'pedidos']);
            Route::get('inbox/amostras', [WebInboxController::class, 'amostras']);
            Route::get('inbox/{contact}', [WebInboxController::class, 'show']);
            Route::post('inbox/{contact}/read', [WebInboxController::class, 'markAsRead']);
            Route::post('inbox/{contact}/reply', [WebInboxController::class, 'reply']);
            Route::post('inbox/{contact}/restore', [WebInboxController::class, 'restore']);
            Route::delete('inbox/{contact}', [WebInboxController::class, 'destroy']);
        });
    });
});