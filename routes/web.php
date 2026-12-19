<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\OpinionController as AdminOpinionController;
use App\Http\Controllers\Admin\PageSettingController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ResourceCategoryController;
use App\Http\Controllers\Admin\ResourceController as AdminResourceController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\HealthCheckController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Member\DashboardController;
use App\Http\Controllers\Member\EventController as MemberEventController;
use App\Http\Controllers\Member\NotificationController as MemberNotificationController;
use App\Http\Controllers\Member\OpinionController;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\ResourceController as MemberResourceController;
use App\Http\Controllers\Member\SettingsController as MemberSettingsController;
use App\Http\Controllers\Public\ContactController as PublicContactController;
use App\Http\Controllers\Public\EventController as PublicEventController;
use App\Http\Controllers\Public\ResourceController as PublicResourceController;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\PublicOpinionController;
use App\Models\District;
use App\Models\Event;
use App\Models\Opinion;
use App\Models\Partner;
use App\Models\User;
use App\Services\PageSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SEO Routes
|--------------------------------------------------------------------------
*/

Route::get('/robots.txt', function () {
    $disallow = app()->environment('production') ? '' : 'Disallow: /';

    return response()->view('seo.robots', compact('disallow'))->header('Content-Type', 'text/plain');
});

Route::get('/sitemap.xml', function () {
    $opinions = Opinion::published()
        ->whereNotNull('published_at')
        ->latest('published_at')
        ->get(['id', 'title', 'slug', 'updated_at', 'published_at']);

    return response()->view('seo.sitemap', compact('opinions'))->header('Content-Type', 'application/xml');
});

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $pageSetting = app(PageSettingService::class)->get('home');

    $totalTeachers = User::count();
    $totalOpinions = Opinion::published()->count();
    $totalEvents = Event::published()->count();
    $totalUpcoming = Event::published()->upcoming()->count();
    $totalDistricts = District::count();

    $featuredOpinions = Opinion::published()
        ->with(['author', 'category', 'author.district'])
        ->where(function ($q) {
            $q->where('is_on_homepage', true)
                ->orWhere('is_featured', true);
        })
        ->latest('published_at')
        ->limit(3)
        ->get();

    if ($featuredOpinions->count() < 3) {
        $existingIds = $featuredOpinions->pluck('id');
        $fallback = Opinion::published()
            ->with(['author', 'category', 'author.district'])
            ->whereNotIn('id', $existingIds)
            ->latest('published_at')
            ->limit(3 - $featuredOpinions->count())
            ->get();
        $featuredOpinions = $featuredOpinions->concat($fallback);
    }

    $upcomingEvents = Event::published()->upcoming()
        ->with('organizer')
        ->orderBy('start_date')
        ->limit(3)
        ->get();

    $partners = Partner::active()->ordered()->get();

    return view('public.home', compact(
        'pageSetting', 'totalTeachers', 'totalOpinions', 'totalEvents', 'totalUpcoming', 'totalDistricts', 'featuredOpinions', 'upcomingEvents', 'partners'
    ));
})->name('home');
Route::get('/about', function () {
    $pageSetting = app(PageSettingService::class)->get('about');
    $totalTeachers = User::count();
    $totalDistricts = District::count();
    $totalEvents = Event::published()->count();
    $totalResources = App\Models\Resource::published()->count();

    return view('public.about', compact(
        'pageSetting', 'totalTeachers', 'totalDistricts', 'totalEvents', 'totalResources'
    ));
})->name('about');
Route::get('/activities', function () {
    $pageSetting = app(PageSettingService::class)->get('activities');
    $totalTeachers = User::count();
    $totalDistricts = District::count();
    $totalEvents = Event::published()->count();
    $totalResources = App\Models\Resource::published()->count();
    $recentEvents = Event::published()
        ->orderBy('start_date', 'desc')
        ->limit(6)
        ->get();

    return view('public.activities', compact(
        'pageSetting', 'totalTeachers', 'totalDistricts', 'totalEvents', 'totalResources', 'recentEvents'
    ));
})->name('activities');
Route::get('/committee', function () {
    $pageSetting = app(PageSettingService::class)->get('committee');

    return view('public.committee', compact('pageSetting'));
})->name('committee');
Route::get('/terms', function () {
    $pageSetting = app(PageSettingService::class)->get('terms');

    return view('public.terms', compact('pageSetting'));
})->name('terms');
Route::get('/privacy', function () {
    $pageSetting = app(PageSettingService::class)->get('privacy');

    return view('public.privacy', compact('pageSetting'));
})->name('privacy');
Route::get('/contact', function () {
    $pageSetting = app(PageSettingService::class)->get('contact');

    return view('public.contact', compact('pageSetting'));
})->name('contact');
Route::post('/contact', [PublicContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::get('/events', [PublicEventController::class, 'index'])->name('events');
Route::get('/events/{event}', [PublicEventController::class, 'show'])->name('events.show');

Route::get('/resources', [PublicResourceController::class, 'index'])->name('resources');
Route::get('/resources/{resource}', [PublicResourceController::class, 'show'])->name('resources.show');
Route::post('/resources/{resource}/download', [PublicResourceController::class, 'download'])
    ->middleware('throttle:30,1')
    ->name('resources.download');

Route::get('/search', function (Request $request) {
    $pageSetting = app(PageSettingService::class)->get('search');
    $controller = app(SearchController::class);

    return $controller->__invoke($request, $pageSetting);
})->middleware('throttle:60,1')->name('search');
Route::get('/search/suggest', [SearchController::class, 'suggest'])
    ->middleware('throttle:60,1')
    ->name('search.suggest');
Route::get('/opinions', [PublicOpinionController::class, 'index'])->name('opinions');
Route::get('/opinions/{opinion}', [PublicOpinionController::class, 'show'])->name('opinions.show');
Route::post('/opinions/quick', [PublicOpinionController::class, 'quickStore'])
    ->name('opinions.quick')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:register');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('email/verify', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('email/verification-notification', EmailVerificationNotificationController::class)
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
*/

Route::prefix('member')->name('member.')->middleware(['auth', 'approved'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::prefix('member')->name('member.')->middleware(['auth', 'approved', 'profile.complete'])->group(function () {
    Route::get('/opinions', [OpinionController::class, 'index'])->name('opinions');
    Route::get('/opinions/create', [OpinionController::class, 'create'])->name('opinions.create');
    Route::post('/opinions', [OpinionController::class, 'store'])->name('opinions.store');
    Route::get('/opinions/{opinion}/edit', [OpinionController::class, 'edit'])->name('opinions.edit');
    Route::put('/opinions/{opinion}', [OpinionController::class, 'update'])->name('opinions.update');
    Route::get('/opinions/{opinion}/preview', [OpinionController::class, 'preview'])->name('opinions.preview');
    Route::post('/opinions/{opinion}/submit', [OpinionController::class, 'submitForReview'])->name('opinions.submit');

    Route::get('/events', [MemberEventController::class, 'index'])->name('events');
    Route::get('/events/create', [MemberEventController::class, 'create'])->name('events.create');
    Route::post('/events', [MemberEventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [MemberEventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [MemberEventController::class, 'update'])->name('events.update');
    Route::post('/events/{event}/register', [MemberEventController::class, 'register'])->name('events.register');
    Route::post('/events/{event}/unregister', [MemberEventController::class, 'unregister'])->name('events.unregister');

    Route::get('/resources', [MemberResourceController::class, 'index'])->name('resources');
    Route::post('/resources/{resource}/download', [MemberResourceController::class, 'download'])->name('resources.download');

    Route::get('/notifications', [MemberNotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [MemberNotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [MemberNotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifications/preferences', [MemberNotificationController::class, 'preferences'])->name('notifications.preferences');
    Route::post('/notifications/preferences', [MemberNotificationController::class, 'updatePreferences'])->name('notifications.preferences.update');

    Route::get('/settings', [MemberSettingsController::class, 'index'])->name('settings');
    Route::put('/settings/password', [MemberSettingsController::class, 'updatePassword'])->name('settings.password');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/members', [UserController::class, 'index'])->name('members');
    Route::get('/members/{user}', [UserController::class, 'show'])->name('members.show');
    Route::get('/members/{user}/edit', [UserController::class, 'edit'])->name('members.edit');
    Route::put('/members/{user}', [UserController::class, 'update'])->name('members.update');
    Route::post('/members/{user}/approve', [UserController::class, 'approve'])->name('members.approve');
    Route::post('/members/{user}/reject', [UserController::class, 'reject'])->name('members.reject');
    Route::post('/members/{user}/suspend', [UserController::class, 'suspend'])->name('members.suspend');
    Route::delete('/members/{user}', [UserController::class, 'destroy'])->name('members.destroy');

    Route::get('/opinions', [AdminOpinionController::class, 'index'])->name('opinions');
    Route::get('/opinions/{opinion}/review', [AdminOpinionController::class, 'review'])->name('opinions.review');
    Route::post('/opinions/{opinion}/approve', [AdminOpinionController::class, 'approve'])->name('opinions.approve');
    Route::post('/opinions/{opinion}/reject', [AdminOpinionController::class, 'reject'])->name('opinions.reject');
    Route::post('/opinions/{opinion}/revision', [AdminOpinionController::class, 'requestRevision'])->name('opinions.revision');
    Route::post('/opinions/{opinion}/publish', [AdminOpinionController::class, 'publish'])->name('opinions.publish');
    Route::post('/opinions/{opinion}/unpublish', [AdminOpinionController::class, 'unpublish'])->name('opinions.unpublish');
    Route::post('/opinions/{opinion}/feature', [AdminOpinionController::class, 'toggleFeature'])->name('opinions.feature');
    Route::post('/opinions/{opinion}/schedule', [AdminOpinionController::class, 'schedule'])->name('opinions.schedule');
    Route::get('/opinions/{opinion}/edit', [AdminOpinionController::class, 'edit'])->name('opinions.edit');
    Route::put('/opinions/{opinion}', [AdminOpinionController::class, 'update'])->name('opinions.update');
    Route::delete('/opinions/{opinion}', [AdminOpinionController::class, 'destroy'])->name('opinions.destroy');

    Route::get('/events/create', [AdminEventController::class, 'create'])->name('events.create');
    Route::post('/events', [AdminEventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [AdminEventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [AdminEventController::class, 'update'])->name('events.update');
    Route::post('/events/upload-image', [AdminEventController::class, 'uploadImage'])->name('events.upload-image');
    Route::get('/events', [AdminEventController::class, 'index'])->name('events');
    Route::get('/events/{event}/review', [AdminEventController::class, 'review'])->name('events.review');
    Route::post('/events/{event}/publish', [AdminEventController::class, 'publish'])->name('events.publish');
    Route::post('/events/{event}/cancel', [AdminEventController::class, 'cancel'])->name('events.cancel');
    Route::post('/events/{event}/feature', [AdminEventController::class, 'toggleFeature'])->name('events.feature');
    Route::get('/events/{event}/participants', [AdminEventController::class, 'participants'])->name('events.participants');
    Route::get('/events/{event}/participants/export', [AdminEventController::class, 'exportParticipants'])->name('events.participants.export');

    Route::get('/resources', [AdminResourceController::class, 'index'])->name('resources');
    Route::get('/resources/create', [AdminResourceController::class, 'create'])->name('resources.create');
    Route::post('/resources', [AdminResourceController::class, 'store'])->name('resources.store');
    Route::get('/resources/{resource}/review', [AdminResourceController::class, 'review'])->name('resources.review');
    Route::get('/resources/{resource}/edit', [AdminResourceController::class, 'edit'])->name('resources.edit');
    Route::put('/resources/{resource}', [AdminResourceController::class, 'update'])->name('resources.update');
    Route::delete('/resources/{resource}', [AdminResourceController::class, 'destroy'])->name('resources.destroy');
    Route::post('/resources/{resource}/publish', [AdminResourceController::class, 'publish'])->name('resources.publish');
    Route::post('/resources/{resource}/unpublish', [AdminResourceController::class, 'unpublish'])->name('resources.unpublish');
    Route::post('/resources/{resource}/feature', [AdminResourceController::class, 'toggleFeature'])->name('resources.feature');

    Route::get('/resources/categories', [ResourceCategoryController::class, 'index'])->name('resources.categories');
    Route::get('/resources/categories/create', [ResourceCategoryController::class, 'create'])->name('resources.categories.create');
    Route::post('/resources/categories', [ResourceCategoryController::class, 'store'])->name('resources.categories.store');
    Route::get('/resources/categories/{resourceCategory}/edit', [ResourceCategoryController::class, 'edit'])->name('resources.categories.edit');
    Route::put('/resources/categories/{resourceCategory}', [ResourceCategoryController::class, 'update'])->name('resources.categories.update');
    Route::delete('/resources/categories/{resourceCategory}', [ResourceCategoryController::class, 'destroy'])->name('resources.categories.destroy');

    Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
    Route::get('/seo/create', [SeoController::class, 'create'])->name('seo.create');
    Route::post('/seo', [SeoController::class, 'store'])->name('seo.store');
    Route::get('/seo/{seo}/edit', [SeoController::class, 'edit'])->name('seo.edit');
    Route::put('/seo/{seo}', [SeoController::class, 'update'])->name('seo.update');
    Route::delete('/seo/{seo}', [SeoController::class, 'destroy'])->name('seo.destroy');

    Route::get('/page-settings', [PageSettingController::class, 'index'])->name('page-settings.index');
    Route::get('/page-settings/{pageSetting}/edit', [PageSettingController::class, 'edit'])->name('page-settings.edit');
    Route::put('/page-settings/{pageSetting}', [PageSettingController::class, 'update'])->name('page-settings.update');

    Route::get('/partners', [PartnerController::class, 'index'])->name('partners');
    Route::get('/partners/create', [PartnerController::class, 'create'])->name('partners.create');
    Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');
    Route::get('/partners/{partner}/edit', [PartnerController::class, 'edit'])->name('partners.edit');
    Route::put('/partners/{partner}', [PartnerController::class, 'update'])->name('partners.update');
    Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');
    Route::post('/partners/{partner}/toggle-active', [PartnerController::class, 'toggleActive'])->name('partners.toggle-active');

    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [AdminNotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [AdminNotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifications/broadcast', [AdminNotificationController::class, 'broadcast'])->name('notifications.broadcast');

    Route::get('/system/status', fn () => view('admin.system.status'))->name('system.status');
    Route::get('/system/storage', [HealthCheckController::class, 'storageDetails'])->name('system.storage');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/admins', [SettingsController::class, 'storeAdmin'])->name('settings.admins.store');

    Route::get('/activities', [ActivityController::class, 'index'])->name('activities');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/search', function (Request $request) {
        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            return redirect()->route('admin.members', ['search' => $q]);
        }

        return redirect()->route('admin.dashboard');
    })->name('search');
});
