<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/locale', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'in:en,ar'],
    ]);

    $request->session()->put('locale', $validated['locale']);

    return back();
})->name('locale.switch');

Route::get('/', [JobController::class, 'home'])->name('home');
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::view('/privacy-policy', 'pages.privacy')->name('privacy');
Route::match(['get', 'post'], '/contact', function (Request $request) {
    if ($request->isMethod('post')) {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        return redirect()
            ->route('contact')
            ->with('status', 'Thanks! We received your message and will get back to you soon.');
    }

    return view('pages.contact');
})->name('contact');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin.password')->group(function () {
        Route::get('/jobs', [AdminJobController::class, 'index'])->name('admin.jobs.index');
        Route::post('/jobs', [AdminJobController::class, 'store'])->name('admin.jobs.store');
        Route::get('/jobs/{job}/edit', [AdminJobController::class, 'edit'])->name('admin.jobs.edit');
        Route::put('/jobs/{job}', [AdminJobController::class, 'update'])->name('admin.jobs.update');
        Route::delete('/jobs/{job}', [AdminJobController::class, 'destroy'])->name('admin.jobs.destroy');
    });
});
