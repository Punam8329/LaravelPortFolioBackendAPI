<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessages;

class AdminContactMessageController extends Controller
{
    //
    // GET ALL CONTACT MESSAGES
    public function index()
    {
        $messages = ContactMessages::where('user_id', auth()->user()->id)->get();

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
