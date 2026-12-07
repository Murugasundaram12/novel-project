<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\GeneralSetting;
use App\Models\Page;
use Illuminate\Database\Seeder;

class NavigationSeeder extends Seeder
{
    /**
     * Run the database seeds for Navigation.
     */
    public function run(): void
    {
        // 1. General Settings
        $settings = GeneralSetting::getSettings();
        $settings->update([
            'show_home_link' => 1,
            'menu_limit' => 8,
        ]);

        // 2. Ensure Categories have menu orders and visibility
        $categories = Category::where('parent_id', 0)->orderBy('id')->get();
        foreach ($categories as $index => $cat) {
            $cat->update([
                'category_order' => $index + 1,
                'show_on_menu' => 1,
            ]);
        }

        // 3. Seed Sample Static Pages (Page Type = 'page')
        Page::updateOrCreate(
            ['slug' => 'about-us'],
            [
                'lang_id' => 1,
                'title' => 'எங்களைப் பற்றி (About Us)',
                'description' => 'தமிழ் நாவல்கள் ஹப் - தமிழ் இலக்கியத்தை டிஜிட்டல் தளத்தில் வாசகர்களிடம் கொண்டு சேர்க்கும் நவீன தளம்.',
                'content' => '<h3>தமிழ் நாவல்கள் ஹப் (Tamil Novels Hub) தளத்திற்கு வரவேற்கிறோம்!</h3>
                <p>எமது தளம் தமிழ் எழுத்தாளர்களின் படைப்புகளை உலகெங்கும் உள்ள தமிழ் வாசகர்களுக்கு உயர்தர 3D வாசிப்பு அனுபவத்துடன் வழங்கும் நோக்கத்துடன் உருவாக்கப்பட்டுள்ளது.</p>
                <p>வரலாற்று நாவல்கள், தொடர்கதைகள், காதல் மற்றும் உணர்வு நாவல்கள், கிரைம் திரில்லர் மற்றும் மல்டிமீடியா வினாடி வினாக்கள் என அனைத்து வடிவங்களையும் வாசகர்கள் ஒரே இடத்தில் வாசித்து மகிழலாம்.</p>',
                'page_order' => 6,
                'visibility' => 1,
                'parent_id' => 0,
                'location' => 'main',
                'page_type' => 'page',
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'contact-us'],
            [
                'lang_id' => 1,
                'title' => 'தொடர்புக்கு (Contact Us)',
                'description' => 'எங்களை தொடர்பு கொள்ள வேண்டிய முகவரி மற்றும் விவரங்கள்.',
                'content' => '<h3>எங்களை தொடர்பு கொள்ள:</h3>
                <p>உங்கள் நாவல்கள், ஆலோசனைகள் அல்லது கருத்துக்களை எங்களுக்கு அனுப்ப விரும்பினால் கீழே உள்ள மின்னஞ்சல் வழியே தொடர்பு கொள்ளலாம்.</p>
                <ul>
                    <li><strong>மின்னஞ்சல்:</strong> contact@sujachandrannovels.com</li>
                    <li><strong>வாட்ஸ்அப் உதவி:</strong> +91 98765 43210</li>
                    <li><strong>நேரம்:</strong> திங்கள் - சனி (காலை 9:00 முதல் மாலை 6:00 வரை)</li>
                </ul>',
                'page_order' => 7,
                'visibility' => 1,
                'parent_id' => 0,
                'location' => 'main',
                'page_type' => 'page',
            ]
        );

        // 4. Seed Sample Custom Links (Page Type = 'link')
        Page::updateOrCreate(
            ['title' => 'நேரலை போட்டிகள் (Competitions)'],
            [
                'lang_id' => 1,
                'slug' => 'competitions-hub',
                'link' => '/competitions',
                'page_order' => 8,
                'visibility' => 1,
                'parent_id' => 0,
                'location' => 'main',
                'page_type' => 'link',
            ]
        );

        Page::updateOrCreate(
            ['title' => 'எழுத்தாளர் களம் (Authors Hub)'],
            [
                'lang_id' => 1,
                'slug' => 'authors-hub',
                'link' => '/authors',
                'page_order' => 9,
                'visibility' => 1,
                'parent_id' => 0,
                'location' => 'main',
                'page_type' => 'link',
            ]
        );

        // Also add English translations for Lang ID = 2
        Page::updateOrCreate(
            ['slug' => 'about-us-en'],
            [
                'lang_id' => 2,
                'title' => 'About Us',
                'description' => 'Tamil Novels Hub - Premium 3D novel reading platform for readers worldwide.',
                'content' => '<h3>Welcome to Tamil Novels Hub</h3><p>We are a dedicated literary platform offering serials, historical epics, and interactive quizzes.</p>',
                'page_order' => 6,
                'visibility' => 1,
                'parent_id' => 0,
                'location' => 'main',
                'page_type' => 'page',
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'contact-us-en'],
            [
                'lang_id' => 2,
                'title' => 'Contact Us',
                'description' => 'Get in touch with Suja Chandran Novels team.',
                'content' => '<h3>Contact Support</h3><p>Email: contact@sujachandrannovels.com</p>',
                'page_order' => 7,
                'visibility' => 1,
                'parent_id' => 0,
                'location' => 'main',
                'page_type' => 'page',
            ]
        );
    }
}

