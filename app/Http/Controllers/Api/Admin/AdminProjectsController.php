<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectsSection;
use App\Models\ProjectsList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminProjectsController extends Controller
{
    //
     // ---------------------------------------------
    // GET ALL
    // ---------------------------------------------
    public function index()
    {
        $data = ProjectsSection::with('projects')->where('user_id', auth()->user()->id)->first();
        return response()->json(['status' => 1, 'data' => $data]);
    }

    // ---------------------------------------------
    // GET ONE
    // ---------------------------------------------
    public function show($user_id)
    {
        $data = ProjectsSection::with('projects')->where('user_id', $user_id)->first();

        if (!$data) {
            return response()->json(['status' => 0, 'message' => 'Record not found'], 404);
        }

        return response()->json(['status' => 1, 'data' => $data]);
    }

    // ---------------------------------------------
    // CREATE
    // ---------------------------------------------
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',

            'projects' => 'required|array',
            'projects.*.project_name' => 'required|string|max:255',
            'projects.*.project_image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8048',
            'projects.*.project_url' => 'nullable|string|max:255',
            'projects.*.project_country' => 'nullable|string|max:255',
            'projects.*.project_description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        // Create Section
        $section = ProjectsSection::create([
            'user_id' => $request->user_id, //auth()->user()->id,
            'heading' => $request->heading,
            'description' => $request->description,
            'button_text' => $request->button_text,
        ]);

        // Create Project List
        foreach ($request->projects as $project) {

            $data = [
                'projects_section_id' => $section->id,
                'project_name' => $project['project_name'],
                'project_url' => $project['project_url'] ?? null,
                'project_country' => $project['project_country'] ?? null,
                'project_description' => $project['project_description'] ?? null,
            ];

            if (isset($project['project_image'])) {
                $file = $project['project_image'];
                $filename = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('uploads/projects'), $filename);
                $data['project_image'] = 'uploads/projects/'.$filename;
            }

            ProjectsList::create($data);
        }

        return response()->json([
            'status' => 1,
            'message' => 'Projects section created successfully',
            'data' => $section->load('projects')
        ]);
    }

    // ---------------------------------------------
    // UPDATE
    // ---------------------------------------------
    public function update(Request $request, $user_id)
    {
        $section = ProjectsSection::where('user_id', $user_id)->first();

        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Record not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',

            'projects' => 'required|array',
            'projects.*.project_name' => 'required|string|max:255',
            'projects.*.project_image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8048',
            'projects.*.project_url' => 'nullable|string|max:255',
            'projects.*.project_country' => 'nullable|string|max:255',
            'projects.*.project_description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        $section->where('user_id', $user_id);
        // Update Section
        $section->update([
            'heading' => $request->heading,
            'description' => $request->description,
            'button_text' => $request->button_text,
        ]);

        $keep_ids = [];

        foreach ($request->projects as $project) {

            // UPDATE EXISTING
            if (isset($project['id'])) {
                $existing = ProjectsList::find($project['id']);
                if ($existing) {
                    $keep_ids[] = $existing->id;

                    $existing->project_name = $project['project_name'];
                    $existing->project_url = $project['project_url'] ?? null;
                    $existing->project_country = $project['project_country'] ?? null;
                    $existing->project_description = $project['project_description'] ?? null;

                    // Image Update
                    if (isset($project['project_image'])) {
                        if ($existing->project_image && file_exists(public_path($existing->project_image))) {
                            unlink(public_path($existing->project_image));
                        }

                        $file = $project['project_image'];
                        $filename = time().'_'.$file->getClientOriginalName();
                        $file->move(public_path('uploads/projects'), $filename);
                        $existing->project_image = 'uploads/projects/'.$filename;
                    }

                    $existing->save();
                }

            } else {
                // ADD NEW PROJECT
                $data = [
                    'projects_section_id' => $section->id,
                    'project_name' => $project['project_name'],
                    'project_url' => $project['project_url'] ?? null,
                    'project_country' => $project['project_country'] ?? null,
                    'project_description' => $project['project_description'] ?? null,
                ];

                if (isset($project['project_image'])) {
                    $file = $project['project_image'];
                    $filename = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads/projects'), $filename);
                    $data['project_image'] = 'uploads/projects/'.$filename;
                }

                $new = ProjectsList::create($data);
                $keep_ids[] = $new->id;
            }
        }

        // DELETE REMOVED PROJECTS
        $delete_projects = ProjectsList::where('projects_section_id', $section->id)
            ->whereNotIn('id', $keep_ids)
            ->get();

        foreach ($delete_projects as $item) {
            if ($item->project_image && file_exists(public_path($item->project_image))) {
                unlink(public_path($item->project_image));
            }
            $item->delete();
        }

        return response()->json([
            'status' => 1,
            'message' => 'Projects section updated successfully',
            'data' => $section->load('projects')
        ]);
    }

    // ---------------------------------------------
    // DELETE
    // ---------------------------------------------
    public function destroy($id)
    {
        $section = ProjectsSection::find($id);

        if (!$section) {
            return response()->json(['status' => 0, 'message' => 'Record not found'], 404);
        }

        // delete all project images
        foreach ($section->projects as $p) {
            if ($p->project_image && file_exists(public_path($p->project_image))) {
                unlink(public_path($p->project_image));
            }
        }

        $section->delete();

        return response()->json([
            'status' => 1,
            'message' => 'Projects section deleted successfully'
        ]);
    }

}
