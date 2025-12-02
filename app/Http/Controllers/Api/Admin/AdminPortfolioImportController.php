<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use Illuminate\Support\Facades\Validator;

use App\Models\User;
use App\Models\HeroBanner;
use App\Models\AboutUsSection;
use App\Models\ExpertiseSection;
use App\Models\ExpertiseCategory;
use App\Models\MySkillSection;
use App\Models\MySkillListing;
use App\Models\ProjectsSection;
use App\Models\ProjectsList;
use App\Models\ContactSection;

class AdminPortfolioImportController extends Controller
{
    //

    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        $file = $request->file('file');

        // Read Excel rows as array
        $rows = Excel::toArray([], $file)[0];
        if (!$rows || count($rows) < 2) {
            return response()->json(['status' => 0, 'message' => 'File is empty or invalid format'], 400);
        }

        // Get header row and normalize keys
        $headers = array_map('strtolower', $rows[0]);
        unset($rows[0]); // remove header row

        foreach ($rows as $row) {
         
            $formatted = array_change_key_case(array_combine($headers, $row), CASE_LOWER);
            
            // check employee ID record exists
            $existingRecord = $this->checkAlreadyExist($formatted['emp_id']);

            // Get mapped user_id if exists 
            $user_id = $existingRecord ? $existingRecord->user_id : null;

            // Create or update user
            $user = $this->createUser($formatted, $user_id);

            $createPortfolio = $this->createPortfolio($user, $formatted); //insert data into HeroBanner
            $AboutUsSectionCreateOrSave = $this->AboutUsSectionCreateOrSave($user, $formatted); //insert data into AboutUsSection
            $ExpertiesCreateOrSave = $this->ExpertiesCreateOrSave($user, $formatted); //insert data into ExpertiseSection and ExpertiseCategory
            $this->MySkillSectionCreateOrSave($user, $formatted); //insert data into MySkillSection & MySkillListing
            $this->ProjectsSectionCreateOrSave($user, $formatted); //insert data into ProjectsSection and ProjectsList
            $this->ContactSectionCreateOrSave($user, $formatted); //insert data into ContactSection
            
        }

