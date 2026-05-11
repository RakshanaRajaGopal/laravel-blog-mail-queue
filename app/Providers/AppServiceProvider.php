<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use App\Events\BlogSaved;
use App\Listeners\SendBlogBladeMail;
use App\Listeners\SendBlogMarkdownMail;
use Illuminate\Support\Facades\Event;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Event::listen(BlogSaved::class, SendBlogMarkdownMail::class);
        Event::listen(BlogSaved::class, SendBlogBladeMail::class);
    }
}
