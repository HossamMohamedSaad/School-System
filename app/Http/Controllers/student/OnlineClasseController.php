<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\online_classe;
use Illuminate\Http\Request;
use GuzzleHttp\Client;


class OnlineClasseController extends Controller
{

    
    public function index()
    {
        $online_classes = online_classe::all();
        return view('pages.online_classes.index', compact('online_classes'));
    }


    public function create()
    {
        $Grades = Grade::all();
        return view('pages.online_classes.add', compact('Grades'));
    }
    
    public function indirectCreate()
    {
        $Grades = Grade::all();
        return view('pages.online_classes.indirect', compact('Grades'));
    }


    public function store(Request $request)
    {
        
        try {
        
        $meeting = $this->createMeeting($request);

            online_classe::create([
                'integration' => true,
                'Grade_id' => $request->Grade_id,
                'Classroom_id' => $request->Classroom_id,
                'section_id' => $request->section_id,
                'user_id' => auth()->user()->id,
                'meeting_id' =>$meeting->id,
                'topic' => $request->topic,
                'start_at' => $request->start_time,
                'duration' => $meeting->duration,
                'password' => $meeting->password,
                'start_url' => $meeting->start_url,
                'join_url' => $meeting->join_url,
            ]);
            toastr()->success(trans('messages.success'));
            return redirect()->route('online_classes.index');
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage() ]);
            // return redirect()->back()->with(['error' => $e->getMessage() ,'line'=> $e->getLine() ]);
        }

    }


    public function storeIndirect(Request $request)
    {
        try {
            online_classe::create([
                'integration' => false,
                'Grade_id' => $request->Grade_id,
                'Classroom_id' => $request->Classroom_id,
                'section_id' => $request->section_id,
                'user_id' => auth()->user()->id,
                'meeting_id' => $request->meeting_id,
                'topic' => $request->topic,
                'start_at' => $request->start_time,
                'duration' => $request->duration,
                'password' => $request->password,
                'start_url' => $request->start_url,
                'join_url' => $request->join_url,
            ]);
            toastr()->success(trans('messages.success'));
            return redirect()->route('online_classes.index');
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }

    }

    
    
    
    
   
    public function destroy(Request $request)
    {
        try {

            $info = online_classe::find($request->id);
            
            if($info->integration == true){
                $m = $this->deleteMeeting($request->meeting_id);
               
            }
            

            online_classe::destroy($request->id);
            toastr()->success(trans('messages.success'));
            return redirect()->route('online_classes.index');
            

        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }

    }

    public function deleteMeeting($meetingId)
    {

        $token = $this->getZoomAccessToken();
        $client = new Client();
        $response = $client->delete("https://api.zoom.us/v2/meetings/{$meetingId}", [
            'headers' => [
                'Authorization' => "Bearer {$token}",
                'Content-Type'  => 'application/json',
            ],
        ]);

        if ($response->getStatusCode() === 204) {
            return [
                'success' => true,
                'message' => "Meeting {$meetingId} deleted successfully",
            ];
        }

        return [
            'success' => false,
            'message' => "Failed to delete meeting",
            'status'  => $response->getStatusCode(),
        ];
    }

    function getZoomAccessToken() {
    $client = new Client();
    $response = $client->post('https://zoom.us/oauth/token', [
        'query' => [
            'grant_type' => 'account_credentials',
            'account_id' => env('ZOOM_ACCOUNT_ID'),
        ],
        'auth' => [env('ZOOM_CLIENT_KEY'), env('ZOOM_CLIENT_SECRET')],
    ]);
    
    $data = json_decode($response->getBody(), true);
    return $data['access_token'];
    }
    
    public function createMeeting(Request $request)
    {
    $token = $this->getZoomAccessToken();
    
    $client = new \GuzzleHttp\Client();
    $response = $client->post('https://api.zoom.us/v2/users/me/meetings', [
        'headers' => [
            'Authorization' => "Bearer {$token}",
            'Content-Type'  => 'application/json',
        ],
        'json' => [
            'topic'      => $request->topic,
            'type'       => 2, // scheduled
            'start_time' => $request->start_time,
            // 'start_time' => now()->addMinutes(30)->toIso8601String(),
            'duration'   => $request->duration,
            'timezone'   => 'Africa/Cairo',
            // 'password'   => '123456',
        ],
    ]);
    // return response(json_decode$response->getBody());
    $meeting = json_decode($response->getBody());
    return ($meeting);
    }
}
