<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroBanner;
use App\Models\AboutUsSection;
use App\Models\ExpertiseSection;
use App\Models\ExpertiseCategory;
use App\Models\MySkillSection;
use App\Models\MySkillListing;
use App\Models\ProjectsSection;
use App\Models\ProjectsList;
use App\Models\ContactSection;
use App\Models\ContactMessages;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class HeroBannerController extends Controller
{
    // Get Hero Banner by User
    public function show($emp_id)
    {
        
        $data['banner'] = HeroBanner::where('emp_id', $emp_id)->first();
        $data['about_us'] = AboutUsSection::where('user_id', $data['banner']->user_id)->first();
        $data['experties'] = ExpertiseSection::with('categories')->where('user_id', $data['banner']->user_id)->get();
        $data['my_skills'] = MySkillSection::with('skills')->where('user_id', $data['banner']->user_id)->get();
        $data['projects'] = ProjectsSection::with('projects')->where('user_id', $data['banner']->user_id)->get();
        $data['contact'] = ContactSection::where('user_id', $data['banner']->user_id)->first();
        $data['user'] = User::where('id', $data['banner']->user_id)->first();

        return response()->json([
            'status' => 1,
            'message' => 'Data fetched successfully.',
            'data' => $data
        ]);

        if (!$banner) {
            return response()->json(['status' => 0, 'message' => 'No banner found for this user.'], 404);
        }

        return response()->json(['status' => 1, 'data' => $banner]);
    }

    // Store Hero Banner
    // public function store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'user_id' => 'required|exists:users,id',
    //         'heading' => 'required|string|max:255',
    //         'subheading' => 'nullable|string|max:255',
    //         'description' => 'nullable|string',
    //         'facebook' => 'nullable|url',
    //         'twitter' => 'nullable|url',
    //         'instagram' => 'nullable|url',
    //         'linkedin' => 'nullable|url',
    //         'reddit' => 'nullable|url',
    //         'button_text' => 'nullable|string|max:255',
    //         'banner_image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
    //         'modal_video' => 'nullable|file|mimes:mp4,mov,avi|max:10240',
    //     ]);

    //     // Extra Validation: If button_text is entered, modal_video is required
    //     $validator->after(function ($validator) use ($request) {
    //         if (!empty($request->button_text) && !$request->hasFile('modal_video')) {
    //             $validator->errors()->add('modal_video', 'Modal video is required when button text is provided.');
    //         }
    //     });

    //     if ($validator->fails()) {
    //         return response()->json(['errors' => $validator->errors()], 422);
    //     }

    //     $data = $request->all();

    //     // Handle banner image upload
    //     if ($request->hasFile('banner_image')) {
    //         $path = $request->file('banner_image')->store('uploads/banner_images', 'public');
    //         $data['banner_image'] = $path;
    //     }

    //     // Handle modal video upload
    //     if ($request->hasFile('modal_video')) {
    //         $videoPath = $request->file('modal_video')->store('uploads/modal_videos', 'public');
    //         $data['modal_video'] = $videoPath;
    //     }

    //     $heroBanner = HeroBanner::create($data);

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Hero banner created successfully.',
    //         'data' => $heroBanner
    //     ]);
    // }

    // // Update Hero Banner
    // public function update(Request $request, $id)
    // {
    //     $heroBanner = HeroBanner::find($id);

    //     if (!$heroBanner) {
    //         return response()->json(['status' => false, 'message' => 'Banner not found'], 404);
    //     }

    //     $validator = Validator::make($request->all(), [
    //         'heading' => 'nullable|string|max:255',
    //         'subheading' => 'nullable|string|max:255',
    //         'description' => 'nullable|string',
    //         'facebook' => 'nullable|url',
    //         'twitter' => 'nullable|url',
    //         'instagram' => 'nullable|url',
    //         'linkedin' => 'nullable|url',
    //         'reddit' => 'nullable|url',
    //         'button_text' => 'nullable|string|max:255',
    //         'banner_image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
    //         'modal_video' => 'nullable|file|mimes:mp4,mov,avi|max:10240',
    //     ]);

    //     $validator->after(function ($validator) use ($request) {
    //         if (!empty($request->button_text) && !$request->hasFile('modal_video')) {
    //             $validator->errors()->add('modal_video', 'Modal video is required when button text is provided.');
    //         }
    //     });

    //     if ($validator->fails()) {
    //         return response()->json(['errors' => $validator->errors()], 422);
    //     }

    //     $data = $request->all();

    //     // Replace image if new uploaded
    //     if ($request->hasFile('banner_image')) {
    //         if ($heroBanner->banner_image && Storage::disk('public')->exists($heroBanner->banner_image)) {
    //             Storage::disk('public')->delete($heroBanner->banner_image);
    //         }
    //         $data['banner_image'] = $request->file('banner_image')->store('uploads/banner_images', 'public');
    //     }

    //     // Replace video if new uploaded
    //     if ($request->hasFile('modal_video')) {
    //         if ($heroBanner->modal_video && Storage::disk('public')->exists($heroBanner->modal_video)) {
    //             Storage::disk('public')->delete($heroBanner->modal_video);
    //         }
    //         $data['modal_video'] = $request->file('modal_video')->store('uploads/modal_videos', 'public');
    //     }

    //     $heroBanner->update($data);

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Hero banner updated successfully.',
    //         'data' => $heroBanner
    //     ]);
    // }


    // Experties section and category store
    // ✅ Create section with multiple categories
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categories' => 'required|array|min:1',
            'categories.*.category_name' => 'required|string|max:255',
            'categories.*.category_description' => 'nullable|string',
            'categories.*.category_logo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // Create main section
        $section = ExpertiseSection::create([
            'heading' => $request->heading,
            'description' => $request->description,
        ]);

        // Loop and save each category
        foreach ($request->categories as $index => $categoryData) {
            $logoPath = null;

            if (isset($categoryData['category_logo']) && $categoryData['category_logo'] instanceof \Illuminate\Http\UploadedFile) {
                $logoPath = $categoryData['category_logo']->store('uploads/category_logos', 'public');
            }

            ExpertiseCategory::create([
                'expertise_section_id' => $section->id,
                'category_name' => $categoryData['category_name'],
                'category_description' => $categoryData['category_description'] ?? null,
                'category_logo' => $logoPath,
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Expertise section created successfully.',
            'data' => $section->load('categories')
        ]);
    }
}
