<?php

/*
|--------------------------------------------------------------------------
| SMS (patient serial confirmations)
|--------------------------------------------------------------------------
|
| SMS is only ever sent when a staff member confirms a serial in the admin
| panel — never directly from the public form, so nobody can use the
| website to send (paid) messages to arbitrary numbers.
|
| Drivers:
|   "log"  — writes messages to the Laravel log. Default; costs nothing.
|   "http" — any Bangladeshi gateway with an HTTP API (BulkSMSBD, SSL
|            Wireless, Alpha SMS, …). Fill in the values below from your
|            gateway's API documentation; nothing here is gateway-specific.
|
*/

return [

    'driver' => env('SMS_DRIVER', 'log'),

    'http' => [
        // Endpoint from the gateway's documentation.
        'url' => env('SMS_HTTP_URL'),

        // GET or POST (POST sends form fields).
        'method' => strtoupper(env('SMS_HTTP_METHOD', 'POST')),

        // Names of the request fields for the recipient and the text.
        'to_param' => env('SMS_HTTP_TO_PARAM', 'number'),
        'message_param' => env('SMS_HTTP_MESSAGE_PARAM', 'message'),

        // Recipient format the gateway expects:
        // "local" 01712345678 · "88" 8801712345678 · "e164" +8801712345678
        'number_format' => env('SMS_HTTP_NUMBER_FORMAT', '88'),

        // Every other field the gateway needs (API key, sender ID, unicode
        // flag …) as a query string, e.g. "api_key=XXX&senderid=YYY&type=unicode".
        // Keep this in .env — it contains your secret key.
        'extra' => env('SMS_HTTP_EXTRA', ''),

        // Optional: text that must appear in the response body for the send
        // to count as successful (many gateways return HTTP 200 on errors).
        'success_contains' => env('SMS_HTTP_SUCCESS_CONTAINS'),

        'timeout' => (int) env('SMS_HTTP_TIMEOUT', 15),
    ],

];
