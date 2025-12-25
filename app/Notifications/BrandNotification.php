<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;
use Illuminate\Notifications\Notification;

class BrandNotification extends Notification
{
    use Queueable;
    private $brand;
    private $client;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($brand, $client)
    {
        //
        $this->brand = $brand;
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
            ->content('Hello Good Day, System found out that this brand "'.$this->brand . '" from client "'. $this->client. '" does not have Lastbilbasen maerke yet. Thanks.');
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
