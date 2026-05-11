<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use App\Events\BlogSaved;
use App\Mail\BlogBladeMail;

class SendBlogBladeMail 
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
        if ($event->action !== 'updated') {
            return;
        }

        Mail::to('admin@example.com')
            ->queue(new BlogBladeMail($event->blog));
    }
}
