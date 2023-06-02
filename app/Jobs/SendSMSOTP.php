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
     */

    public function handle()
    {
        $message = "Your " . config('app.name') . " OTP is {$this->otp} OTP will expire in 30 minutes. For security reasons, please do not share the OTP with anyone.";
        if (config('mail.default') !== "log")
        {
            $response = Http::post(config('application.sms'), [
                "type" => "sms",
                "service"=>  config('app.name'),
                "sender"=>  "STEWARD",
                "recipients"=>  [$this->phone],
                "subject"=>  config('app.name'),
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
