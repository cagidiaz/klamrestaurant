<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\FormContact;
use Illuminate\Support\Facades\Notification;
use App\Notifications\EmailSent;

class SendContactAdminNotification
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        Notification::route('mail', 'info@klamrestaurant.com')
        ->notify(new EmailSent($event->request));
    }
}
