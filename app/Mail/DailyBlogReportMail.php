<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Queueable;

class DailyBlogReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $blogs;

    /**
     * Create a new message instance.
     */
    public function __construct($blogs)
    {
        $this->blogs = $blogs;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Yesterday Blog Report')
                    ->view('emails.blogs.daily');
    }
}