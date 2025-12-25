<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;
use Illuminate\Notifications\Notification;

class CategoriesNotification extends Notification
{
    use Queueable;

    private $category;
    private $client;
    private $fields = [];
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($category, $client, $fields)
    {
        //
        $this->category = $category;
        $this->client = $client;
        $this->fields = $fields;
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

//        return (new SlackMessage)
//            ->content('Hello Good Day, System found out that this category "'.$this->category . '" from client "'. $this->client. '" does not have Lastbilbasen category yet. Thanks.');

        $url = url('/storage/excel/exports/'. $this->client. '_'.date('Ymd').'.xlsx');
        return (new SlackMessage)
            ->success()
            ->content('Lists of unmapped data for '. $this->client)
            ->attachment( function ($attachment) use($url){
                $attachment->title($this->client. '_'.date('Ymd'), $url)
                    ->fields([
                        'Categories' => count($this->fields['categories']),
                        'Sub-Categories' => count($this->fields['sub_categories']),
                        'Brands' => count($this->fields['brands'])
                    ]);
            });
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
