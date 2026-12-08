<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\CreatorController as AdminCreatorController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LiveController as AdminLiveController;
use App\Http\Controllers\Admin\PayoutController as AdminPayoutController;
use App\Http\Controllers\Admin\SegnalazioniController as AdminSegnalazioniController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CreatorController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\FollowingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\LiveController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MonetizationController;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReelController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RepostController;
use App\Http\Controllers\SaveController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\SoundController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\VideoViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/locale', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate(['locale' => 'required|in:it,en']);
    session(['locale' => $validated['locale']]);

    return back();
})->name('locale.switch');

Route::get('/api-docs', function () {
    return view('api-docs');
})->name('api.docs');

Route::get('/live', [LiveController::class, 'index'])->name('live.index');
Route::get('/live/create', [LiveController::class, 'create'])->middleware('auth')->name('live.create');
Route::post('/live', [LiveController::class, 'store'])->middleware('auth')->name('live.store');
Route::get('/live/{live}', [LiveController::class, 'show'])->name('live.show');
Route::post('/live/{live}/end', [LiveController::class, 'end'])->middleware('auth')->name('live.end');
Route::post('/live/{live}/signal', [LiveController::class, 'signal'])->name('live.signal');
Route::get('/live/{live}/signal', [LiveController::class, 'getSignal'])->name('live.signal.get');
Route::post('/live/{live}/heartbeat', [LiveController::class, 'heartbeat'])->name('live.heartbeat');
Route::post('/live/{live}/like', [LiveController::class, 'like'])->middleware('auth')->name('live.like');

Route::get('/feed', [FeedController::class, 'index'])->name('feed.index');
Route::get('/following', [FollowingController::class, 'index'])->middleware('auth')->name('following.index');
Route::get('/reels', [ReelController::class, 'index'])->name('reels.index');
Route::get('/reels/{video:slug}', [ReelController::class, 'show'])->name('reels.show');
Route::get('/explore', [ExploreController::class, 'index'])->name('explore.index');
Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');
Route::get('/stories/create', [StoryController::class, 'create'])->middleware('auth')->name('stories.create');
Route::get('/stories/{creator:id}', [StoryController::class, 'show'])->middleware('auth')->name('stories.show');
Route::post('/stories/upload', [StoryController::class, 'uploadMedia'])->middleware('auth')->name('stories.upload');
Route::post('/stories', [StoryController::class, 'store'])->middleware('auth')->name('stories.store');
    Route::post('/stories/{creator:id}/view', [StoryController::class, 'markViewed'])->middleware('auth')->name('stories.view');
    Route::post('/stories/slides/{slide}/interact', [StoryController::class, 'interact'])->middleware('auth')->name('stories.interact');
    Route::post('/stories/slides/{slide}/like', [StoryController::class, 'like'])->middleware('auth')->name('stories.like');
    Route::post('/stories/slides/{slide}/reply', [StoryController::class, 'reply'])->middleware('auth')->name('stories.reply');

Route::get('/videos/upload', [UploadController::class, 'create'])->middleware('auth')->name('videos.upload');
Route::post('/videos/upload', [UploadController::class, 'store'])->middleware('auth')->name('videos.store');
Route::get('/sounds/catalog/stream', [UploadController::class, 'proxyStream'])->name('sounds.catalog.stream');
Route::get('/music/tracks', [UploadController::class, 'musicTracks'])->name('music.tracks');

Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::get('/videos/{video:slug}', [VideoController::class, 'show'])->name('videos.show');
Route::get('/videos/{video:slug}/edit', [VideoController::class, 'edit'])->middleware('auth')->name('videos.edit');
Route::put('/videos/{video:slug}', [VideoController::class, 'update'])->middleware('auth')->name('videos.update');
Route::delete('/videos/{video:slug}', [VideoController::class, 'destroy'])->middleware('auth')->name('videos.destroy');

Route::post('/videos/{video}/like', [LikeController::class, 'toggle'])->middleware('auth')->name('videos.like');
Route::post('/videos/{video}/save', [SaveController::class, 'toggle'])->middleware('auth')->name('videos.save');
Route::post('/videos/{video}/repost', [RepostController::class, 'toggle'])->middleware('auth')->name('videos.repost');
Route::post('/videos/{video}/share', [ShareController::class, 'store'])->name('videos.share');
Route::post('/videos/{video}/view', [VideoViewController::class, 'store'])->name('videos.view');
Route::post('/videos/{video}/hide', [PreferenceController::class, 'hide'])->middleware('auth')->name('videos.hide');
Route::post('/videos/{video}/hide-type', [PreferenceController::class, 'hideByType'])->middleware('auth')->name('videos.hide-type');
Route::get('/share/recipients', [ShareController::class, 'recipients'])->middleware('auth')->name('share.recipients');

Route::post('/videos/{video}/comments', [CommentController::class, 'store'])->middleware('auth')->name('comments.store');
Route::post('/comments/{comment}/like', [CommentController::class, 'toggleLike'])->middleware('auth')->name('comments.like');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->middleware('auth')->name('comments.destroy');

Route::get('/hashtags', [TagController::class, 'index'])->name('hashtags.index');
Route::get('/hashtags/{tag:slug}', [TagController::class, 'show'])->name('hashtags.show');