        return response()->json([
            'status' => 1,
            'message' => 'Portfolio Imported Successfully!'
        ], 200);
    }

    // check employee id already exixt or not 
    private function checkAlreadyExist($emp_id)
    {
        return HeroBanner::where('emp_id', trim($emp_id))->first();
    }

    // check already have user or not from email if not then create user first if yes then update
    private function createUser($formatted, $existingUserId = NULL)
    {
        
        $query = User::where('email', $formatted['email']);

        // If existing user ID found, prioritize matching that user
        if ($existingUserId) {
            $query->where('id', $existingUserId);
        }

        $user = $query->first();

        if (!$user) {
            $user = new User();
            $user->password = bcrypt('Abc@1234');
            $user->role = 'user';
        }

        // Update shared fields
        $user->first_name = $formatted['first_name'] ?? null;
        $user->last_name = $formatted['last_name'] ?? null;
        $user->phone = $formatted['phone'] ?? null;
        $user->email = $formatted['email'] ?? null;

        $user->save();

        return $user;
    }

    // create portfolio
    public function createPortfolio($user, $formatted)
    {
        // check usr_id and emp_id already exixt or not , if yes then update else create
        $heroBanner = HeroBanner::where('user_id', $user->id)->where('emp_id', $formatted['emp_id'])->first();

        if ($heroBanner) {
            $heroBanner->heading = $formatted['heading'];
            $heroBanner->subheading = $formatted['job_role'];
            $heroBanner->description = $formatted['summary'];
            $heroBanner->twitter = $formatted['twitter'];
            $heroBanner->reddit = $formatted['reddit'];
            $heroBanner->linkedin = $formatted['linkedin'];
            $heroBanner->instagram = $formatted['instagram'];
            $heroBanner->button_text = "Connect with Me";

            $heroBanner->save();
        } else {
            $heroBanner = new HeroBanner();
            $heroBanner->user_id = $user->id;
            $heroBanner->emp_id = $formatted['emp_id'];

            $heroBanner->heading = $formatted['heading'];
            $heroBanner->subheading = $formatted['job_role'];
            $heroBanner->description = $formatted['summary'];
            $heroBanner->twitter = $formatted['twitter'];
            $heroBanner->reddit = $formatted['reddit'];
            $heroBanner->linkedin = $formatted['linkedin'];
            $heroBanner->instagram = $formatted['instagram'];
            $heroBanner->button_text = "Connect with Me";

            $heroBanner->created_by = auth()->user()->id;    
            $heroBanner->save();
        }

    }

    // create AboutUsSection
    public function AboutUsSectionCreateOrSave($user, $formatted)
    {
        AboutUsSection::updateOrCreate(
            ['user_id' => $user->id], // find by user

            // update or insert these fields
            [
                'badge_label'         => $formatted['badge_label'] ?? "I'm Professional",
                'heading'             => $formatted['Profession_in'] ?? null,
                'description'         => $formatted['profession_description'] ?? null,
                'button_text'         => $formatted['button_text'] ?? "View Projects",
                'total_experience'    => $formatted['total_experience'] ?? 0,
                'projects_completed'  => $formatted['completed_projects'] ?? 0,
                'happy_clients'       => $formatted['happy_clients'] ?? 0,
                'created_by'          => auth()->id(),
            ]
        );
    }

    // create ExpertiseSection
    public function ExpertiesCreateOrSave($user, $formatted)
    {
        $expertiseSection = ExpertiseSection::updateOrCreate(
            ['user_id' => $user->id],
            [
                'heading'     => 'Area Of Expertise',
                'description' => $formatted['experties_description'] ?? null,
            ]
        );
        
        $data = $this->saveExpertiseCategories($expertiseSection, $formatted);
        return [$expertiseSection, $data];
    }


    // create ExpertiseCategory
    private function saveExpertiseCategories($expertiseSection, $formatted)
    {
        $importedCategoryNames = [];

        foreach ($formatted as $key => $value) {

            if (str_starts_with($key, 'experties_category_') && !empty($value)) {

                $index = str_replace('experties_category_', '', $key);
                $descriptionKey = "experties_description_$index";

                $categoryName = $value;
                $importedCategoryNames[] = $categoryName; // track imported values

                // update or create category
                ExpertiseCategory::updateOrCreate(
                    [
                        'expertise_section_id' => $expertiseSection->id,
                        'category_name'        => $categoryName
                    ],
                    [
                        'category_description' => $formatted[$descriptionKey] ?? null
                    ]
                );
            }
        }

        /** ---------------------------------
         * DELETE categories not in Excel file
         * --------------------------------- */
        ExpertiseCategory::where('expertise_section_id', $expertiseSection->id)
            ->whereNotIn('category_name', $importedCategoryNames)
            ->delete();
    }

    
    // create MySkillSection
    public function MySkillSectionCreateOrSave($user, $formatted)
    {
        $mySkillSection = MySkillSection::updateOrCreate(
            ['user_id' => $user->id],
            [
                'heading'         => "My Skills",
                'description'     => $formatted['skill_description'] ?? "I combine creativity and technical expertise to craft impactful digital experiences. Every project reflects precision, innovation, and attention to detail.",
                'experience_headline' => "I have ".$formatted['total_experience']."+ Years of Working Experience" ?? "",
                'button_text' => 'Download My Resume',
            ]
        );

        $this->saveSkillsListing($mySkillSection, $formatted);
    }


    // create MySkillListing
    private function saveSkillsListing($mySkillSection, $formatted)
    {
        $importedSkillNames = [];

        foreach ($formatted as $key => $value) {

            // Match only keys like skill_1, skill_2, skill_10 etc.
            if (preg_match('/^skill_\d+$/', $key) && !empty($value)) {

                $skillName = trim($value);
                $importedSkillNames[] = $skillName;

                MySkillListing::updateOrCreate(
                    [
                        'my_skill_section_id' => $mySkillSection->id,
                        'skill_name'          => $skillName,
                    ],
                    []
                );
            }
        }

        // Remove skills that are no longer in Excel
        MySkillListing::where('my_skill_section_id', $mySkillSection->id)
            ->whereNotIn('skill_name', $importedSkillNames)
            ->delete();
    }

    // create ProjectsSection
    public function ProjectsSectionCreateOrSave($user, $formatted)
    {
        $projectsSection = ProjectsSection::updateOrCreate(
            ['user_id' => $user->id],
            [
                'heading'         => "My Projects",
                'description'     => $formatted['project_description'] ?? null,
                'button_text'     => $formatted['button_text'] ?? "View Projects",
            ]
        );

        $this->saveProjectsListing($projectsSection, $formatted);
    }

    public function saveProjectsListing($projectsSection, $formatted)
    {
        $importedProjectNames = [];

        foreach ($formatted as $key => $value) {

            if (str_starts_with($key, 'project_name_') && !empty($value)) {

                $index = str_replace('project_name_', '', $key);
                $projectName = $value;
                $importedProjectNames[] = $projectName;

                $urlKey = "project_url_$index";
                $countryKey = "project_country_$index";
                $descriptionKey = "project_description_$index";

                ProjectsList::updateOrCreate(
                    [
                        'projects_section_id' => $projectsSection->id,
                        'project_name' => $projectName
                    ],
                    [
                        'project_url' => $formatted[$urlKey] ?? null,
                        'project_country' => $formatted[$countryKey] ?? null,
                        'project_description' => $formatted[$descriptionKey] ?? null,
                    ]
                );
            }
        }

        /** ---------------------------------
         * DELETE skills not in Excel file
         * --------------------------------- */
        ProjectsList::where('projects_section_id', $projectsSection->id)
            ->whereNotIn('project_name', $importedProjectNames)
            ->delete();
    }

    public function ContactSectionCreateOrSave($user, $formatted){

        if($formatted['footer_title'] && $formatted['footer_description']){

            ContactSection::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'heading'         => "Get In Touch Today!",
                    'description'     => "Feel free to reach out for collaborations, inquiries, or any questions.",
                    'button_text'     => $formatted['footer_button_text'] ?? "Send Message",
                    'footer_title'    => $formatted['footer_title'] ?? '',
                    'footer_description' => $formatted['footer_description'] ?? '',
                    'footer_email' => $formatted['email'] ?? '',
                    'footer_phone' => $formatted['phone'] ?? '',
                    'footer_location' => $formatted['location'] ?? '',
                ]
            );
        }
    }

    public function exportTemplate(Request $request)
    {
        // Choose file type: default Excel
        $format = $request->query('type', 'xlsx'); // xlsx or csv

        // File name
        $fileName = "portfolio_template." . $format;

        // Headings only (you can modify)
        $headings = [
            [
                'emp_id',
                'first_name',
                'last_name',
                'email',
                'phone',
                'location',

                'heading',
                'job_role',
                'summary',
                'twitter',
                'instagram',
                'linkedin',
                'reddit',

                'Profession_in',
                'profession_description',
                'total_experience',
                'completed_projects',
                'happy_clients',

                'experties_description',
                'experties_category_1',
                'experties_description_1',
                'experties_category_2',
                'experties_description_2',
                'experties_category_3',
                'experties_description_3',
                
                'skill_description',
                'skill_1',
                'skill_2',
                'skill_3',
                'skill_4',
                'skill_5',

                'Projects_description',
                'project_name_1',
                'project_url_1',
                'project_country_1',
                'project_description_1',
                'project_name_2',
                'project_url_2',
                'project_country_2',
                'project_description_2',
                'project_name_3',
                'project_url_3',
                'project_country_3',
                'project_description_3',
                
                'footer_title',
                'footer_description'
            ]
        ];

        // Class inside same method
        $export = new class($headings) implements FromArray {
            protected $data;
            public function __construct(array $data) { $this->data = $data; }
            public function array(): array { return $this->data; }
        };

        return Excel::download($export, $fileName);
    }

}
