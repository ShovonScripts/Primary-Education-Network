<?php

namespace App\Providers;

use App\Events\ArticleApproved;
use App\Events\ArticlePublished;
use App\Events\ArticleRejected;
use App\Events\ArticleUnpublished;
use App\Events\EventCancelled;
use App\Events\EventCreated;
use App\Events\EventParticipantRegistered;
use App\Events\EventParticipantUnregistered;
use App\Events\EventPublished;
use App\Events\OpinionSubmitted;
use App\Events\ResourceDownloaded;
use App\Events\ResourcePublished;
use App\Events\ResourceUploaded;
use App\Events\RevisionRequested;
use App\Events\UserApproved;
use App\Events\UserRegistered;
use App\Events\UserRejected;
use App\Events\UserSuspended;
use App\Listeners\HandleArticleApproved;
use App\Listeners\HandleArticlePublished;
use App\Listeners\HandleArticleRejected;
use App\Listeners\HandleArticleUnpublished;
use App\Listeners\HandleEventCancelled;
use App\Listeners\HandleEventCreated;
use App\Listeners\HandleEventParticipantRegistered;
use App\Listeners\HandleEventParticipantUnregistered;
use App\Listeners\HandleEventPublished;
use App\Listeners\HandleOpinionSubmitted;
use App\Listeners\HandleResourceDownloaded;
use App\Listeners\HandleResourcePublished;
use App\Listeners\HandleResourceUploaded;
use App\Listeners\HandleRevisionRequested;
use App\Listeners\LogUserActivity;
use App\Listeners\QueueMetricSubscriber;
use App\Listeners\SendEmailVerificationHandler;
use App\Models\Event;
use App\Models\Opinion;
use App\Models\Partner;
use App\Models\Resource;
use App\Policies\PartnerPolicy;
use App\Policies\ResourcePolicy;
use App\Models\User;
use App\Policies\EventPolicy;
use App\Policies\OpinionPolicy;
use App\Policies\UserPolicy;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerPolicies();
        $this->registerEvents();
        $this->customizeEmailVerification();
        $this->configureRateLimiting();
        $this->configureSlowQueryLogging();
    }

    protected function registerPolicies(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Opinion::class, OpinionPolicy::class);
        Gate::policy(Event::class, EventPolicy::class);
        Gate::policy(Resource::class, ResourcePolicy::class);
        Gate::policy(Partner::class, PartnerPolicy::class);
    }

    protected function registerEvents(): void
    {
        $events = $this->app->make('events');

        $events->listen(UserRegistered::class, SendEmailVerificationHandler::class);
        $events->listen(OpinionSubmitted::class, HandleOpinionSubmitted::class);
        $events->listen(ArticleApproved::class, HandleArticleApproved::class);
        $events->listen(ArticleRejected::class, HandleArticleRejected::class);
        $events->listen(RevisionRequested::class, HandleRevisionRequested::class);
        $events->listen(ArticlePublished::class, HandleArticlePublished::class);
        $events->listen(ArticleUnpublished::class, HandleArticleUnpublished::class);
        $events->listen(EventCreated::class, HandleEventCreated::class);
        $events->listen(EventPublished::class, HandleEventPublished::class);
        $events->listen(EventCancelled::class, HandleEventCancelled::class);
        $events->listen(EventParticipantRegistered::class, HandleEventParticipantRegistered::class);
        $events->listen(EventParticipantUnregistered::class, HandleEventParticipantUnregistered::class);
        $events->listen(ResourceUploaded::class, HandleResourceUploaded::class);
        $events->listen(ResourceDownloaded::class, HandleResourceDownloaded::class);
        $events->listen(ResourcePublished::class, HandleResourcePublished::class);
        $events->listen([
            UserRegistered::class,
            UserApproved::class,
            UserRejected::class,
            UserSuspended::class,
        ], LogUserActivity::class);

        $events->subscribe(QueueMetricSubscriber::class);
    }

    protected function configureSlowQueryLogging(): void
    {
        DB::listen(function (QueryExecuted $query) {
            if ($query->time > 500) {
                Log::channel('pen')->warning('Slow query detected', [
                    'sql' => $query->sql,
                    'bindings' => $query->bindings,
                    'time_ms' => $query->time,
                    'connection' => $query->connectionName,
                ]);
            }
        });
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(3)->by($request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->input('email') ?: $request->ip());
        });

        RateLimiter::for('password-reset', function (Request $request) {
            return Limit::perHour(3)->by($request->input('email') ?: $request->ip());
        });

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perHour(5)->by($request->ip());
        });

        RateLimiter::for('search', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });
    }

    protected function customizeEmailVerification(): void
    {
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject(__('Email Verification'))
                ->greeting(__('Greetings!'))
                ->line(__('Click the button below to verify your email address.'))
                ->action(__('Verify Email'), $url)
                ->line(__('If you did not register, please ignore this email.'))
                ->salutation(__('Best regards, Primary Education Network'));
        });
    }
}
