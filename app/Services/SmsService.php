<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $apiUrl = 'https://gpcmp.grameenphone.com/gp/ecmapigw/webresources/ecmapigw.v3';
    protected $username = 'GPICTadmin123'; // Your username
    protected $password = '@Test123';     // Your password
    protected $cli = 'GP ICT';            // Masking/CLI
    protected $countrycode = '880';       // Country code for Bangladesh


    public function sendSms(array $msisdns, string $message, string $clienttransid, string $tran_type = 'P', string $request_type = 'S')
    {
        $response = Http::post($this->apiUrl, [
            'username'      => $this->username,
            'password'      => $this->password,
            'apicode'       => '1', // Single SMS API code
            'msisdn'        => $msisdns,
            'countrycode'   => $this->countrycode,
            'cli'           => $this->cli,
            'messagetype'   => '1', // Text (English)
            'message'       => $message,
            'clienttransid' => $clienttransid,
            'bill_msisdn'   => '01313704545', // Your CMP billing MSISDN
            'tran_type'     => $tran_type,    // Transaction type (P for Promotional)
            'request_type'  => $request_type, // Request type (S for Single)
            'rn_code'       => '71'           // Grameenphone operator code
        ]);

        // Check if the request was successful
        if ($response->successful()) {
            return $response->json();
        } else {
            // Log the error if the request failed
            Log::error('SMS API Error: ' . $response->body());
            return [
                'statusCode' => $response->status(),
                'error' => 'Failed to send SMS.'
            ];
        }
    }


    public function checkDeliveryStatus(string $clienttransid)
    {
        $response = Http::post($this->apiUrl, [
            'username'      => $this->username,
            'password'      => $this->password,
            'apicode'       => '4', // Delivery report status API code
            'clienttransid' => $clienttransid
        ]);

        // Check if the request was successful
        if ($response->successful()) {
            return $response->json();
        } else {
            // Log the error if the request failed
            Log::error('Delivery Status API Error: ' . $response->body());
            return [
                'statusCode' => $response->status(),
                'error' => 'Failed to check delivery status.'
            ];
        }
    }
}
