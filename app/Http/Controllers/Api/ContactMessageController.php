<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessages;
use Illuminate\Support\Facades\Validator;

class ContactMessageController extends Controller
{
    //
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'            => 'required|exists:users,id',
            // 'contact_section_id' => 'required|exists:contact_sections,id',
            'first_name'         => 'required|string|max:255',
            'last_name'          => 'nullable|string|max:255',
            'email'              => 'required|email',
            'contact_number'     => 'required|string|max:20',
            'message'            => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        $message = ContactMessages::create($data);

        return response()->json([
            'status'  => 1,
            'message' => 'Message submitted successfully!',
            'data'    => $message
        ], 201);
    }

}
