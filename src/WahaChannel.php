<?php

namespace NotificationChannels\Waha;

use Illuminate\Notifications\Notification;
use NotificationChannels\Waha\Exceptions\CouldNotSendNotification;

class WahaChannel
{
    /** @var \NotificationChannels\Waha\WahaApi */
    protected WahaApi $waha;

    public function __construct(WahaApi $waha)
    {
        $this->waha = $waha;
    }

    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     *
     * @throws  \NotificationChannels\Waha\Exceptions\CouldNotSendNotification
     */
    public function send(string $notifiable, Notification $notification)
    {
        $to = $notifiable->routeNotificationFor('waha');

        if (empty($to)) {
            throw CouldNotSendNotification::missingRecipient();
        }

        $message = $notification->toWaha($notifiable);

        if (is_string($message)) {
            $message = new WahaMessage($message);
        }

        $this->sendMessage($to, $message);
    }

    protected function sendMessage($recipient, WahaMessage $message)
    {

        //debug mode is to avoid send whatsapp to your real customer
        if ($this->waha->isDebug)
        {
            $valid_mobile = $this->waha->debugReceiveNumber;
        }
        else
        {
            $valid_mobile  = $recipient;
        }

        $params = [
            'to'        => $valid_mobile,
            'mesg'      => $message->content,
        ];

        if ($message->sendAt instanceof \DateTimeInterface) {
            $params['time'] = '0'.$message->sendAt->getTimestamp();
        }

        $this->waha->send($params);
    }
}
