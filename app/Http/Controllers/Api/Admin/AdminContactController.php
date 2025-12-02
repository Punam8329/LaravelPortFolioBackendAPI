<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactSection;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class AdminContactController extends Controller
{
    //
    // GET ALL CONTACT MESSAGES
    public function index()
    {
        $messages = ContactSection::where('user_id', auth()->user()->id)->first();

        return response()->json([
            'status' => true,
            'data'   => $messages
        ]);
    }

    // ADD NEW CONTACT MESSAGE
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'          => 'required|exists:users,id',
            'heading'          => 'required|string|max:255',
            'description'      => 'nullable|string',
            'button_text'      => 'nullable|string|max:255',
            'footer_title'     => 'nullable|string',
            'footer_description' => 'nullable|string',
            'footer_phone'     => 'required|string|max:50',
            'footer_email'     => 'required|email|max:255',
            'footer_location'  => 'required|string',
            'first_name'       => 'required|string',
            'last_name'        => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        // Save or update ContactSection
        $message = ContactSection::updateOrCreate(
            ['user_id' => $request->user_id], // search by user
            $request->except(['first_name', 'last_name']) // update this data
        );

        // Update user name
        User::where('id', $request->user_id)->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Contact section saved successfully!',
            'data'    => $message->load('user:id,first_name,last_name,email,phone')
        ], 201);
    }

    // GET SINGLE MESSAGE
    public function show($user_id)
    {
        $message = ContactSection::where('user_id', $user_id)
                ->with('user:id,first_name,last_name,email,phone')
                ->first();

        if (!$message) {
            return response()->json([
                'status' => false,
                'message' => 'Message not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $message
        ]);
    }

    // UPDATE A MESSAGE
    public function update(Request $request, $user_id)
    {
        $section = ContactSection::where('user_id', $user_id)->first();
        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Section not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'user_id'          => 'required|exists:users,id',
            'heading'          => 'required|string|max:255',
            'description'      => 'nullable|string',
            'button_text'      => 'nullable|string|max:255',
            
            'footer_title' => 'nullable|string',
            'footer_description' => 'nullable|string',
            'footer_phone'     => 'required|string|max:50',
            'footer_email'     => 'required|email|max:255',
            'footer_location'  => 'required|string',
            'first_name'       => 'required|string', // accepted but not saved
            'last_name'        => 'required|string',  // accepted but not saved
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        // $section = ContactSection::find($id);

        if (!$section) {
            return response()->json(['status' => false, 'message' => 'Contact section not found'], 404);
        }

        $data = $request->except(['first_name', 'last_name']); // remove before saving
        $section->where('user_id', $user_id)->update($data);

        User::where('id', $user_id)->update(['first_name'=> $request->first_name, 'last_name' => $request->last_name ]);

        return response()->json([
            'status'  => true,
            'message' => 'Contact section updated successfully!',
            'data'    => $section
        ]);
    }

    // DELETE MESSAGE
    public function destroy($id)
    {
        $message = ContactSection::find($id);

        if (!$message) {
            return response()->json([
                'status' => false,
                'message' => 'Message not found'
            ], 404);
        }

        $message->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Message deleted successfully!'
        ]);
    }

}
