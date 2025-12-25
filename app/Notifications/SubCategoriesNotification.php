<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;
use Illuminate\Notifications\Notification;

class SubCategoriesNotification extends Notification
{
    use Queueable;

    private $subcategory;
    private $client;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($subcategory, $client)
    {
        //
        $this->subcategory = $subcategory;
        $this->client = $client;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['slack'];
    }


    public function toSlack($notifiable)
    {

        return (new SlackMessage)
            ->content('Hello Good Day, System found out that this subcategory "'.$this->subcategory . '" from client "'. $this->client. '" does not have Lastbilbasen subcategory yet. Thanks.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
