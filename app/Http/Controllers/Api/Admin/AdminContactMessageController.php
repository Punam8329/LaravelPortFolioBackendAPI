<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessages;

class AdminContactMessageController extends Controller
{
    //
    // GET ALL CONTACT MESSAGES
    // public function index()
    // {
    //     $messages = ContactMessages::with([
    //         'user:id,first_name,last_name,email,phone',
    //         'heroBanner:emp_id,user_id'
    //     ])->get();

    //     return response()->json([
    //         'status' => 1,
    //         'data'   => $messages
    //     ]);
    // }


    public function index()
    {
        $messages = ContactMessages::with([
            'user:id,first_name,last_name,email,phone',
            'user.heroBanner:user_id,emp_id' // <-- Fetch emp_id
        ])
        ->get()
        ->map(function ($msg) {
            return [
                'id'            => $msg->id,
                'first_name'    => $msg->first_name ?? ($msg->user->first_name ?? null),
                'last_name'     => $msg->last_name ?? ($msg->user->last_name ?? null),
                'email'         => $msg->email ?? ($msg->user->email ?? null),
                'contact_number'    => $msg->contact_number,
                'message'       => $msg->message,
                'read_status'   => $msg->read_status,
                'emp_id'        => $msg->user->heroBanner->emp_id ?? null,   // <-- Returned here
                'created_at'    => $msg->created_at?->format('Y-m-d'),
            ];
        });

        return response()->json([
            'status' => true,
            'data'   => $messages
        ]);
    }


    // unread the record
    public function unread(Request $request, $id){

        $message = ContactMessages::find($id);
        $message->read_status = 0;
        $message->save();

        return response()->json([
            'status' => 1,
            'message' => 'Message Unread'
        ]);
 
    }
}
