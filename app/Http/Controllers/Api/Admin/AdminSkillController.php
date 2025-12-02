<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\MySkillSection;
use App\Models\MySkillListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminSkillController extends Controller
{
    //
    // ---------------------------------------------
    // LIST (GET ALL)
    // ---------------------------------------------
    public function index()
    {
        $data = MySkillSection::with('skills')->where('user_id', auth()->user()->id)->first();
        return response()->json(['status' => 1, 'data' => $data]);
    }

    // ---------------------------------------------
    // SHOW SINGLE
    // ---------------------------------------------
    public function show($user_id)
    {
        $section = MySkillSection::with('skills')->where('user_id', $user_id)->first();

        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Record not found'], 404);
        }

        return response()->json(['status' => 1, 'data' => $section]);
    }

    // ---------------------------------------------
    // CREATE (Section + Skills + Resume Upload)
    // ---------------------------------------------
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'experience_headline' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',

            'upload_resume' => 'nullable|file|mimes:pdf,doc,docx,png,jpg,webp|max:2048',

            'skills' => 'required|array',
            'skills.*.skill_name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        // Upload Resume
        if ($request->hasFile('upload_resume')) {
            $file = $request->file('upload_resume');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/resume'), $filename);
            $data['upload_resume'] = 'uploads/resume/' . $filename;
        }

        // Save Section
        $section = MySkillSection::create([
            'user_id' => $request->user_id,
            'heading' => $request->heading,
            'description' => $request->description,
            'experience_headline' => $request->experience_headline,
            'button_text' => $request->button_text,
            'upload_resume' => $data['upload_resume'] ?? null
        ]);

        // Save Skills
        foreach ($request->skills as $skill) {
            MySkillListing::create([
                'my_skill_section_id' => $section->id,
                'skill_name' => $skill['skill_name']
            ]);
        }

        return response()->json([
            'status' => 1,
            'message' => 'Skill section created successfully',
            'data' => $section->load('skills')
        ]);
    }

    // ---------------------------------------------
    // UPDATE (Section + Skill Update + Resume Replace)
    // ---------------------------------------------
    public function update(Request $request, $user_id)
    {
        $section = MySkillSection::where('user_id', $user_id)->first();

        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Record not found'], 404);
        }

        // Validation
        $validator = Validator::make($request->all(), [
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'experience_headline' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',

            'upload_resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',

            'skills' => 'required|array',
            'skills.*.skill_name' => 'required|string|max:255',
            'skills.*.id' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        // Update section
        $section->heading = $request->heading;
        $section->description = $request->description;
        $section->experience_headline = $request->experience_headline;
        $section->button_text = $request->button_text;

        // Replace resume
        if ($request->hasFile('upload_resume')) {
            if ($section->upload_resume && file_exists(public_path($section->upload_resume))) {
                unlink(public_path($section->upload_resume));
            }

            $file = $request->file('upload_resume');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/resume'), $filename);

            $section->upload_resume = 'uploads/resume/' . $filename;
        }

        $section->save();

        // Skills update logic
        $keep_ids = [];

        foreach ($request->skills as $skill) {
            if (isset($skill['id'])) {
                // Update existing skill
                $existing = MySkillListing::find($skill['id']);
                if ($existing) {
                    $existing->update([
                        'skill_name' => $skill['skill_name']
                    ]);
                    $keep_ids[] = $existing->id;
                }
            } else {
                // Add new skill
                $new = MySkillListing::create([
                    'my_skill_section_id' => $section->id,
                    'skill_name' => $skill['skill_name']
                ]);
                $keep_ids[] = $new->id;
            }
        }

        // Delete removed skills
        MySkillListing::where('my_skill_section_id', $section->id)
            ->whereNotIn('id', $keep_ids)
            ->delete();

        return response()->json([
            'status' => 1,
            'message' => 'Skill section updated successfully',
            'data' => $section->load('skills')
        ]);
    }

    // ---------------------------------------------
    // DELETE SECTION (Auto deletes skills + resume)
    // ---------------------------------------------
    public function destroy($id)
    {
        $section = MySkillSection::find($id);

        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Record not found'], 404);
        }

        if ($section->upload_resume && file_exists(public_path($section->upload_resume))) {
            unlink(public_path($section->upload_resume));
        }

        $section->delete();

        return response()->json(['status' => 1, 'message' => 'Skill section deleted successfully']);
    }
}
