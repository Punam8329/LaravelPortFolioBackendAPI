<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExpertiseSection;
use App\Models\ExpertiseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminExpertiseController extends Controller
{
    //
    // ------------------------------------------------------
    // GET ALL Sections with Categories
    // ------------------------------------------------------
    public function index()
    {
        $sections = ExpertiseSection::with('categories')->where('user_id', auth()->user()->id)->first();

        return response()->json([
            'status' => 1,
            'data' => $sections
        ]);
    }

    // ------------------------------------------------------
    // GET SINGLE Section
    // ------------------------------------------------------
    public function show($user_id)
    {
        $section = ExpertiseSection::with('categories')->where('user_id', $user_id)->first();

        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Record not found'], 404);
        }

        return response()->json(['status' => 1, 'data' => $section]);
    }

    // ------------------------------------------------------
    // CREATE Section + Multiple Categories
    // ------------------------------------------------------
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',

            // categories array
            'categories' => 'required|array',
            'categories.*.category_name' => 'required|string|max:255',
            'categories.*.category_description' => 'nullable|string',
            'categories.*.category_logo' => 'nullable|file|mimes:jpg,jpeg,png,webp',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        // Save Section
        $section = ExpertiseSection::create([
            'user_id' => $request->user_id,
            'heading' => $request->heading,
            'description' => $request->description
        ]);

        // Save Categories
        foreach ($request->categories as $cat) {
            $data = [
                'expertise_section_id' => $section->id,
                'category_name' => $cat['category_name'],
                'category_description' => $cat['category_description'] ?? ''
            ];

            if (isset($cat['category_logo'])) {
                $file = $cat['category_logo'];
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/expertise'), $filename);
                $data['category_logo'] = 'uploads/expertise/' . $filename;
            }

            ExpertiseCategory::create($data);
        }

        return response()->json([
            'status' => 1,
            'message' => 'Expertise section created.',
            'data' => $section->load('categories')
        ]);
    }

    // ------------------------------------------------------
    // UPDATE Section + Categories
    // ------------------------------------------------------
    public function update(Request $request, $user_id)
    {
        $section = ExpertiseSection::where('user_id', $user_id)->first();

        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Record not found'], 404);
        }

        // Update section
        $section->update([
            'heading' => $request->heading,
            'description' => $request->description
        ]);

        // store received category IDs
        $received_ids = [];

        if ($request->has('categories')) {

            foreach ($request->categories as $cat) {

                // IF category has ID → update existing
                if (isset($cat['id']) && !empty($cat['id'])) {

                    $category = ExpertiseCategory::find($cat['id']);
                    if ($category) {
                        $received_ids[] = $cat['id']; // mark as keep

                        // Update name & description
                        $category->category_name = $cat['category_name'];
                        $category->category_description = $cat['category_description'] ?? '';

                        // Update logo
                        if (isset($cat['category_logo'])) {

                            // Delete old logo
                            if ($category->category_logo && file_exists(public_path($category->category_logo))) {
                                unlink(public_path($category->category_logo));
                            }

                            $file = $cat['category_logo'];
                            $filename = time() . '_' . $file->getClientOriginalName();
                            $file->move(public_path('uploads/expertise'), $filename);

                            $category->category_logo = 'uploads/expertise/' . $filename;
                        }

                        $category->save();
                    }

                } else {
                    // NEW CATEGORY ADD

                    $data = [
                        'expertise_section_id' => $section->id,
                        'category_name' => $cat['category_name'],
                        'category_description' => $cat['category_description'] ?? ''
                    ];

                    if (isset($cat['category_logo'])) {
                        $file = $cat['category_logo'];
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $file->move(public_path('uploads/expertise'), $filename);
                        $data['category_logo'] = 'uploads/expertise/' . $filename;
                    }

                    $new = ExpertiseCategory::create($data);
                    $received_ids[] = $new->id; // add new ID to keep list
                }
            }
        }

        // GET categories that are removed
        $to_delete = ExpertiseCategory::where('expertise_section_id', $section->id)
            ->whereNotIn('id', $received_ids)
            ->get();

        // DELETE removed categories + logos
        foreach ($to_delete as $item) {

            if ($item->category_logo && file_exists(public_path($item->category_logo))) {
                unlink(public_path($item->category_logo));
            }

            $item->delete();
        }

        return response()->json([
            'status' => 1,
            'message' => 'Expertise section updated successfully.',
            'data' => $section->load('categories')
        ]);
    }

    // ------------------------------------------------------
    // DELETE Section (Auto deletes categories)
    // ------------------------------------------------------
    public function destroy($id)
    {
        $section = ExpertiseSection::find($id);

        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Record not found'], 404);
        }

        $section->delete();

        return response()->json(['status' => 1, 'message' => 'Record deleted successfully']);
    }
}
