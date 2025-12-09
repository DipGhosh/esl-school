<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
class ZoomService
{
    protected $accountId;
    protected $clientId;
    protected $clientSecret;

    public function __construct()
    {
        $this->accountId = config('services.zoom.account_id');
        $this->clientId = config('services.zoom.client_id');
        $this->clientSecret = config('services.zoom.client_secret');
    }

    private function getAccessToken()
    {
        // $response = Http::asForm()->withBasicAuth($this->clientId, $this->clientSecret)
        //     ->post('https://zoom.us/oauth/token', [
        //         'grant_type' => 'account_credentials',
        //         'account_id' => $this->accountId,
        //     ]);

    //     $response = Http::asForm()
    // ->withBasicAuth(config('services.zoom.client_id'), config('services.zoom.client_secret'))
    // ->post('https://zoom.us/oauth/token', [
    //     'grant_type' => 'account_credentials',
    //     'account_id' => config('services.zoom.account_id'),
    // ]);
    $response = Http::withOptions(['verify' => false])
    ->asForm()
    ->withBasicAuth(config('services.zoom.client_id'), config('services.zoom.client_secret'))
    ->post('https://zoom.us/oauth/token', [
        'grant_type' => 'account_credentials',
        'account_id' => config('services.zoom.account_id'),
    ]);


//dd($response->json());


        // $response = Http::withOptions(['verify' => false])
        // ->asForm()
        // ->withBasicAuth(config('services.zoom.client_id'), config('services.zoom.client_secret'))
        // ->post('https://zoom.us/oauth/token', [
        //     'grant_type' => 'account_credentials',
        //     'account_id' => config('services.zoom.account_id'),
        // ]);
        // echo json_encode($response);
        // print_r(value: $response->json());
        // die();

        return $response->json()['access_token'];
    }

    public function createMeeting($data)
    {
        $token = $this->getAccessToken();

        // $response = Http::withToken($token)->post('https://api.zoom.us/v2/users/me/meetings', [
        //     'topic' => $topic,
        //     'type' => 2, // scheduled meeting
        //     'start_time' => now()->addMinutes(10)->toIso8601String(),
        //     'duration' => 30,
        //     'timezone' => 'UTC',
        //     'settings' => [
        //         'host_video' => true,
        //         'participant_video' => true,
        //         'join_before_host' => false,
        //     ],
        // ]);
        try {

            $startTime = Carbon::parse($data['date'], 'America/Argentina/Buenos_Aires')
                   ->format('Y-m-d\TH:i:s');
            $response = Http::withOptions(['verify' => false])
            ->withToken($token)
            ->post('https://api.zoom.us/v2/users/me/meetings', [
                "topic" => $data['title'],
                "type" => 2,
                "start_time" => $startTime,
                "duration" => 30,
                "timezone" => "America/Argentina/Buenos_Aires",
                "settings" => [
                    "approval_type" => 0, // auto-approve
                    "registration_type" => 1,
                    "registrants_email_notification" => true, // ✅ this ensures Zoom sends emails
                ]

            ]);

            return json_encode(array('status' => 'Success','details' => $response->json()));
            // return response()->json([
            //     'status' => 'Success',
            //     'details' => $response->json()
            // ], 200);
            
            //return $response->json();

        }
        catch (\Throwable $e) {
           
           echo json_encode(array('status' => 'fail','details' => null));
            // return response()->json([
            //     'status' => 'fail',
            //     'details' => null
            // ], 200);
            
        }
        
    }

    public function editMeeting($data)
    {
        $token = $this->getAccessToken();

        // $response = Http::withToken($token)->post('https://api.zoom.us/v2/users/me/meetings', [
        //     'topic' => $topic,
        //     'type' => 2, // scheduled meeting
        //     'start_time' => now()->addMinutes(10)->toIso8601String(),
        //     'duration' => 30,
        //     'timezone' => 'UTC',
        //     'settings' => [
        //         'host_video' => true,
        //         'participant_video' => true,
        //         'join_before_host' => false,
        //     ],
        // ]);
        try {
            
            $startTime = Carbon::parse($data['date'], 'America/Argentina/Buenos_Aires')
                       ->toIso8601String(); // include offset for Zoom
            $meetingId = $data['meeting_id'];
            $response = Http::withOptions(['verify' => false])
                ->withToken($token)
                ->patch("https://api.zoom.us/v2/meetings/{$meetingId}", [
                    "topic" => $data['title'],
                    "type" => 2,
                    "start_time" => $startTime,
                    "duration" => 30,
                    "timezone" => "America/Argentina/Buenos_Aires",
                ]);
            
            if ($response->status() === 204) {
                return json_encode(array('status' => 'Success','details' => $response->json()));
            }
            else{
                 echo json_encode(array('status' => 'fail','details' => null));
            }

           
            
            // return response()->json([
            //     'status' => 'Success',
            //     'details' => $response->json()
            // ], 200);
            
            //return $response->json();

        }
        catch (\Throwable $e) {
           
           echo json_encode(array('status' => 'fail','details' => null));
            // return response()->json([
            //     'status' => 'fail',
            //     'details' => null
            // ], 200);
            
        }
        
    }

    public function addRegistrants($user){

        $token = $this->getAccessToken();
        $response = Http::withOptions(['verify' => false])
            ->withToken($token)
            ->post("https://api.zoom.us/v2/meetings/{$meetingId}/registrants", [
                "email" => "jane.doe@example.com",
                "first_name" => "Jane",
                "last_name" => "Doe",
            ]);

        dd($response->json());

    }

}
