<?php

namespace App\Jobs;

use GuzzleHttp\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendSMSOTP implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $phone;
    private $otp;

    /**
     * Create a new job instance.
     *
     * @param $phone
     * @param $otp
     */

    public function __construct($phone , $otp)
    {
        $this->phone = $phone;
        $this->otp = $otp;
    }

    /**
     * Execute the job.
     *
     * @return void
     * @throws \GuzzleHttp\Exception\GuzzleException
     */

    public function handle()
    {
        $message = "You Sign Offs OTP is {$this->otp} OTP will expire in 30 minutes. For security reasons, please do not share the OTP with anyone.";
        if (config('mail.default') !== "log")
        {
            $response = Http::post("192.168.1.182:10062/v1/notifications", [
                "type" => "sms",
                "service"=>  "sign-offs",
                "sender"=>  "STEWARD",
                "recipients"=>  [$this->phone],
                "subject"=>  "Sign Offs",
                "message"=>  $message
            ]);
            $response->json();

        } else {
            Log::info("SMS : " . $message );
        }
    }

    public function tags()
    {
        return ['notification'];
    }
}
