<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\EventRegistrationController;
use App\Http\Controllers\Api\NoticeController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\CommitteeController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\PartnerController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\ContactController;

// Health check
Route::get('/health', fn () => response()->json(['success' => true, 'message' => 'Server is healthy!']));

// ── Auth ──────────────────────────────────────────────────────────────────
Route::prefix('v1/auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'getMe'])->middleware('jwt');
    Route::put('/me', [AuthController::class, 'updateMe'])->middleware('jwt');
});

// ── Users (Admin) ─────────────────────────────────────────────────────────
Route::prefix('v1/users')->middleware(['jwt', 'admin:superadmin,admin'])->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::put('/{userId}/approve', [UserController::class, 'approve']);
    Route::put('/{userId}/role', [UserController::class, 'updateRole']);
    Route::delete('/{userId}', [UserController::class, 'destroy']);
});

// ── Members ───────────────────────────────────────────────────────────────
Route::prefix('v1/members')->group(function () {
    Route::get('/', [MemberController::class, 'index']);
    Route::post('/', [MemberController::class, 'store']);

    Route::get('/my/profile', [MemberController::class, 'myProfile'])->middleware('jwt');
    Route::put('/my/profile', [MemberController::class, 'updateMyProfile'])->middleware('jwt');
    Route::get('/my/id-card', [MemberController::class, 'myIdCard'])->middleware('jwt');

    Route::get('/admin/pending', [MemberController::class, 'pending'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::get('/admin/all', [MemberController::class, 'allAdmin'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::put('/{memberId}/approve', [MemberController::class, 'approve'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::delete('/{memberId}', [MemberController::class, 'destroy'])->middleware(['jwt', 'admin:superadmin,admin']);

    Route::get('/{memberId}', [MemberController::class, 'show']);
});

// ── Events ────────────────────────────────────────────────────────────────
Route::prefix('v1/events')->group(function () {
    Route::prefix('/{eventId}/registration')->group(function () {
        Route::post('/register', [EventRegistrationController::class, 'register']);
        Route::get('/registrations', [EventRegistrationController::class, 'getEventRegistrations'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    });

    Route::get('/admin/registrations', [EventRegistrationController::class, 'getAllRegistrations'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::post('/admin/checkin', [EventRegistrationController::class, 'checkin'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::put('/admin/registrations/{registrationId}/payment-status', [EventRegistrationController::class, 'updatePaymentStatus'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);

    Route::get('/my/registrations', [EventRegistrationController::class, 'getMyRegistrations'])->middleware('jwt');

    Route::get('/', [EventController::class, 'index']);
    Route::get('/{eventId}', [EventController::class, 'show']);
    Route::get('/{eventId}/seating', [EventController::class, 'seating'])->middleware('jwt');
    Route::post('/{eventId}/seating/book', [EventController::class, 'bookSeat'])->middleware('jwt');

    Route::post('/', [EventController::class, 'store'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::put('/{eventId}', [EventController::class, 'update'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::delete('/{eventId}', [EventController::class, 'destroy'])->middleware(['jwt', 'admin:superadmin,admin']);
});

// ── Notices ───────────────────────────────────────────────────────────────
Route::prefix('v1/notices')->group(function () {
    Route::get('/', [NoticeController::class, 'index']);
    Route::get('/{noticeId}', [NoticeController::class, 'show']);
    Route::post('/', [NoticeController::class, 'store'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::put('/{noticeId}', [NoticeController::class, 'update'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::delete('/{noticeId}', [NoticeController::class, 'destroy'])->middleware(['jwt', 'admin:superadmin,admin']);
});

// ── Gallery ───────────────────────────────────────────────────────────────
Route::prefix('v1/gallery')->group(function () {
    Route::get('/', [GalleryController::class, 'index']);
    Route::post('/', [GalleryController::class, 'store'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::delete('/{galleryId}', [GalleryController::class, 'destroy'])->middleware(['jwt', 'admin:superadmin,admin']);
});

// ── Committee ─────────────────────────────────────────────────────────────
Route::prefix('v1/committees')->group(function () {
    Route::get('/', [CommitteeController::class, 'index']);
    Route::get('/{committeeId}', [CommitteeController::class, 'show']);
    Route::post('/', [CommitteeController::class, 'store'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::put('/{committeeId}', [CommitteeController::class, 'update'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::delete('/{committeeId}', [CommitteeController::class, 'destroy'])->middleware(['jwt', 'admin:superadmin,admin']);
});

// ── Blogs ─────────────────────────────────────────────────────────────────
Route::prefix('v1/blogs')->group(function () {
    Route::get('/', [BlogController::class, 'index']);
    Route::get('/{slug}', [BlogController::class, 'show']);
    Route::post('/', [BlogController::class, 'store'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::put('/{blogId}', [BlogController::class, 'update'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::delete('/{blogId}', [BlogController::class, 'destroy'])->middleware(['jwt', 'admin:superadmin,admin']);
});

// ── Donations ─────────────────────────────────────────────────────────────
Route::prefix('v1/donations')->group(function () {
    Route::get('/stats', [DonationController::class, 'stats']);
    Route::post('/checkout', [DonationController::class, 'checkout']);
    Route::get('/{id}/receipt', [DonationController::class, 'receipt'])->middleware('jwt');
    Route::get('/', [DonationController::class, 'index'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
});

// ── Partners ──────────────────────────────────────────────────────────────
Route::prefix('v1/partners')->group(function () {
    Route::get('/', [PartnerController::class, 'index']);
    Route::post('/', [PartnerController::class, 'store'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::put('/{partnerId}', [PartnerController::class, 'update'])->middleware(['jwt', 'admin:superadmin,admin,moderator']);
    Route::delete('/{partnerId}', [PartnerController::class, 'destroy'])->middleware(['jwt', 'admin:superadmin,admin']);
});

// ── Settings ──────────────────────────────────────────────────────────────
Route::prefix('v1/settings')->group(function () {
    Route::get('/{key}', [SettingController::class, 'show']);
    Route::put('/{key}', [SettingController::class, 'update'])->middleware(['jwt', 'admin:superadmin,admin']);
    Route::post('/upload', [SettingController::class, 'uploadMedia'])->middleware(['jwt', 'admin:superadmin,admin']);
});

// ── Contact ───────────────────────────────────────────────────────────────
Route::prefix('v1/contact')->group(function () {
    Route::post('/', [ContactController::class, 'submit']);
});
