<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUsSection;
use Illuminate\Support\Facades\Validator;

class AdminAboutUsController extends Controller
{
    // 🔹 Get all sections
    public function index()
    {
        $sections = AboutUsSection::where('user_id', auth()->user()->id)->first();
        return response()->json(['status' => 1, 'data' => $sections]);
    }

    // 🔹 Show single section
    public function show($user_id)
    {
        $section = AboutUsSection::where('user_id', $user_id)->first();
        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Section not found'], 404);
        }
        return response()->json(['status' => 1, 'data' => $section]);
    }

    // 🔹 Create section
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'badge_label' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
            'button_text' => 'nullable|string|max:255',
            'total_experience' => 'required|integer|min:0',
            'projects_completed' => 'required|integer|min:0',
            'happy_clients' => 'required|integer|min:0',
            'banner_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();
        $data['user_id'] = $request->user_id;
        $data['created_by'] = auth()->user()->id;

        // Upload banner image
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/about_us'), $filename);
            $data['banner_image'] = 'uploads/about_us/' . $filename;
        }

        // $data['created_by'] = auth()->id();
        // $data['user_id'] = auth()->id();
        
        $section = AboutUsSection::create($data);

        return response()->json(['status' => 1, 'message' => 'About Us section created successfully', 'data' => $section]);
    }

    // 🔹 Update section
    public function update(Request $request, $user_id)
    {
        $section = AboutUsSection::where('user_id', $user_id)->first();
        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Section not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'badge_label' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
            'button_text' => 'nullable|string|max:255',
            'total_experience' => 'required|integer|min:0',
            'projects_completed' => 'required|integer|min:0',
            'happy_clients' => 'required|integer|min:0',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        // Update banner image
        if ($request->hasFile('banner_image')) {
            // Delete old image if exists
            if ($section->banner_image && file_exists(public_path($section->banner_image))) {
                unlink(public_path($section->banner_image));
            }

            $file = $request->file('banner_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/about_us'), $filename);
            $data['banner_image'] = 'uploads/about_us/' . $filename;
        }

        $section->where('user_id', $user_id);
        $section->update($data);

        return response()->json(['status' => 1, 'message' => 'About Us section updated successfully', 'data' => $section]);
    }

    // 🔹 Delete section
    public function destroy($id)
    {
        $section = AboutUsSection::find($id);
        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Section not found'], 404);
        }

        // Delete image if exists
        if ($section->banner_image && file_exists(public_path($section->banner_image))) {
            unlink(public_path($section->banner_image));
        }

        $section->delete();

        return response()->json(['status' => 1, 'message' => 'About Us section deleted successfully']);
    }
}
