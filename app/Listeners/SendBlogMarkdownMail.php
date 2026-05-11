<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Events\BlogSaved;
use App\Mail\BlogMarkdownMail;

class SendBlogMarkdownMail 
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        if ($event->action !== 'created') {
            return;
        }
        Mail::to('admin@example.com')
            ->queue(new BlogMarkdownMail($event->blog));
    }
}