Route::get('/sounds', [SoundController::class, 'index'])->name('sounds.index');
Route::get('/sounds/{sound:slug}', [SoundController::class, 'show'])->name('sounds.show');
Route::post('/sounds/{sound:slug}/toggle-save', [SoundController::class, 'toggleSave'])->middleware('auth')->name('sounds.toggle-save');
Route::get('/sounds-search', [SoundController::class, 'search'])->name('sounds.search');

Route::get('/creators', [CreatorController::class, 'index'])->name('creators.index');
Route::get('/@{user:username}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->middleware('auth')->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->middleware('auth')->name('profile.update');

Route::middleware('auth')->prefix('messages')->name('messages.')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('index');
    Route::get('/@{user:username}', [MessageController::class, 'show'])->name('show');
    Route::get('/@{user:username}/presence', [MessageController::class, 'presence'])->name('presence');
    Route::get('/@{user:username}/poll', [MessageController::class, 'poll'])->name('poll');
    Route::post('/@{recipient:username}', [MessageController::class, 'store'])->name('store');
    Route::post('/@{recipient:username}/edit', [MessageController::class, 'editMessage'])->name('edit');
    Route::post('/@{recipient:username}/delete', [MessageController::class, 'deleteMessage'])->name('delete');
    Route::post('/@{recipient:username}/react', [MessageController::class, 'react'])->name('react');
    Route::post('/@{recipient:username}/clear', [MessageController::class, 'clearChat'])->name('clear');
    Route::post('/@{user:username}/accept-request', [MessageController::class, 'acceptRequest'])->name('accept');
    Route::post('/@{recipient:username}/theme', [MessageController::class, 'updateTheme'])->name('theme');
});

Route::middleware('auth')->prefix('activity')->name('activity.')->group(function () {
    Route::get('/', [ActivityController::class, 'index'])->name('index');
    Route::post('/read-all', [ActivityController::class, 'markAllRead'])->name('read-all');
});

Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/cookie', 'pages.cookie')->name('cookie.policy');

Route::post('/report', [ReportController::class, 'store'])->middleware('auth')->name('report.store');

Route::post('/follow/{user}', [FollowController::class, 'toggle'])->middleware('auth')->name('follow.toggle');

Route::middleware('auth')->prefix('monetization')->name('monetization.')->group(function () {
    Route::get('/', [MonetizationController::class, 'dashboard'])->name('dashboard');
    Route::get('/earnings', [MonetizationController::class, 'earnings'])->name('earnings');
    Route::get('/payouts', [PayoutController::class, 'index'])->name('payouts');
    Route::post('/payouts/request', [PayoutController::class, 'request'])->name('payouts.request');
    Route::get('/settings', [MonetizationController::class, 'settings'])->name('settings');
    Route::put('/settings', [MonetizationController::class, 'updateSettings'])->name('settings.update');
});

Route::middleware('auth')->prefix('ai')->name('ai.')->group(function () {
    Route::get('/assistant', [AiAssistantController::class, 'index'])->name('assistant');
    Route::post('/generate-video-meta', [AiAssistantController::class, 'generateVideoMeta'])->name('generate.video.meta');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');

    Route::get('/videos', [AdminVideoController::class, 'index'])->name('videos.index');
    Route::get('/videos/{video}', [AdminVideoController::class, 'show'])->name('videos.show');
    Route::patch('/videos/{video}', [AdminVideoController::class, 'update'])->name('videos.update');

    Route::get('/comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::delete('/comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');

    Route::get('/live', [AdminLiveController::class, 'index'])->name('live.index');
    Route::patch('/live/{live}', [AdminLiveController::class, 'update'])->name('live.update');

    Route::get('/creators', [AdminCreatorController::class, 'index'])->name('creators.index');
    Route::patch('/creators/{user}', [AdminCreatorController::class, 'update'])->name('creators.update');

    Route::get('/payouts', [AdminPayoutController::class, 'index'])->name('payouts.index');
    Route::patch('/payouts/{payout}', [AdminPayoutController::class, 'update'])->name('payouts.update');

    Route::get('/reports-statistiche', [AdminUserController::class, 'reports'])->name('reports.index');

    Route::get('/segnalazioni', [AdminSegnalazioniController::class, 'index'])->name('segnalazioni.index');
    Route::get('/segnalazioni/{report}', [AdminSegnalazioniController::class, 'show'])->name('segnalazioni.show');
    Route::post('/segnalazioni/{report}/respond', [AdminSegnalazioniController::class, 'respond'])->name('segnalazioni.respond');
    Route::post('/segnalazioni/{report}/dismiss', [AdminSegnalazioniController::class, 'dismiss'])->name('segnalazioni.dismiss');
    Route::delete('/segnalazioni/{report}', [AdminSegnalazioniController::class, 'destroy'])->name('segnalazioni.destroy');

    Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.index');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::get('/settings/design', [AdminSettingController::class, 'design'])->name('settings.design');
    Route::put('/settings/design', [AdminSettingController::class, 'updateDesign'])->name('settings.design.update');

    // Rotte per i componenti Livewire
    Route::get('/dashboard-livewire', function () {
        return view('admin.dashboard-livewire');
    })->name('dashboard-livewire');
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard', function () {
        $user = request()->user();

        if ($user?->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return app(HomeController::class)->index(request());
    })->name('dashboard');
});

require __DIR__.'/settings.php';
