<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HeroBannerController;
use App\Http\Controllers\Api\ContactMessageController;

use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\AdminHeroBannerController;
use App\Http\Controllers\Api\Admin\AdminAboutUsController;
use App\Http\Controllers\Api\Admin\AdminExpertiseController;
use App\Http\Controllers\Api\Admin\AdminSkillController;
use App\Http\Controllers\Api\Admin\AdminProjectsController;
use App\Http\Controllers\Api\Admin\AdminContactController;
use App\Http\Controllers\Api\Admin\AdminContactMessageController;
use App\Http\Controllers\Api\Admin\ForgotPasswordController;
use App\Http\Controllers\Api\Admin\AdminPortfolioImportController;
use App\Http\Controllers\Api\Admin\AdminEmpListController;

// Route::post('/hero-banner', [HeroBannerController::class, 'store']);
Route::get('/portfolio/{emp_id}', [HeroBannerController::class, 'show']);
Route::post('/contact/message', [ContactMessageController::class, 'store']);
// Route::post('/hero-banner/update/{id}', [HeroBannerController::class, 'update']);

Route::get('/test-mail', function () {
    $mailer = new \App\Mailers\CustomMailer();
    return $mailer->sendMail(
        "your_email@gmail.com",
        "SMTP Test",
        "emails.forgot_password_otp",
        ["otp" => "1234"]
    );
});

// Admin Routes
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/admin/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::post('/admin/register', [AuthController::class, 'register']);

// Forgot Password
Route::post('/admin/forgot-password-send-otp', [ForgotPasswordController::class, 'sendOtp']);
Route::post('/admin/forgot-password-verify-otp', [ForgotPasswordController::class, 'verifyOtp']);
Route::post('/admin/forgot-password-reset', [ForgotPasswordController::class, 'resetPassword']);

Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('admin')->group(function () {

        Route::prefix('hero-banners')->group(function () {
            Route::get('/', [AdminHeroBannerController::class, 'index']);       // Get all
            Route::get('/{user_id}', [AdminHeroBannerController::class, 'show']);     // Get single
            Route::post('/', [AdminHeroBannerController::class, 'store']);       // Add new
            Route::post('/{user_id}', [AdminHeroBannerController::class, 'update']);  // Edit (POST or PUT)
            Route::delete('/{id}', [AdminHeroBannerController::class, 'destroy']); // Delete
        });

        Route::prefix('about-us')->group(function () {
            Route::get('/', [AdminAboutUsController::class, 'index']);        // Get all
            Route::get('/{user_id}', [AdminAboutUsController::class, 'show']);     // Show one
            Route::post('/', [AdminAboutUsController::class, 'store']);       // Add new
            Route::post('/{user_id}', [AdminAboutUsController::class, 'update']);  // Update existing
            Route::delete('/{id}', [AdminAboutUsController::class, 'destroy']); // Delete
        });

        Route::prefix('expertise')->group(function () {
            Route::get('/', [AdminExpertiseController::class, 'index']);         // Get all
            Route::get('/{user_id}', [AdminExpertiseController::class, 'show']);      // Get single
            Route::post('/', [AdminExpertiseController::class, 'store']);        // Add
            Route::post('/update/{user_id}', [AdminExpertiseController::class, 'update']);  // Update
            Route::delete('/{id}', [AdminExpertiseController::class, 'destroy']);      // Delete
        });

        Route::prefix('my-skills')->group(function () {
            Route::get('/', [AdminSkillController::class, 'index']);
            Route::get('/{user_id}', [AdminSkillController::class, 'show']);
            Route::post('/', [AdminSkillController::class, 'store']);
            Route::post('/update/{user_id}', [AdminSkillController::class, 'update']);
            Route::delete('/{id}', [AdminSkillController::class, 'destroy']);
        });

        Route::prefix('projects')->group(function () {
            Route::get('/', [AdminProjectsController::class, 'index']);
            Route::get('/{user_id}', [AdminProjectsController::class, 'show']);
            Route::post('/', [AdminProjectsController::class, 'store']);
            Route::post('/update/{user_id}', [AdminProjectsController::class, 'update']);
            Route::delete('/{id}', [AdminProjectsController::class, 'destroy']);
        });
 
        Route::prefix('contact-sections')->group(function () {
            Route::get('/', [AdminContactController::class, 'index']); // Get all
            Route::get('/{user_id}', [AdminContactController::class, 'show']); // Get single
            Route::post('/', [AdminContactController::class, 'store']); // Add
            Route::post('/{user_id}', [AdminContactController::class, 'update']); // Update
            Route::delete('/{id}', [AdminContactController::class, 'destroy']); // Delete
        });

        Route::prefix('contact-messages')->group(function () {
            Route::get('/', [AdminContactMessageController::class, 'index']); // Get all
            Route::get('/unread/{id}', [AdminContactMessageController::class, 'unread']); // Get all
        });

        Route::prefix('employees')->group(function () {
            Route::get('/', [AdminEmpListController::class, 'index']);
        });

        // import file
        Route::post('/import-portfolio', [AdminPortfolioImportController::class, 'import']);
        // Route::get('/export-template', [AdminPortfolioImportController::class, 'exportTemplate']);

    });
    
});


Route::get('/admin/export-template', [AdminPortfolioImportController::class, 'exportTemplate']);
