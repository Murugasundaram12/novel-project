<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. தொடர்கதைகள் (Serial Novels)
        $parent1 = Category::updateOrCreate(
            ['name_slug' => 'thodar-kathaigal'],
            [
                'lang_id' => 1,
                'name' => 'தொடர்கதைகள்',
                'parent_id' => 0,
                'description' => 'தமிழ் தொடர்கதைகள் மற்றும் அத்தியாயங்கள்',
                'keywords' => 'தொடர்கதைகள், tamil serial stories',
                'color' => '#8b5cf6',
                'block_type' => 'block-1',
                'category_order' => 1,
                'show_at_homepage' => true,
                'show_on_menu' => true,
            ]
        );

        // Subcategories for தொடர்கதைகள்
        Category::updateOrCreate(
            ['name_slug' => 'ongoing-stories'],
            [
                'lang_id' => 1,
                'name' => 'ஆன் கோயிங் கதைகள்',
                'parent_id' => $parent1->id,
                'description' => 'தற்போது வெளியாகும் ஆன்-கோயிங் தொடர்கள்',
                'keywords' => 'ongoing tamil novels',
                'color' => $parent1->color,
                'block_type' => null,
                'category_order' => 1,
                'show_at_homepage' => false,
                'show_on_menu' => true,
            ]
        );

        Category::updateOrCreate(
            ['name_slug' => 'completed-stories'],
            [
                'lang_id' => 1,
                'name' => 'முழு கதைகள் (Completed)',
                'parent_id' => $parent1->id,
                'description' => 'முழுமையாக முடிவடைந்த நாவல்கள்',
                'keywords' => 'completed tamil novels',
                'color' => $parent1->color,
                'block_type' => null,
                'category_order' => 2,
                'show_at_homepage' => false,
                'show_on_menu' => true,
            ]
        );

        // 2. வரலாற்று நாவல்கள் (Historical Epics)
        $parent2 = Category::updateOrCreate(
            ['name_slug' => 'historical-novels'],
            [
                'lang_id' => 1,
                'name' => 'வரலாற்று நாவல்கள்',
                'parent_id' => 0,
                'description' => 'பொன்னியின் செல்வன் போன்ற தமிழ் வரலாற்று நாவல்கள்',
                'keywords' => 'வரலாற்று நாவல்கள், ponniyin selvan, historical',
                'color' => '#10b981',
                'block_type' => 'block-2',
                'category_order' => 2,
                'show_at_homepage' => true,
                'show_on_menu' => true,
            ]
        );

        Category::updateOrCreate(
            ['name_slug' => 'chola-history'],
            [
                'lang_id' => 1,
                'name' => 'சோழர் வரலாறு',
                'parent_id' => $parent2->id,
                'description' => 'சோழ பேரரசு தொடர்பான நாவல்கள்',
                'keywords' => 'chola historical novels',
                'color' => $parent2->color,
                'block_type' => null,
                'category_order' => 1,
                'show_at_homepage' => false,
                'show_on_menu' => true,
            ]
        );

        // 3. காதல் தொடர் & குடும்பக் கதைகள் (Romance)
        $parent3 = Category::updateOrCreate(
            ['name_slug' => 'romance-novels'],
            [
                'lang_id' => 1,
                'name' => 'காதல் நாவல்கள்',
                'parent_id' => 0,
                'description' => 'மனதை மயக்கும் உணர்வுபூர்வமான காதல் நாவல்கள்',
                'keywords' => 'காதல் கதைகள், love romance tamil novels',
                'color' => '#f43f5e',
                'block_type' => 'block-3',
                'category_order' => 3,
                'show_at_homepage' => true,
                'show_on_menu' => true,
            ]
        );

        // 4. மர்மம் & துப்பறியும் நாவல்கள் (Thriller)
        $parent4 = Category::updateOrCreate(
            ['name_slug' => 'thriller-novels'],
            [
                'lang_id' => 1,
                'name' => 'மர்மம் & துப்பறியும் புதினம்',
                'parent_id' => 0,
                'description' => 'சுவாரஸ்யமான கிரைம் & த்ரில்லர் நாவல்கள்',
                'keywords' => 'tamil crime thrillers, suspense novels',
                'color' => '#06b6d4',
                'block_type' => 'block-4',
                'category_order' => 4,
                'show_at_homepage' => true,
                'show_on_menu' => true,
            ]
        );

        // 5. அறிவியல் புதினம் (Sci-Fi)
        $parent5 = Category::updateOrCreate(
            ['name_slug' => 'sci-fi-novels'],
            [
                'lang_id' => 1,
                'name' => 'அறிவியல் புதினம் (Sci-Fi)',
                'parent_id' => 0,
                'description' => 'எதிர்கால தொழில்நுட்பம் மற்றும் சாகச கதைகள்',
                'keywords' => 'tamil sci-fi, science fiction novels',
                'color' => '#f59e0b',
                'block_type' => 'block-5',
                'category_order' => 5,
                'show_at_homepage' => true,
                'show_on_menu' => true,
            ]
        );
    }
}

