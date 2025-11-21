<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactSection;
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
            // 'user_id'          => 'required|exists:users,id',
            'heading'          => 'required|string|max:255',
            'description'      => 'nullable|string',
            'button_text'      => 'nullable|string|max:255',
            'footer_title' => 'nullable|string',
            'footer_description' => 'nullable|string',
            'footer_phone'     => 'nullable|string|max:50',
            'footer_email'     => 'nullable|email|max:255',
            'footer_location'  => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();
        $data['user_id'] = auth()->user()->id;

        $message = ContactSection::create($data);

        return response()->json([
            'status'  => true,
            'message' => 'Contact section created successfully!',
            'data'    => $message
        ], 201);
    }

    // GET SINGLE MESSAGE
    public function show($id)
    {
        $message = ContactSection::find($id);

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
    public function update(Request $request, $id)
    {
        $section = ContactSection::find($id);
        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Section not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            // 'user_id'          => 'required|exists:users,id',
            'heading'          => 'required|string|max:255',
            'description'      => 'nullable|string',
            'button_text'      => 'nullable|string|max:255',
            
            'footer_title' => 'nullable|string',
            'footer_description' => 'nullable|string',
            'footer_phone'     => 'nullable|string|max:50',
            'footer_email'     => 'nullable|email|max:255',
            'footer_location'  => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        // $section = ContactSection::find($id);

        if (!$section) {
            return response()->json(['status' => false, 'message' => 'Contact section not found'], 404);
        }

        $section->where('user_id', auth()->user()->id)->update($request->all());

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
