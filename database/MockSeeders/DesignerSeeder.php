<?php

namespace Database\MockSeeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DesignerSeeder extends Seeder
{
    public const SKILL_LEVELS = ['Beginner', 'Intermediate','Advanced', 'Expert'];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::transaction(function() {
            $users = DB::table('users')->where('username', '!=', 'admin')->where('username', '!=', 'guest')->whereNotNull(['username', 'first_name'])->limit(30)->orderBy('id')->get();

            $users->each(function($user) {
                $designer = [
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->first_name.($user->last_name ? ' '.$user->last_name : ''),
                    'title' => 'Freelance',
                    'url' => 'https://www.example.com',
                    'email' => $user->email,
                    'phone' => fake()->e164PhoneNumber(),
                    'about' => fake()->paragraphs(mt_rand(3, 5), true),
                    'socialLinks' => json_encode([
                        ['name' => 'Facebook', 'link' => 'https://www.facebook.com'],
                        ['name' => 'Instagram', 'link' => 'https://www.instagram.com'],
                        ['name' => 'Linkedin', 'link' => 'https://www.linkedin.com'],
                        ['name' => 'Twitter', 'link' => 'https://www.twitter.com'],
                    ]),
                    'websites' => json_encode([
                        ['name' => 'Example', 'url' => 'https://www.example.com'],
                    ]),
                    'address' => fake()->address(),
                    'portfolio' => $this->builPortfiolio(),
                    'categories' => $this->buildCategories(),
                    'languages' => $this->buildLanguages(),
                    'education' => $this->buildEducation(),
                    'software' => $this->buildSoftware(),
                    'experience' => $this->buildExperiences(),
                ];

                DB::table('designers')->insert($designer);
            });
        });
    }

    public function builPortfiolio (): string
    {
        $portfolios = [];
        $numOfPortfolio = mt_rand(1, 5);

        for ($i=0; $i < $numOfPortfolio; $i++) {
            $portfolios[] = [
                'title' => fake()->words(mt_rand(1, 4), true),
                'description' => fake()->paragraphs(mt_rand(1, 2), true),
                'links' => [],
                'clientName' => fake()->firstName().' '.fake()->lastName(),
                'images' => [],
                'year' => mt_rand(2000, 2022)
            ];
        }

        return json_encode($portfolios);
    }

    public function buildCategories (): string
    {
        $categories = [];

        $availableCategories = ['Computer', 'Nature', 'Designs', 'Christmas', 'Events', 'Programming', 'Development', 'Music', 'Photography', 'Minimalist'];
        $pickedCategories = array_rand($availableCategories, mt_rand(2, 5));

        foreach ($pickedCategories as $category) {
            $categories[] = [
                'name' => $availableCategories[$category]
            ];
        }

        return json_encode($categories);
    }

    public function buildLanguages (): string
    {
        $languages = [];

        $availableLanguages = ['English', 'Czech', 'Slovak', 'Zulu', 'Arabic', 'French', 'Japanese', 'Chinese', 'Korean', 'Filipino', 'Hungarian', 'German', 'Afrikaans', 'Swahili', 'Swedish'];
        $fluencies = [
            'Elementary Proficiency',
            'Limited Working Proficiency',
            'Professional Working Proficiency',
            'Full Professional Proficiency',
            'Native / Bilingual Proficiency'
        ];
        $pickedLanguages = array_rand($availableLanguages, mt_rand(2, 6));

        foreach ($pickedLanguages as $language) {
            $fluency = $fluencies[array_rand($fluencies)];

            $languages[] = [
                'name' => $availableLanguages[$language],
                'fluency' => $fluency
            ];
        }

        return json_encode($languages);
    }

    public function buildEducation (): string
    {
        $educations = [];

        $numOfEdus = mt_rand(2, 4);

        for ($i=0; $i < $numOfEdus; $i++) {
            $educations[] = [
                'schoolName' => ucwords(fake()->words(3, true)),
                'fieldOfStudy' => fake()->sentences(mt_rand(1, 3), true),
                'yearFinished' => mt_rand(2022 - (($i + 1) * 4), 2022 - (4 * $i))
            ];
        }

        return json_encode($educations);
    }

    public function buildSoftware (): string
    {
        $softwares = [];

        $availableSoftwares = ['Photoshop', 'Adobe Premiere', 'Lightroom', 'GIMP', 'Luminar Neo', 'Canva', 'InkScape', 'Pixir', 'DaVinci Resolve', 'Lightworks', 'InShot'];
        $pickedSoftwares = array_rand($availableSoftwares, mt_rand(2, 7));

        foreach ($pickedSoftwares as $software) {
            $softwares[] = [
                'name' => $availableSoftwares[$software],
                'skill' => $this::SKILL_LEVELS[mt_rand(0, 3)]
            ];
        }

        return json_encode($softwares);
    }

    public function buildExperiences (): string
    {
        $experiences = [];

        $availableXPs = ['DLSR', 'Mirrorless', 'Photo Editing', 'Video Editing', 'Printing', 'Film Development'];
        $pickedXPs = array_rand($availableXPs, mt_rand(2, 5));

        foreach ($pickedXPs as $xp) {
            $experiences[] = [
                'toolName' => $availableXPs[$xp],
                'level' => $this::SKILL_LEVELS[mt_rand(0, 3)],
                'years' => mt_rand(1, 10)
            ];
        }

        return json_encode($experiences);
    }
}
