<?php

namespace App\Console\Commands;

use App\Mail\DailyBlogReportMail;
use App\Models\Blog;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class SendDailyBlogReport extends Command
{
    protected $signature = 'blog:daily-report';

    protected $description = 'Send an email with all blogs created the previous day';

    public function handle()
    {
        $yesterday = Carbon::yesterday();

        $blogs = Blog::whereDate('created_at', $yesterday)->get();
        // SELECT * FROM blogs WHERE DATE(created_at) = ?

        Mail::to(env('ADMIN_EMAIL'))
            ->queue(new DailyBlogReportMail($blogs));

        if ($blogs->isEmpty()) {
            $this->info('Mail sent: No blogs found.');
        } else {
            $this->info('Daily blog report sent successfully!');
        }
    }
}
