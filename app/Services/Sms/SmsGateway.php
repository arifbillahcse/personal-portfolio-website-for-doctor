<?php

namespace App\Services\Sms;

interface SmsGateway
{
    /**
     * Send one SMS. $to is a normalised Bangladeshi mobile (01XXXXXXXXX).
     *
     * @throws SmsException when the gateway rejects the message
     */
    public function send(string $to, string $message): void;
}
