<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroBanner;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AdminHeroBannerController extends Controller
{
    // 🔹 GET all hero banners
    public function index()
    {
        
        $banners = HeroBanner::where('user_id', auth()->user()->id)->first();
        
        return response()->json(['status' => 1, 'data' => $banners]);
    }

    // 🔹 GET single hero banner by ID
    public function show($user_id)
    {
        $banner = HeroBanner::where('user_id', $user_id)->first();

        if (!$banner) {
            return response()->json(['status' => 0, 'message' => 'Hero banner not found'], 404);
        }

        return response()->json(['status' => 1, 'data' => $banner]);
    }

    // 🔹 ADD new hero banner
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'emp_id' => 'required|unique:hero_banners',

            'heading' => 'required|string|max:255',
            'subheading' => 'required|string|max:1000',
            'description' => 'required|string|max:1000',

            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

            'twitter' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'reddit' => 'nullable|string|max:255',

            // if button text is not null then modal_video is required
            'button_text' => 'nullable|string|max:255',
            'modal_video' => 'nullable|file|mimes:mp4,webm,avi,png,jpg,jpeg,webp|max:13048',
        
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        // check exixt or not
        $check = HeroBanner::where('emp_id', $request->emp_id)->first();
        if($check){
            return response()->json(['status' => 0, 'message'=> "Employee code already exist", 'errors' => "Employee code already exist"], 422);
        }

        $user = new User;
        // check email exist
        $userData = User::where('email', $request->emp_id.'@gmail.com')->first();
        if($userData){
            return response()->json(['status' => 0, 'message'=> "Employee code already exist", 'errors' => "Employee code already exist"], 422);
        }
        
        $user['first_name'] = "abc";
        $user['last_name'] = "xyz";
        $user['phone'] = "0987654321";
        $user['password'] = bcrypt('Abc@1234');
        $user['email'] = $request->emp_id.'@gmail.com';
        $user->save();

        $data['user_id'] = $user->id;

        // Upload banner image if exists
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/banners'), $filename);
            $data['banner_image'] = 'uploads/banners/' . $filename;
        }

        // if button is is not null then upload modal video is required
        if ($request->button_text || $request->button_text != '' || $request->button_text != null) {

            // Upload modal video if exists
            if ($request->hasFile('modal_video')) {
                $file = $request->file('modal_video');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/videos'), $filename);
                $data['modal_video'] = 'uploads/videos/' . $filename;
            }else {
                return response()->json(['status' => 0, 'message' => 'Modal video is required if button text is not null'], 422);
            }
        } 

        $banner = HeroBanner::create($data);

        return response()->json(['status' => 1, 'message' => 'Hero banner created successfully', 'data' => $banner]);
    }

    // 🔹 UPDATE existing hero banner
    public function update(Request $request, $user_id)
    {
        $banner = HeroBanner::where('user_id', $user_id)->first();

        if (!$banner) {
            return response()->json(['status' => 0, 'message' => 'Hero banner not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'emp_id' => 'required|string|unique:hero_banners,emp_id,' . $banner->id . ',id',

            'heading' => 'required|string|max:255',
            'subheading' => 'required|string|max:1000',
            'description' => 'required|string|max:1000',

            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3048',

            'twitter' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'reddit' => 'nullable|string|max:255',

            'button_text' => 'nullable|string|max:255',
            'modal_video' => 'nullable|file|mimes:mp4,webm,avi,png,jpg,jpeg,webp|max:13048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        // 🔹 Handle Banner Image Update
        if ($request->hasFile('banner_image')) {
            // Delete old image if exists
            if ($banner->banner_image && file_exists(public_path($banner->banner_image))) {
                unlink(public_path($banner->banner_image));
            }

            $file = $request->file('banner_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/banners'), $filename);
            $data['banner_image'] = 'uploads/banners/' . $filename;
        }

        // 🔹 Handle Modal Video if Button Text is present
        // Check if button_text is provided (not NULL and not empty string)
        if ($request->button_text && !empty($request->button_text) && $request->button_text != null) {

            // If new video uploaded
            if ($request->hasFile('modal_video')) {

                // delete old video
                if (!empty($banner->modal_video) && file_exists(public_path($banner->modal_video))) {
                    unlink(public_path($banner->modal_video));
                }

                $file = $request->file('modal_video');
                $filename = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('uploads/videos'), $filename);

                $data['modal_video'] = 'uploads/videos/' . $filename;

            } elseif (empty($banner->modal_video)) {
                // Require video ONLY IF banner has no existing video
                return response()->json([
                    'status' => 0,
                    'message' => 'Modal video is required when button text is provided'
                ], 422);
            }
        }

        $banner->update($data);

        return response()->json(['status' => 1, 'message' => 'Hero banner updated successfully', 'data' => $banner]);
    }

    // 🔹 DELETE hero banner
    public function destroy($id)
    {
        $banner = HeroBanner::find($id);

        if (!$banner) {
            return response()->json(['status' => 0, 'message' => 'Hero banner not found'], 404);
        }

        // 🔹 Delete banner image if exists
        if (!empty($banner->banner_image) && file_exists(public_path($banner->banner_image))) {
            unlink(public_path($banner->banner_image));
        }

        // 🔹 Delete modal video if exists
        if (!empty($banner->modal_video) && file_exists(public_path($banner->modal_video))) {
            unlink(public_path($banner->modal_video));
        }

        // 🔹 Delete record from database
        $banner->delete();

        return response()->json([
            'status' => 1,
            'message' => 'Hero banner deleted successfully'
        ]);
    }

}
