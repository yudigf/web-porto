<?php

use App\Http\Controllers\InquiryController as PublicInquiryController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\InquiryController;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Inquiry;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::post('/contact', [PublicInquiryController::class, 'store'])->name('contact.store')->middleware('throttle:3,10');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard', [
        'projectCount' => Project::count(),
        'skillCount' => Skill::count(),
        'unreadInquiryCount' => Inquiry::where('is_read', false)->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Panel Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('projects', ProjectController::class);
        Route::resource('skills', SkillController::class);
        
        Route::get('inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('inquiries/{inquiry}/mark-as-read', [InquiryController::class, 'markAsRead'])->name('inquiries.markAsRead');
    });
});

require __DIR__.'/auth.php';
