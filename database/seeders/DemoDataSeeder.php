<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\GalleryItem;
use App\Models\GeneralSetting;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\PostQuizAnswer;
use App\Models\PostQuizQuestion;
use App\Models\PostQuizResult;
use App\Models\Reaction;
use App\Models\SortedListItem;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure General Settings
        GeneralSetting::updateOrCreate(
            ['id' => 1],
            [
                'comment_system' => 1,
                'comment_approval_system' => 1,
                'post_format_article' => 1,
                'post_format_gallery' => 1,
                'post_format_sorted_list' => 1,
                'post_format_video' => 1,
                'post_format_audio' => 1,
                'post_format_trivia_quiz' => 1,
                'post_format_personality_quiz' => 1,
            ]
        );

        // 2. Ensure Author / Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'சுஜா சந்திரன் (Suja Chandran)',
                'username' => 'sujachandran',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'status' => 1,
                'avatar' => 'images/sujachandran-avatar.svg',
                'about_me' => 'பிரபல தமிழ் நாவலாசிரியர் மற்றும் எழுத்தாளர். கற்பனை, காதல் மற்றும் வரலாற்று தொடர்களின் படைப்பாளி.',
                'author_slug' => 'sujachandran',
            ]
        );

        // Update about_me and avatar if needed
        $adminUser->update([
            'name' => 'சுஜா சந்திரன்',
            'username' => 'sujachandran',
            'role' => 'admin',
            'avatar' => 'images/sujachandran-avatar.svg',
            'about_me' => 'பிரபல தமிழ் நாவலாசிரியர் மற்றும் எழுத்தாளர். கற்பனை, காதல் மற்றும் வரலாற்று தொடர்களின் படைப்பாளி.',
        ]);

        $regularUser = User::firstOrCreate(
            ['email' => 'tharik@gmail.com'],
            [
                'name' => 'தாரிக் அகமது (Tharik)',
                'username' => 'tharik',
                'password' => bcrypt('password'),
                'role' => 'user',
                'status' => 1,
            ]
        );

        // 3. SEED CATEGORIES & SUBCATEGORIES
        // Category 1: தொடர்கதைகள் (Serial Novels)
        $cat1 = Category::updateOrCreate(
            ['name_slug' => 'thodar-kathaigal'],
            [
                'lang_id' => 1,
                'name' => 'தொடர்கதைகள்',
                'parent_id' => 0,
                'description' => 'வாராந்திர தமிழ் மெகா தொடர்கதைகள் மற்றும் புதிய அத்தியாயங்கள்.',
                'keywords' => 'தொடர்கதைகள், tamil serial stories, novels online',
                'color' => '#8b5cf6',
                'block_type' => 'block-1',
                'category_order' => 1,
                'show_at_homepage' => 1,
                'show_on_menu' => 1,
            ]
        );

        $sub1_1 = Category::updateOrCreate(
            ['name_slug' => 'ongoing-stories'],
            [
                'lang_id' => 1,
                'name' => 'ஆன்-கோயிங் கதைகள் (Ongoing)',
                'parent_id' => $cat1->id,
                'description' => 'தற்போது விறுவிறுப்பாக வெளிவரும் தொடர்கள்.',
                'keywords' => 'ongoing serials, tamil novels',
                'color' => $cat1->color,
                'block_type' => null,
                'category_order' => 1,
                'show_at_homepage' => 0,
                'show_on_menu' => 1,
            ]
        );

        $sub1_2 = Category::updateOrCreate(
            ['name_slug' => 'completed-stories'],
            [
                'lang_id' => 1,
                'name' => 'முழு கதைகள் (Completed)',
                'parent_id' => $cat1->id,
                'description' => 'முழுமையாக முடிவடைந்த நாவல்களின் தொகுப்பு.',
                'keywords' => 'completed stories',
                'color' => $cat1->color,
                'block_type' => null,
                'category_order' => 2,
                'show_at_homepage' => 0,
                'show_on_menu' => 1,
            ]
        );

        // Category 2: வரலாற்று நாவல்கள் (Historical Epics)
        $cat2 = Category::updateOrCreate(
            ['name_slug' => 'historical-novels'],
            [
                'lang_id' => 1,
                'name' => 'வரலாற்று நாவல்கள்',
                'parent_id' => 0,
                'description' => 'சோழ, பாண்டிய, சேர சாம்ராஜ்யங்களின் வீரமும் தியாகமும் நிறைந்த வரலாற்று புதினங்கள்.',
                'keywords' => 'வரலாற்று நாவல்கள், ponniyin selvan, historical epics',
                'color' => '#10b981',
                'block_type' => 'block-2',
                'category_order' => 2,
                'show_at_homepage' => 1,
                'show_on_menu' => 1,
            ]
        );

        $sub2_1 = Category::updateOrCreate(
            ['name_slug' => 'chola-history'],
            [
                'lang_id' => 1,
                'name' => 'சோழர் வரலாறு & காவியங்கள்',
                'parent_id' => $cat2->id,
                'description' => 'சோழ பேரரசு, பொன்னியின் செல்வன் மற்றும் வந்தியத்தேவன் சாகசங்கள்.',
                'keywords' => 'chola history, ponniyin selvan',
                'color' => $cat2->color,
                'block_type' => null,
                'category_order' => 1,
                'show_at_homepage' => 0,
                'show_on_menu' => 1,
            ]
        );

        $sub2_2 = Category::updateOrCreate(
            ['name_slug' => 'pandya-history'],
            [
                'lang_id' => 1,
                'name' => 'பாண்டியர் சாம்ராஜ்யம்',
                'parent_id' => $cat2->id,
                'description' => 'மதுரை மாநகர வீர காவியங்கள் மற்றும் பாண்டிய மன்னர்களின் வரலாறு.',
                'keywords' => 'pandya dynasty',
                'color' => $cat2->color,
                'block_type' => null,
                'category_order' => 2,
                'show_at_homepage' => 0,
                'show_on_menu' => 1,
            ]
        );

        // Category 3: காதல் & உணர்வு நாவல்கள் (Romance Novels)
        $cat3 = Category::updateOrCreate(
            ['name_slug' => 'romance-novels'],
            [
                'lang_id' => 1,
                'name' => 'காதல் நாவல்கள்',
                'parent_id' => 0,
                'description' => 'மனதை வருடும் மென்மையான உணர்வுபூர்வமான காதல் மற்றும் குடும்ப கதைகள்.',
                'keywords' => 'காதல் நாவல்கள், romance, love stories',
                'color' => '#f43f5e',
                'block_type' => 'block-3',
                'category_order' => 3,
                'show_at_homepage' => 1,
                'show_on_menu' => 1,
            ]
        );

        $sub3_1 = Category::updateOrCreate(
            ['name_slug' => 'youth-romance'],
            [
                'lang_id' => 1,
                'name' => 'இளமை காதல் (Youth Romance)',
                'parent_id' => $cat3->id,
                'description' => 'கல்லூரி வாழ்க்கை, நவீன காதல் மற்றும் எதிர்பாராத திருப்பங்கள்.',
                'keywords' => 'youth romance, modern love',
                'color' => $cat3->color,
                'block_type' => null,
                'category_order' => 1,
                'show_at_homepage' => 0,
                'show_on_menu' => 1,
            ]
        );

        $sub3_2 = Category::updateOrCreate(
            ['name_slug' => 'family-drama'],
            [
                'lang_id' => 1,
                'name' => 'குடும்ப பந்தங்கள் (Family Drama)',
                'parent_id' => $cat3->id,
                'description' => 'குடும்ப உறவுகளின் பாசப் போராட்டங்கள்.',
                'keywords' => 'family drama',
                'color' => $cat3->color,
                'block_type' => null,
                'category_order' => 2,
                'show_at_homepage' => 0,
                'show_on_menu' => 1,
            ]
        );

        // Category 4: மர்மம் & துப்பறியும் புதினம் (Crime & Thriller)
        $cat4 = Category::updateOrCreate(
            ['name_slug' => 'thriller-novels'],
            [
                'lang_id' => 1,
                'name' => 'மர்மம் & துப்பறியும் புதினம்',
                'parent_id' => 0,
                'description' => 'மூச்சுமுட்டும் சஸ்பென்ஸ், கிரைம் திரில்லர் மற்றும் மர்மப் புதிர்கள்.',
                'keywords' => 'suspense, crime thriller, mystery novels',
                'color' => '#06b6d4',
                'block_type' => 'block-4',
                'category_order' => 4,
                'show_at_homepage' => 1,
                'show_on_menu' => 1,
            ]
        );

        $sub4_1 = Category::updateOrCreate(
            ['name_slug' => 'detective-stories'],
            [
                'lang_id' => 1,
                'name' => 'துப்பறியும் கதைகள் (Detective)',
                'parent_id' => $cat4->id,
                'description' => 'நுணுக்கமான குற்ற ஆய்வுகள் மற்றும் துப்பறியும் கதைகள்.',
                'keywords' => 'detective stories',
                'color' => $cat4->color,
                'block_type' => null,
                'category_order' => 1,
                'show_at_homepage' => 0,
                'show_on_menu' => 1,
            ]
        );

        // Category 5: மல்டிமீடியா & வினாடி வினா (Multimedia & Quizzes)
        $cat5 = Category::updateOrCreate(
            ['name_slug' => 'multimedia-specials'],
            [
                'lang_id' => 1,
                'name' => 'மல்டிமீடியா & வினாடி வினா',
                'parent_id' => 0,
                'description' => 'வீடியோ ஆவணங்கள், குரல்வழி ஆடியோ நாவல்கள் மற்றும் வாசகர் வினாடி வினா போட்டிகள்.',
                'keywords' => 'video, audio, quiz, multimedia novels',
                'color' => '#f59e0b',
                'block_type' => 'block-5',
                'category_order' => 5,
                'show_at_homepage' => 1,
                'show_on_menu' => 1,
            ]
        );

        $sub5_1 = Category::updateOrCreate(
            ['name_slug' => 'video-series'],
            [
                'lang_id' => 1,
                'name' => 'வீடியோ தொடர்கள் (Video Series)',
                'parent_id' => $cat5->id,
                'description' => 'வரலாற்று விளக்க வீடியோக்கள் மற்றும் ஆவணப்படங்கள்.',
                'keywords' => 'video series',
                'color' => $cat5->color,
                'block_type' => null,
                'category_order' => 1,
                'show_at_homepage' => 0,
                'show_on_menu' => 1,
            ]
        );

        $sub5_2 = Category::updateOrCreate(
            ['name_slug' => 'audio-novels'],
            [
                'lang_id' => 1,
                'name' => 'ஆடியோ நாவல்கள் (Audiobooks)',
                'parent_id' => $cat5->id,
                'description' => 'குரல் வடிவில் முழு அத்தியாயங்கள்.',
                'keywords' => 'audiobooks',
                'color' => $cat5->color,
                'block_type' => null,
                'category_order' => 2,
                'show_at_homepage' => 0,
                'show_on_menu' => 1,
            ]
        );

        $sub5_3 = Category::updateOrCreate(
            ['name_slug' => 'reader-quiz'],
            [
                'lang_id' => 1,
                'name' => 'வாசகர் வினாடி வினா (Trivia & Quiz)',
                'parent_id' => $cat5->id,
                'description' => 'நாவல்கள் மற்றும் தமிழ் வரலாறு பற்றிய சுவாரஸ்ய வினாடி வினா.',
                'keywords' => 'tamil quiz, trivia',
                'color' => $cat5->color,
                'block_type' => null,
                'category_order' => 3,
                'show_at_homepage' => 0,
                'show_on_menu' => 1,
            ]
        );

        Category::resetCacheDataOnChange();

        // 4. CREATE COMMON TAGS
        $tagHistory = Tag::firstOrCreate(['tag_slug' => 'history'], ['tag' => 'வரலாறு']);
        $tagPonniyin = Tag::firstOrCreate(['tag_slug' => 'ponniyin-selvan'], ['tag' => 'பொன்னியின்செல்வன்']);
        $tagRomance = Tag::firstOrCreate(['tag_slug' => 'romance'], ['tag' => 'காதல்']);
        $tagVideo = Tag::firstOrCreate(['tag_slug' => 'video'], ['tag' => 'வீடியோ']);
        $tagAudio = Tag::firstOrCreate(['tag_slug' => 'audiobook'], ['tag' => 'Audiobook']);
        $tagQuiz = Tag::firstOrCreate(['tag_slug' => 'quiz'], ['tag' => 'வினாடிவினா']);
        $tagSuja = Tag::firstOrCreate(['tag_slug' => 'sujachandran'], ['tag' => 'சுஜாசந்திரன்']);

        // -------------------------------------------------------------
        // POST 1: ARTICLE FORMAT (Standard Novel Article)
        // -------------------------------------------------------------
        $post1 = Post::updateOrCreate(
            ['title_slug' => 'ponniyin-selvan-vandhiyathevan-payanam'],
            [
                'lang_id' => 1,
                'title' => 'பொன்னியின் செல்வன் - வந்தியத்தேவனின் வீரப் பயணம்',
                'summary' => 'ஆடிப் பெருக்கு நன்னாளில் வீரநாராயண ஏரிக்கரையில் தொடங்கும் வல்லவரையன் வந்தியத்தேவனின் வீர சாகசப் பயணத்தின் சுவாரஸ்ய அறிமுகம்.',
                'keywords' => 'பொன்னியின் செல்வன், வந்தியத்தேவன், கல்கி, சோழர் வரலாறு',
                'category_id' => $cat2->id,
                'subcategory_id' => $sub2_1->id,
                'user_id' => $adminUser->id,
                'post_type' => Post::FORMAT_ARTICLE,
                'content' => '<p class="lead">இளைய பல்லவன் வல்லவரையன் வந்தியத்தேவன், தனது கம்பீரமான புரவியில் ஏறி வடபெண்ணைக் கரையிலிருந்து தஞ்சை நோக்கிய பயணத்தைத் தொடங்கிய அந்த விநாடி, தமிழ் இலக்கிய வரலாற்றின் ஒரு பொன்னான அத்தியாயமாகும்.</p>
                <p>ஆடித் திருநாளன்று வீரநாராயண ஏரியின் கரையில் மக்கள் வெள்ளம் போலத் திரண்டிருந்தனர். எழுபத்து இரண்டு கணவாய்களிலிருந்து நீர் சீறிப் பாய்ந்து வயல்வெளிகளை வளம் கொழிக்கச் செய்து கொண்டிருந்தது. அலைமோதும் அந்த ஏரிக்கரையில், குதிரை மீது கம்பீரமாக அமர்ந்து, வீரமும் துடிப்பும் கொப்பளிக்கும் கண்களோடு சுற்றிலும் பார்த்துக் கொண்டிருந்த இளைஞன்தான் நம் கதாநாயகன் வந்தியத்தேவன்.</p>
                <h3>காஞ்சியிலிருந்து தஞ்சை வரை ரகசிய ஓலை</h3>
                <p>இளவரசர் ஆதித்த கரிகாலன் தஞ்சாவூரிலிருக்கும் தன் தந்தை சுந்தர சோழ மகாராஜாவுக்கும், காதலிக்கத்தக்க தங்கை இளைய பிராட்டி குந்தவைக்கும் அனுப்புவதற்காக இரண்டு அந்தரங்க ஓலைகளை வந்தியத்தேவனிடம் ஒப்படைத்திருந்தார். சோழ சாம்ராஜ்யத்தின் எதிர்காலமே அந்த ஓலைகளில் பொதிந்திருந்தது. வழியில் பழுவேட்டரையர்களின் கண்கள், நந்தினியின் மர்ம மாயவலைகள், பாண்டிய ஆபத்துதவிகளின் சதித் திட்டங்கள் என ஒவ்வொன்றையும் தனது சாதுரியத்தாலும் வாள் வீச்சினாலும் கடந்து செல்வதுதான் அவனது இலக்கு.</p>
                <blockquote>"சோழப் பேரரசின் கொடி தரணியெங்கும் பறக்க வேண்டுமெனில், சூழ்ச்சிகளை வாளினால் மட்டுமல்ல, புத்தி கூர்மையினாலும் தகர்க்க வேண்டும்!"</blockquote>
                <p>கல்கியின் இந்த ஒப்பற்ற வரலாற்று புதினம், ஆயிரம் ஆண்டுகள் கடந்தும் தமிழ் வாசகர்களின் நெஞ்சில் சிம்மாசனம் இட்டு அமர்ந்திருக்கிறது. தொடர்ந்து வரும் அத்தியாயங்களை நமது இணையதளத்தில் படித்து மகிழுங்கள்!</p>',
                'image_default' => 'assets/covers/ponniyin_selvan.svg',
                'image_big' => 'assets/covers/ponniyin_selvan.svg',
                'image_description' => 'வீரநாராயண ஏரிக்கரையில் குதிரை மீது வல்லவரையன் வந்தியத்தேவன்',
                'pageviews' => 1420,
                'need_auth' => 0,
                'is_slider' => 1,
                'is_featured' => 1,
                'is_recommended' => 1,
                'is_breaking' => 1,
                'visibility' => 1,
                'status' => 1,
                'date_published' => now()->subDays(2),
            ]
        );
        $post1->tags()->syncWithoutDetaching([$tagHistory->id, $tagPonniyin->id, $tagSuja->id]);

        Reaction::updateOrCreate(
            ['post_id' => $post1->id],
            [
                're_like' => 64,
                're_love' => 52,
                're_funny' => 2,
                're_angry' => 0,
                're_sad' => 1,
                're_wow' => 38,
            ]
        );

        // Additional Images for Post 1
        PostImage::updateOrCreate(
            ['post_id' => $post1->id, 'image_path' => 'images/cards/card-01.jpg'],
            ['image_default' => 'images/cards/card-01.jpg', 'image_big' => 'images/cards/card-01.jpg']
        );
        PostImage::updateOrCreate(
            ['post_id' => $post1->id, 'image_path' => 'images/cards/card-02.jpg'],
            ['image_default' => 'images/cards/card-02.jpg', 'image_big' => 'images/cards/card-02.jpg']
        );

        // -------------------------------------------------------------
        // POST 2: GALLERY FORMAT (Photo Gallery with Gallery Items)
        // -------------------------------------------------------------
        $post2 = Post::updateOrCreate(
            ['title_slug' => 'chola-empire-historical-gallery-photos'],
            [
                'lang_id' => 1,
                'title' => 'சோழப் பேரரசின் வரலாற்று கலைப்படைப்புகள் & அரிய ஓவியத் தொகுப்பு',
                'summary' => 'தஞ்சை பெரிய கோவில், கங்கை கொண்ட சோழபுரம் சிற்பங்கள் மற்றும் பழைமையான சோழர் ஓவியங்களின் பிரம்மாண்ட புகைப்படத் தொகுப்பு.',
                'keywords' => 'gallery, chola architecture, thirumalai naicker, sculpture',
                'category_id' => $cat2->id,
                'subcategory_id' => $sub2_1->id,
                'user_id' => $adminUser->id,
                'post_type' => Post::FORMAT_GALLERY,
                'content' => '<p>சோழப் பேரரசு வெறும் வாள் முனையில் மட்டும் உலகை வெல்லவில்லை; தங்களது ஈடு இணையற்ற சிற்பக் கலை, ஆலயக் கட்டிடக்கலை மற்றும் தூரிகை ஓவியங்களின் வழியேயும் அழியாத புகழைப் பெற்றது. இப்புகைப்படத் தொகுப்பில் ஆயிரம் ஆண்டுகள் பழைமையான அரிய கலைப்படைப்புகளைக் கண்டு ரசியுங்கள்.</p>',
                'image_default' => 'assets/covers/mazhaimugil.svg',
                'image_big' => 'assets/covers/mazhaimugil.svg',
                'image_description' => 'தஞ்சாவூர் சோழர் காலத்து பிரம்மாண்ட சிற்பக்கலை',
                'pageviews' => 980,
                'need_auth' => 0,
                'is_slider' => 0,
                'is_featured' => 1,
                'is_recommended' => 1,
                'is_breaking' => 0,
                'visibility' => 1,
                'status' => 1,
                'date_published' => now()->subDay(),
            ]
        );
        $post2->tags()->syncWithoutDetaching([$tagHistory->id, $tagPonniyin->id]);

        Reaction::updateOrCreate(
            ['post_id' => $post2->id],
            [
                're_like' => 45,
                're_love' => 38,
                're_funny' => 0,
                're_angry' => 0,
                're_sad' => 0,
                're_wow' => 42,
            ]
        );

        // Seed Gallery Items
        GalleryItem::updateOrCreate(
            ['post_id' => $post2->id, 'item_order' => 1],
            [
                'title' => '1. தஞ்சை பெரிய கோவில் விமானம் (Vimana Architecture)',
                'description' => 'ஒற்றைக் கல்லால் செதுக்கப்பட்ட 80 டன் எடை கொண்ட கும்பமும், வானுயர்ந்த பிரம்மாண்ட ராஜகோபுரமும்.',
                'image_path' => 'images/cards/card-01.jpg',
            ]
        );
        GalleryItem::updateOrCreate(
            ['post_id' => $post2->id, 'item_order' => 2],
            [
                'title' => '2. சோழர் காலத்து சுவரோவியங்கள் (Ancient Frescoes)',
                'description' => 'மூலிகைக் கூட்டு வண்ணங்களால் வரையப்பட்ட ராஜராஜ சோழன் மற்றும் அவரது குரு கருவூர்தேவர் சித்திரம்.',
                'image_path' => 'images/cards/card-02.jpg',
            ]
        );
        GalleryItem::updateOrCreate(
            ['post_id' => $post2->id, 'item_order' => 3],
            [
                'title' => '3. நடராஜர் வெண்கலத் திருமேனி (Chola Bronze Iconography)',
                'description' => 'அணுவின் இயக்கத்தை விவரிக்கும் ஆனந்த தாண்டவ நடராஜர் வெண்கலச் சிலை, உலகத் தரம் வாய்ந்த சிற்பக்கலைக்கு சான்று.',
                'image_path' => 'images/cards/card-03.jpg',
            ]
        );
        GalleryItem::updateOrCreate(
            ['post_id' => $post2->id, 'item_order' => 4],
            [
                'title' => '4. கங்கை கொண்ட சோழபுரம் சிங்கம் குளம் (Lion Well)',
                'description' => 'ராஜேந்திர சோழன் கங்கை வரை சென்று வெற்றிவாகை சூடி அமைத்த கங்கை கொண்ட சோழபுரத்தின் அதிசய சிம்ம முகக் கிணறு.',
                'image_path' => 'images/carousel/carousel-01.png',
            ]
        );

        // -------------------------------------------------------------
        // POST 3: VIDEO FORMAT (Embedded Video & Showcase)
        // -------------------------------------------------------------
        $post3 = Post::updateOrCreate(
            ['title_slug' => 'thanjavur-big-temple-secrets-documentary-video'],
            [
                'lang_id' => 1,
                'title' => 'ராஜராஜ சோழனின் தஞ்சை பெரிய கோவில் ரகசியங்கள் - பிரம்மாண்ட வீடியோ ஆவணம்',
                'summary' => 'ஆயிரம் ஆண்டுகள் நிலைத்து நிற்கும் தஞ்சை பெருவுடையார் ஆலயத்தின் பொறியியல் மர்மங்கள் மற்றும் நிலநடுக்கத்தை தாங்கும் கட்டுமானம் பற்றிய முழு வீடியோ தொகுப்பு.',
                'keywords' => 'video, thanjavur big temple, chola secrets, documentary',
                'category_id' => $cat5->id,
                'subcategory_id' => $sub5_1->id,
                'user_id' => $adminUser->id,
                'post_type' => Post::FORMAT_VIDEO,
                'content' => '<p>தஞ்சை பெரிய கோவில் என்பது வெறும் வழிபாட்டுத் தலம் மட்டுமல்ல; ஆயிரம் ஆண்டுகளுக்கு முந்தைய தமிழர்களின் கணித அறிவு, இயற்பியல் நுட்பங்கள் மற்றும் புவியியல் அறிவின் உன்னத சான்றாகும்.</p>
                <h3>இந்த வீடியோவில் நீங்கள் அறிந்துகொள்ளும் முக்கிய உண்மைகள்:</h3>
                <ul>
                    <li>மலைகளே இல்லாத தஞ்சை சமவெளியில் 1,30,000 டன் கிரானைட் பாறைகள் எவ்வாறு கொண்டு வரப்பட்டன?</li>
                    <li>சிமெண்ட், காரை எதுவுமின்றி இன்டர்லாக்கிங் (Interlocking Puzzle) முறையில் அடுக்கப்பட்ட கற்கள் பல நிலநடுக்கங்களைத் தாங்கியது எப்படி?</li>
                    <li>கோபுர நிழல் தரையில் விழாதா? உண்மை என்ன?</li>
                </ul>
                <p>முழுமையான வீடியோ ஆவணத்தை கீழே கண்டு மகிழுங்கள் மற்றும் உங்கள் கருத்துக்களை கீழே பகிருங்கள்!</p>',
                'image_default' => 'images/video-thumb/thumb-16.png',
                'image_big' => 'images/video-thumb/thumb-16.png',
                'video_url' => 'https://www.youtube.com/watch?v=MU32pzCgQiY',
                'video_embed_code' => '<iframe width="100%" height="100%" src="https://www.youtube.com/embed/MU32pzCgQiY" title="Thanjavur Big Temple Secrets" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen style="position: absolute; top:0; left:0; width:100%; height:100%; border:0;"></iframe>',
                'pageviews' => 2150,
                'need_auth' => 0,
                'is_slider' => 1,
                'is_featured' => 1,
                'is_recommended' => 1,
                'is_breaking' => 1,
                'visibility' => 1,
                'status' => 1,
                'date_published' => now()->subHours(12),
            ]
        );
        $post3->tags()->syncWithoutDetaching([$tagVideo->id, $tagHistory->id]);

        Reaction::updateOrCreate(
            ['post_id' => $post3->id],
            [
                're_like' => 88,
                're_love' => 74,
                're_funny' => 1,
                're_angry' => 0,
                're_sad' => 0,
                're_wow' => 95,
            ]
        );

        // -------------------------------------------------------------
        // POST 4: AUDIO FORMAT (Audiobook with Player)
        // -------------------------------------------------------------
        $post4 = Post::updateOrCreate(
            ['title_slug' => 'mazhaimugil-kaadhal-chapter-1-audiobook'],
            [
                'lang_id' => 1,
                'title' => 'மழைமுகில் காதல் - அத்தியாயம் 1 (குரல் வடிவில் முழு ஆடியோ நாவல்)',
                'summary' => 'குளிர்ந்த மழை இரவில் தொடங்கும் ஒரு அழகிய காதல் கதை. தொழில்முறை பின்னணி இசையுடன் அமைந்த ஆடியோ நாவலின் முதல் அத்தியாயம்.',
                'keywords' => 'audio, audiobook, tamil novel audio, sujachandran romance',
                'category_id' => $cat5->id,
                'subcategory_id' => $sub5_2->id,
                'user_id' => $adminUser->id,
                'post_type' => Post::FORMAT_AUDIO,
                'content' => '<p>வாசகர்களின் விருப்பத்திற்கிணங்க, நமது சுஜா சந்திரனின் "மழைமுகில் காதல்" நாவல் இப்போது ஒலி வடிவில் கிடைக்கிறது. கண்களை மூடிக்கொண்டு இந்த அழகிய நாவலின் வரிகளை காதுகளில் கேட்டு மகிழுங்கள்.</p>
                <p><strong>கதை சுருக்கம்:</strong> கோயம்புத்தூரின் பனிமூட்டமான தேயிலைத் தோட்டத்தில், கடந்த கால காயங்களை சுமந்து கொண்டு வாழும் ராகுலின் வாழ்க்கையில் வசந்தமாக நுழைகிறாள் மித்ரா. மழையின் தூறலும் அவர்களின் மனப் போராட்டங்களும் இணையும் உணர்ச்சிபூர்வமான கதை.</p>',
                'image_default' => 'assets/covers/vanjathin_madiyil.svg',
                'image_big' => 'assets/covers/vanjathin_madiyil.svg',
                'audio_path' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'pageviews' => 1120,
                'need_auth' => 0,
                'is_slider' => 0,
                'is_featured' => 1,
                'is_recommended' => 1,
                'visibility' => 1,
                'status' => 1,
                'date_published' => now()->subDays(3),
            ]
        );
        $post4->tags()->syncWithoutDetaching([$tagAudio->id, $tagRomance->id, $tagSuja->id]);

        Reaction::updateOrCreate(
            ['post_id' => $post4->id],
            [
                're_like' => 58,
                're_love' => 62,
                're_funny' => 0,
                're_angry' => 0,
                're_sad' => 2,
                're_wow' => 20,
            ]
        );

        // -------------------------------------------------------------
        // POST 5: SORTED LIST FORMAT (Top 5 Ranked Tamil Historical Novels)
        // -------------------------------------------------------------
        $post5 = Post::updateOrCreate(
            ['title_slug' => 'top-5-all-time-greatest-tamil-historical-novels'],
            [
                'lang_id' => 1,
                'title' => 'தமிழ் இலக்கியத்தில் அதிகம் வாசிக்கப்பட்ட டாப் 5 வரலாற்று நாவல்கள்',
                'summary' => 'காலத்தால் அழியாத, தமிழ் வாசகர்கள் வாழ்நாளில் ஒருமுறையேனும் வாசிக்க வேண்டிய தலைசிறந்த 5 வரலாற்று புதினங்களின் வரிசை பட்டியல்.',
                'keywords' => 'sorted list, top 5 novels, kalki, velpari, sivagamiyin sabatham',
                'category_id' => $cat2->id,
                'subcategory_id' => $sub2_1->id,
                'user_id' => $adminUser->id,
                'post_type' => Post::FORMAT_SORTED_LIST,
                'content' => '<p>தமிழில் எழுதப்பட்ட வரலாற்று புதினங்கள் வாசகர்களைக் கடந்த காலத்திற்கு அழைத்துச் செல்லும் சக்தி வாய்ந்தவை. பல தலைமுறைகளாக வாசகர்களால் கொண்டாடப்படும் டாப் 5 வரலாற்று நாவல்களை இங்கு வரிசைப்படுத்தியுள்ளோம்.</p>',
                'image_default' => 'assets/covers/en_mogath_theeye.svg',
                'image_big' => 'assets/covers/en_mogath_theeye.svg',
                'pageviews' => 1890,
                'need_auth' => 0,
                'is_slider' => 0,
                'is_featured' => 1,
                'is_recommended' => 1,
                'visibility' => 1,
                'status' => 1,
                'date_published' => now()->subDays(4),
            ]
        );
        $post5->tags()->syncWithoutDetaching([$tagHistory->id, $tagPonniyin->id]);

        Reaction::updateOrCreate(
            ['post_id' => $post5->id],
            [
                're_like' => 92,
                're_love' => 81,
                're_funny' => 1,
                're_angry' => 0,
                're_sad' => 0,
                're_wow' => 44,
            ]
        );

        // Seed Sorted List Items
        SortedListItem::updateOrCreate(
            ['post_id' => $post5->id, 'item_order' => 1],
            [
                'title' => '1. பொன்னியின் செல்வன் - கல்கி கிருஷ்ணமூர்த்தி',
                'content' => 'சோழ பேரரசின் அரசியல் சூழ்ச்சிகள், வந்தியத்தேவனின் வீரம், நந்தினியின் பழிவாங்கும் தாகம், குந்தவையின் ராஜதந்திரம் என அனைத்து சுவைகளையும் உள்ளடக்கிய தமிழ் நாவல்களின் மகுடம்.',
                'image_path' => 'assets/covers/ponniyin_selvan.svg',
            ]
        );
        SortedListItem::updateOrCreate(
            ['post_id' => $post5->id, 'item_order' => 2],
            [
                'title' => '2. சிவகாமியின் சபதம் - கல்கி கிருஷ்ணமூர்த்தி',
                'content' => 'பல்லவ - சாளுக்கியப் போரின் பின்னணியில் பரதநாட்டிய கலைஞர் சிவகாமியின் சபதமும், முதலாம் நரசிம்ம பல்லவனின் ஒப்பற்ற காதலும் கண்ணீரும் நிறைந்த காவியம்.',
                'image_path' => 'assets/covers/mazhaimugil.svg',
            ]
        );
        SortedListItem::updateOrCreate(
            ['post_id' => $post5->id, 'item_order' => 3],
            [
                'title' => '3. வீரயுக நாயகன் வேள்பாரி - சு. வெங்கடேசன்',
                'content' => 'மூவேந்தர்களை எதிர்த்து பறம்பு மலையைக் காத்த கொடைவள்ளல் கபிலரின் நண்பன் வேள்பாரியின் வீரம், இயற்கை மருத்துவம் மற்றும் மலைவாழ் மக்களின் வாழ்வியலை வெளிப்படுத்தும் மகத்தான படைப்பு.',
                'image_path' => 'assets/covers/vanjathin_madiyil.svg',
            ]
        );
        SortedListItem::updateOrCreate(
            ['post_id' => $post5->id, 'item_order' => 4],
            [
                'title' => '4. பார்த்திபன் கனவு - கல்கி கிருஷ்ணமூர்த்தி',
                'content' => 'சோழ நாட்டின் சுதந்திரத்திற்காக தன்னுயிர் நீத்த பார்த்திப மகாராஜாவின் கனவை நனவாக்கும் விக்கிரம சோழனின் வீர வரலாறு.',
                'image_path' => 'assets/covers/aadhi_mudhal.svg',
            ]
        );
        SortedListItem::updateOrCreate(
            ['post_id' => $post5->id, 'item_order' => 5],
            [
                'title' => '5. யவன ராணி - சாண்டில்யன்',
                'content' => 'கடல் கடந்து வாணிபம் செய்த தமிழ் மாலுமிகளின் சாகசங்களும், கிரேக்க - உரோமானிய உலகோடு தமிழர்கள் கொண்டிருந்த உறவும் கண்முன் விரியும் நாவல்.',
                'image_path' => 'assets/covers/en_mogath_theeye.svg',
            ]
        );

        // -------------------------------------------------------------
        // POST 6: TRIVIA QUIZ FORMAT (Interactive Quiz)
        // -------------------------------------------------------------
        $post6 = Post::updateOrCreate(
            ['title_slug' => 'ponniyin-selvan-mega-trivia-quiz'],
            [
                'lang_id' => 1,
                'title' => 'பொன்னியின் செல்வன் வரலாற்று வினாடி வினா - உங்கள் திறமையை சோதியுங்கள்!',
                'summary' => 'கல்கியின் பொன்னியின் செல்வன் நாவலை நீங்கள் எந்தளவுக்கு ஆழ்ந்து படித்திருக்கிறீர்கள்? உங்கள் நினைவாற்றலை சோதிக்க இதோ 3 சுவாரஸ்ய வினாக்கள்!',
                'keywords' => 'quiz, trivia, ponniyin selvan quiz, tamil trivia questions',
                'category_id' => $cat5->id,
                'subcategory_id' => $sub5_3->id,
                'user_id' => $adminUser->id,
                'post_type' => Post::FORMAT_TRIVIA_QUIZ,
                'content' => '<p>பொன்னியின் செல்வன் நாவலை வாசித்து முடித்த வாசகர்களுக்கான சிறப்பு வினாடி வினா போட்டி! ஒவ்வொரு கேள்விக்கும் கீழே உள்ள சரியான விடையைத் தேர்ந்தெடுங்கள்.</p>',
                'image_default' => 'assets/covers/aadhi_mudhal.svg',
                'image_big' => 'assets/covers/aadhi_mudhal.svg',
                'pageviews' => 1650,
                'need_auth' => 0,
                'is_slider' => 0,
                'is_featured' => 1,
                'is_recommended' => 1,
                'visibility' => 1,
                'status' => 1,
                'date_published' => now()->subDays(5),
            ]
        );
        $post6->tags()->syncWithoutDetaching([$tagQuiz->id, $tagPonniyin->id]);

        Reaction::updateOrCreate(
            ['post_id' => $post6->id],
            [
                're_like' => 77,
                're_love' => 59,
                're_funny' => 8,
                're_angry' => 0,
                're_sad' => 0,
                're_wow' => 51,
            ]
        );

        // Quiz Question 1
        $q1 = PostQuizQuestion::updateOrCreate(
            ['post_id' => $post6->id, 'question_order' => 1],
            ['question' => 'வந்தியத்தேவன் ஏறி வந்த புரவியின் (குதிரை) பெயர் என்ன?']
        );
        PostQuizAnswer::updateOrCreate(['question_id' => $q1->id, 'answer_text' => 'செம்பவளம்'], ['post_id' => $post6->id, 'is_correct' => 0]);
        PostQuizAnswer::updateOrCreate(['question_id' => $q1->id, 'answer_text' => 'சாம்பவி'], ['post_id' => $post6->id, 'is_correct' => 1]);
        PostQuizAnswer::updateOrCreate(['question_id' => $q1->id, 'answer_text' => 'மின்னல்'], ['post_id' => $post6->id, 'is_correct' => 0]);
        PostQuizAnswer::updateOrCreate(['question_id' => $q1->id, 'answer_text' => 'வேகவதி'], ['post_id' => $post6->id, 'is_correct' => 0]);

        // Quiz Question 2
        $q2 = PostQuizQuestion::updateOrCreate(
            ['post_id' => $post6->id, 'question_order' => 2],
            ['question' => 'பொன்னியின் செல்வன் கதையில் நந்தினியின் கணவர் யார்?']
        );
        PostQuizAnswer::updateOrCreate(['question_id' => $q2->id, 'answer_text' => 'ஆதித்த கரிகாலன்'], ['post_id' => $post6->id, 'is_correct' => 0]);
        PostQuizAnswer::updateOrCreate(['question_id' => $q2->id, 'answer_text' => 'பெரிய பழுவேட்டரையர்'], ['post_id' => $post6->id, 'is_correct' => 1]);
        PostQuizAnswer::updateOrCreate(['question_id' => $q2->id, 'answer_text' => 'சின்ன பழுவேட்டரையர்'], ['post_id' => $post6->id, 'is_correct' => 0]);
        PostQuizAnswer::updateOrCreate(['question_id' => $q2->id, 'answer_text' => 'கந்தமாறன்'], ['post_id' => $post6->id, 'is_correct' => 0]);

        // Quiz Question 3
        $q3 = PostQuizQuestion::updateOrCreate(
            ['post_id' => $post6->id, 'question_order' => 3],
            ['question' => 'இளைய பிராட்டி குந்தவை தங்கியிருந்த சோழ நாட்டின் தலைநகர் எது?']
        );
        PostQuizAnswer::updateOrCreate(['question_id' => $q3->id, 'answer_text' => 'பழையாறை'], ['post_id' => $post6->id, 'is_correct' => 1]);
        PostQuizAnswer::updateOrCreate(['question_id' => $q3->id, 'answer_text' => 'தஞ்சாவூர்'], ['post_id' => $post6->id, 'is_correct' => 0]);
        PostQuizAnswer::updateOrCreate(['question_id' => $q3->id, 'answer_text' => 'காஞ்சிபுரம்'], ['post_id' => $post6->id, 'is_correct' => 0]);
        PostQuizAnswer::updateOrCreate(['question_id' => $q3->id, 'answer_text' => 'உறையூர்'], ['post_id' => $post6->id, 'is_correct' => 0]);

        // Quiz Results
        PostQuizResult::updateOrCreate(
            ['post_id' => $post6->id, 'result_order' => 1],
            [
                'result_title' => 'அருமை! நீங்கள் கல்கியின் உண்மையான தீவிர வாசகர்!',
                'description' => 'அனைத்து கேள்விகளுக்கும் துல்லியமாக பதிலளித்துள்ளீர்கள். சோழ சாம்ராஜ்யத்தின் வரலாற்றை முழுமையாக உணர்ந்துள்ளீர்கள்.',
                'min_correct_count' => 2,
                'max_correct_count' => 3,
            ]
        );
        PostQuizResult::updateOrCreate(
            ['post_id' => $post6->id, 'result_order' => 2],
            [
                'result_title' => 'நன்று! நாவலை மீண்டும் ஒருமுறை வாசித்துப் பாருங்கள்!',
                'description' => 'நல்ல முயற்சி. மீண்டும் ஒருமுறை அத்தியாயங்களை வாசித்து உங்கள் நினைவை புதுப்பித்துக் கொள்ளலாம்.',
                'min_correct_count' => 0,
                'max_correct_count' => 1,
            ]
        );

        // -------------------------------------------------------------
        // POST 7: PERSONALITY QUIZ FORMAT
        // -------------------------------------------------------------
        $postPersonality = Post::updateOrCreate(
            ['title_slug' => 'ponniyin-selvan-character-personality-quiz'],
            [
                'lang_id' => 1,
                'title' => 'பொன்னியின் செல்வன் கதாபாத்திரங்களில் நீங்கள் யார்? - ஆளுமை வினாடி வினா (Personality Quiz)',
                'summary' => 'உங்கள் சிந்தனை மற்றும் முடிவெடுக்கும் திறன் எந்த வரலாற்று நாயகனுடன் பொருந்துகிறது? வந்தியத்தேவனா, குந்தவையா, அருள்மொழிவர்மனா அல்லது நந்தினியா? உங்கள் ஆளுமையை கண்டறியுங்கள்!',
                'keywords' => 'personality quiz, ponniyin selvan character quiz, tamil quiz, novel characters',
                'category_id' => $cat5->id,
                'subcategory_id' => $sub5_3->id,
                'user_id' => $adminUser->id,
                'post_type' => Post::FORMAT_PERSONALITY_QUIZ,
                'content' => '<p>கல்கியின் அமர காவியமான பொன்னியின் செல்வனில் வரும் எண்ணற்ற கதாபாத்திரங்கள் ஒவ்வொன்றும் தனித்துவமான குணாதிசயங்களையும், ஆளுமையையும் கொண்டவை. கீழே உள்ள கேள்விகளுக்கு உங்களுக்குப் பிடித்தமான அல்லது உங்கள் இயல்புக்கு நெருக்கமான விடைகளைத் தேர்ந்தெடுங்கள். முடிவில் உங்கள் ஆளுமை யாருடன் பொருந்துகிறது என்பதை அறிந்துகொள்ளுங்கள்!</p>',
                'image_default' => 'assets/covers/ponniyin_selvan.svg',
                'image_big' => 'assets/covers/ponniyin_selvan.svg',
                'pageviews' => 1920,
                'need_auth' => 0,
                'is_slider' => 1,
                'is_featured' => 1,
                'is_recommended' => 1,
                'visibility' => 1,
                'status' => 1,
                'date_published' => now()->subDays(3),
            ]
        );
        $postPersonality->tags()->syncWithoutDetaching([$tagQuiz->id, $tagPonniyin->id, $tagHistory->id]);

        Reaction::updateOrCreate(
            ['post_id' => $postPersonality->id],
            [
                're_like' => 92,
                're_love' => 84,
                're_funny' => 5,
                're_angry' => 0,
                're_sad' => 0,
                're_wow' => 67,
            ]
        );

        // Personality Results (Defined first so answers can map to their assigned_result_id)
        $resVandhiya = PostQuizResult::updateOrCreate(
            ['post_id' => $postPersonality->id, 'result_order' => 1],
            [
                'result_title' => 'சாகசமும் கம்பீரமும் நிறைந்த வல்லவரையன் வந்தியத்தேவன்!',
                'description' => 'நீங்கள் எல்லையற்ற தைரியம், நகைச்சுவை உணர்வு மற்றும் எந்த ஒரு இக்கட்டான சூழலிலும் சாதுரியமாக விடை காணும் ஆற்றல் கொண்டவர். நண்பர்களுக்காக எதையும் செய்யத் துணிவீர்கள். உங்கள் உற்சாகமான குணம் அனைவரையும் கவரும்!',
                'image_path' => 'assets/covers/ponniyin_selvan.svg',
            ]
        );

        $resKundhavai = PostQuizResult::updateOrCreate(
            ['post_id' => $postPersonality->id, 'result_order' => 2],
            [
                'result_title' => 'அரசியல் சாதுரியம் மிக்க இளைய பிராட்டி குந்தவை!',
                'description' => 'நீங்கள் கூர்மையான அறிவாற்றல், திட்டமிட்டு காய் நகர்த்தும் தலைமைப் பண்பு மற்றும் தொலைநோக்குப் பார்வை கொண்டவர். உணர்ச்சிவசப்படாமல் நிதானமாக முடிவெடுத்து சவால்களை உங்களுக்கு சாதகமாக மாற்றுவீர்கள்!',
                'image_path' => 'assets/covers/en_mogath_theeye.svg',
            ]
        );

        $resArulmozhi = PostQuizResult::updateOrCreate(
            ['post_id' => $postPersonality->id, 'result_order' => 3],
            [
                'result_title' => 'அன்பும் தியாகமும் நிறைந்த அருள்மொழி வர்மன் (ராஜராஜ சோழன்)!',
                'description' => 'நீங்கள் மக்கள் மீது பேரன்பு, அரியணையை விட தர்மத்தை பெரிதாக மதிக்கும் உன்னத உள்ளம் கொண்டவர். அமைதியும் அடக்கமும் உங்கள் பேராயுதம். உங்கள் நேர்மை அனைவரையும் தலைவணங்க வைக்கும்!',
                'image_path' => 'assets/covers/aadhi_mudhal.svg',
            ]
        );

        $resNandhini = PostQuizResult::updateOrCreate(
            ['post_id' => $postPersonality->id, 'result_order' => 4],
            [
                'result_title' => 'கூர்மையான அறிவும் மர்மமும் கொண்ட நந்தினி தேவி!',
                'description' => 'நீங்கள் அதீத புத்திக்கூர்மை, வசியப்படுத்தும் வசீகரம் மற்றும் எவரிடமும் எளிதில் பணிந்து போகாத அசைக்க முடியாத தன்னம்பிக்கை கொண்டவர். உங்கள் உள்ளத்தை யாராலும் எளிதில் ஊகிக்க முடியாது!',
                'image_path' => 'assets/covers/vanjathin_madiyil.svg',
            ]
        );

        // Personality Question 1
        $pq1 = PostQuizQuestion::updateOrCreate(
            ['post_id' => $postPersonality->id, 'question_order' => 1],
            ['question' => 'ஒரு எதிர்பாராத நெருக்கடி அல்லது ஆபத்து ஏற்படும்போது உங்கள் முதல் எதிர்வினை என்னவாக இருக்கும்?']
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq1->id, 'answer_text' => 'அஞ்சாமல் நேரடியாக களத்தில் இறங்கி எதிர்கொள்வேன்'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resVandhiya->id]
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq1->id, 'answer_text' => 'அமைதியாக இருந்து மாற்றுத் திட்டம் தீட்டி காய்களை நகர்த்துவேன்'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resKundhavai->id]
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq1->id, 'answer_text' => 'அனைவருக்கும் நன்மையளிக்கும் சமரச வழியைக் கண்டறிவேன்'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resArulmozhi->id]
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq1->id, 'answer_text' => 'சூழலை எனக்கு சாதகமாக மாற்றி அமைத்து ஆதிக்கம் செலுத்துவேன்'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resNandhini->id]
        );

        // Personality Question 2
        $pq2 = PostQuizQuestion::updateOrCreate(
            ['post_id' => $postPersonality->id, 'question_order' => 2],
            ['question' => 'உங்கள் ஆளுமையின் மிகப்பெரிய பலம் என்று எதை கருதுகிறீர்கள்?']
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq2->id, 'answer_text' => 'நட்பு, விசுவாசம் மற்றும் எந்த நேரத்திலும் தளராத தைரியம்'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resVandhiya->id]
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq2->id, 'answer_text' => 'தொலைநோக்குப் பார்வை, தீர்க்கமான முடிவெடுக்கும் திறன்'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resKundhavai->id]
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq2->id, 'answer_text' => 'இரக்க குணம், தியாக மனப்பான்மை, பிறர் மீதான அன்பு'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resArulmozhi->id]
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq2->id, 'answer_text' => 'மறைமுக புத்திக்கூர்மை, எவரையும் ஈர்க்கும் கவர்ச்சி'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resNandhini->id]
        );

        // Personality Question 3
        $pq3 = PostQuizQuestion::updateOrCreate(
            ['post_id' => $postPersonality->id, 'question_order' => 3],
            ['question' => 'உங்களுக்கு ஒரு பெரும் நாட்டை வழிநடத்தும் வாய்ப்பு கிடைத்தால் உங்கள் நோக்கம் என்னவாக இருக்கும்?']
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq3->id, 'answer_text' => 'எல்லைகளை விரிவுபடுத்தி புதிய நிலங்களை சாகசத்துடன் காண்பது'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resVandhiya->id]
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq3->id, 'answer_text' => 'சட்டம், ஒழுங்கு மற்றும் அமைதியான வலிமையான ஆட்சியை உருவாக்குவது'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resKundhavai->id]
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq3->id, 'answer_text' => 'மக்களின் வறுமையைப் போக்கி, கலை மற்றும் தர்மத்தை தழைக்கச் செய்வது'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resArulmozhi->id]
        );
        PostQuizAnswer::updateOrCreate(
            ['question_id' => $pq3->id, 'answer_text' => 'எனக்கு இழைக்கப்பட்ட அநீதிகளை வென்று அதிகாரத்தின் உச்சத்தை அடைவது'],
            ['post_id' => $postPersonality->id, 'is_correct' => 0, 'assigned_result_id' => $resNandhini->id]
        );

        // -------------------------------------------------------------
        // POST 8: ROMANCE SERIAL ARTICLE
        // -------------------------------------------------------------
        $post7 = Post::updateOrCreate(
            ['title_slug' => 'nenjil-vizhuntha-kaadhal-vithai-mega-serial'],
            [
                'lang_id' => 1,
                'title' => 'நெஞ்சில் விழுந்த காதல் விதை - சுஜா சந்திரன் புதிய மெகா தொடர்',
                'summary' => 'வாழ்க்கையின் திருப்பங்களால் பிரிந்த இரண்டு உள்ளங்கள் எதிர்பாராத தருணத்தில் மீண்டும் சந்திக்கும் போது ஏற்படும் பாசப் போராட்டம்.',
                'keywords' => 'romance novel, sujachandran, serial, kaadhal vithai',
                'category_id' => $cat3->id,
                'subcategory_id' => $sub3_1->id,
                'user_id' => $adminUser->id,
                'post_type' => Post::FORMAT_ARTICLE,
                'content' => '<p>மாலையின் இளஞ்சிவப்பு வானம் இருளை நோக்கி நகர்ந்து கொண்டிருந்தது. சென்னை கடற்கரை சாலையின் காபி ஷாப்பில் அமர்ந்திருந்த அஞ்சலியின் கண்கள் வாசலையே உற்று நோக்கிக் கொண்டிருந்தன.</p>
                <p>ஐந்து ஆண்டுகளுக்குப் பிறகு அவனை மீண்டும் சந்திக்கப் போகிறோம் என்ற எண்ணமே அவளது இதயத் துடிப்பை எகிறச் செய்தது. கல்லூரி நாட்களில் ஒருவரையொருவர் சொல்லாமல் நேசித்து, ஒரு தவறான புரிதலால் பிரிந்து போன தருணங்கள் ஒவ்வொன்றாக அவள் கண்முன் நிழலாடின.</p>
                <p>கதவு திறக்கும் மணி ஒலித்தது. கோட் சூட் அணிந்து கம்பீரமாக உள்ளே நுழைந்த கார்த்திக்கின் பார்வை நேராக அஞ்சலியின் மேல் விழுந்தது. அந்த இரு ஜோடி கண்களும் சந்தித்த நொடி, கடந்த ஐந்து ஆண்டுகளின் பிரிவு ஒரு கணத்தில் கரைந்து போனது போலிருந்தது...</p>',
                'image_default' => 'assets/covers/en_mogath_theeye.svg',
                'image_big' => 'assets/covers/en_mogath_theeye.svg',
                'pageviews' => 1340,
                'need_auth' => 0,
                'is_slider' => 1,
                'is_featured' => 1,
                'is_recommended' => 1,
                'visibility' => 1,
                'status' => 1,
                'date_published' => now()->subDays(6),
            ]
        );
        $post7->tags()->syncWithoutDetaching([$tagRomance->id, $tagSuja->id]);

        Reaction::updateOrCreate(
            ['post_id' => $post7->id],
            [
                're_like' => 61,
                're_love' => 73,
                're_funny' => 2,
                're_angry' => 0,
                're_sad' => 3,
                're_wow' => 22,
            ]
        );

        // -------------------------------------------------------------
        // 5. SEED APPROVED COMMENTS & PENDING COMMENTS
        // -------------------------------------------------------------

        // --- COMMENTS FOR POST 1 (பொன்னியின் செல்வன்) ---
        // Approved Comment 1
        $c1 = Comment::updateOrCreate(
            ['post_id' => $post1->id, 'email' => 'sundar.raman@example.com'],
            [
                'parent_id' => 0,
                'name' => 'சுந்தரராமன்',
                'comment' => 'அருமையான விளக்கம்! கல்கியின் எழுத்து நடைக்கு ஈடு இணையே இல்லை. வந்தியத்தேவனின் கதாபாத்திர அறிமுகம் மிக அழகாக வடிவமைக்கப்பட்டுள்ளது.',
                'ip_address' => '127.0.0.1',
                'like_count' => 8,
                'status' => 1, // Approved
                'created_at' => now()->subDays(2)->addHours(3),
            ]
        );

        // Approved Reply to Comment 1
        Comment::updateOrCreate(
            ['post_id' => $post1->id, 'email' => 'kavitha.tamil@example.com'],
            [
                'parent_id' => $c1->id,
                'name' => 'கவிதா லட்சுமி',
                'comment' => 'முற்றிலும் உண்மை சுந்தர் அவர்களே! அடுத்த அத்தியாயத்திற்காகவும் ஆவலுடன் காத்திருக்கிறேன்.',
                'ip_address' => '127.0.0.1',
                'like_count' => 4,
                'status' => 1, // Approved
                'created_at' => now()->subDays(2)->addHours(5),
            ]
        );

        // Approved Comment 2
        Comment::updateOrCreate(
            ['post_id' => $post1->id, 'email' => 'rajesh.kumar@example.com'],
            [
                'parent_id' => 0,
                'name' => 'Rajesh Kumar',
                'comment' => 'Superb presentation! Reading this transported me right back to the Chola era at Veeranarayana lake.',
                'ip_address' => '127.0.0.1',
                'like_count' => 6,
                'status' => 1, // Approved
                'created_at' => now()->subDay(),
            ]
        );

        // Pending Comment 1 (Waiting for Admin Approval)
        Comment::updateOrCreate(
            ['post_id' => $post1->id, 'email' => 'dinesh.kumar@example.com'],
            [
                'parent_id' => 0,
                'name' => 'தினேஷ் குமார்',
                'comment' => 'வணக்கம் அட்மின், இந்த தொடரை பிடிஎஃப் (PDF) வடிவில் டவுன்லோட் செய்ய வசதி செய்ய முடியுமா?',
                'ip_address' => '127.0.0.1',
                'like_count' => 0,
                'status' => 0, // Pending
                'created_at' => now()->subHours(6),
            ]
        );

        // Pending Comment 2 (Waiting for Admin Approval)
        Comment::updateOrCreate(
            ['post_id' => $post1->id, 'email' => 'arun.prakash@example.com'],
            [
                'parent_id' => 0,
                'name' => 'அருண் பிரகாஷ்',
                'comment' => 'ஆதித்த கரிகாலனின் மர்ம மரணம் பற்றிய அத்தியாயமும் இத்தளத்தில் வருமா? ஆவலுடன் காத்திருக்கிறேன்.',
                'ip_address' => '127.0.0.1',
                'like_count' => 0,
                'status' => 0, // Pending
                'created_at' => now()->subHours(4),
            ]
        );

        // --- COMMENTS FOR POST 2 (Gallery) ---
        Comment::updateOrCreate(
            ['post_id' => $post2->id, 'email' => 'priya.lakshmi@example.com'],
            [
                'parent_id' => 0,
                'name' => 'பிரியா லட்சுமி',
                'comment' => 'ஓவியங்களின் வண்ணங்களும், சிற்பங்களின் நுணுக்கங்களும் பிரமிக்க வைக்கின்றன! அருமையான தொகுப்பு.',
                'ip_address' => '127.0.0.1',
                'like_count' => 11,
                'status' => 1, // Approved
                'created_at' => now()->subDay()->addHours(2),
            ]
        );

        Comment::updateOrCreate(
            ['post_id' => $post2->id, 'email' => 'vivek.chennai@example.com'],
            [
                'parent_id' => 0,
                'name' => 'விவேக்',
                'comment' => 'இந்த அரிய புகைப்படங்களை ஹை-ரெசல்யூஷன் வடிவில் பெற வழி உள்ளதா?',
                'ip_address' => '127.0.0.1',
                'like_count' => 0,
                'status' => 0, // Pending
                'created_at' => now()->subHours(8),
            ]
        );

        // --- COMMENTS FOR POST 3 (Video) ---
        $c3 = Comment::updateOrCreate(
            ['post_id' => $post3->id, 'email' => 'suresh.babu@example.com'],
            [
                'parent_id' => 0,
                'name' => 'சுரேஷ் பாபு',
                'comment' => 'தஞ்சை பெரிய கோவிலின் நிழல் பற்றிய அறிவியல் விளக்கம் மிக தெளிவாக புரிய வைத்தது. அருமையான வீடியோ ஆவணம்!',
                'ip_address' => '127.0.0.1',
                'like_count' => 14,
                'status' => 1, // Approved
                'created_at' => now()->subHours(10),
            ]
        );

        Comment::updateOrCreate(
            ['post_id' => $post3->id, 'email' => 'admin@gmail.com'],
            [
                'parent_id' => $c3->id,
                'name' => 'சுஜா சந்திரன் (Admin)',
                'user_id' => $adminUser->id,
                'comment' => 'மிக்க நன்றி சுரேஷ்! அடுத்த வாரம் கங்கை கொண்ட சோழபுரம் வீடியோ பதிவும் வெளியாகும்.',
                'ip_address' => '127.0.0.1',
                'like_count' => 5,
                'status' => 1, // Approved
                'created_at' => now()->subHours(8),
            ]
        );

        Comment::updateOrCreate(
            ['post_id' => $post3->id, 'email' => 'swetha.raman@example.com'],
            [
                'parent_id' => 0,
                'name' => 'Swetha Raman',
                'comment' => 'Can you also make a video exploring the secrets of Mamallapuram shore temples?',
                'ip_address' => '127.0.0.1',
                'like_count' => 0,
                'status' => 0, // Pending
                'created_at' => now()->subHours(3),
            ]
        );

        // --- COMMENTS FOR POST 4 (Audio) ---
        Comment::updateOrCreate(
            ['post_id' => $post4->id, 'email' => 'naveen.kumar@example.com'],
            [
                'parent_id' => 0,
                'name' => 'நவீன் குமார்',
                'comment' => 'குரல் வளம் அற்புதம்! இரவு நேரத்தில் பயணம் செய்யும்போது கேட்டு ரசிக்க அருமையான ஆடியோ நாவல்.',
                'ip_address' => '127.0.0.1',
                'like_count' => 9,
                'status' => 1, // Approved
                'created_at' => now()->subDays(2),
            ]
        );

        Comment::updateOrCreate(
            ['post_id' => $post4->id, 'email' => 'shanthi.madurai@example.com'],
            [
                'parent_id' => 0,
                'name' => 'சாந்தி',
                'comment' => 'அடுத்த பாகத்தை எப்போது பதிவேற்றம் செய்வீர்கள்? கதை மிகவும் சுவாரஸ்யமாக செல்கிறது.',
                'ip_address' => '127.0.0.1',
                'like_count' => 0,
                'status' => 0, // Pending
                'created_at' => now()->subHours(2),
            ]
        );

        // --- COMMENTS FOR POST 7 (Romance Serial) ---
        Comment::updateOrCreate(
            ['post_id' => $post7->id, 'email' => 'anitha.salem@example.com'],
            [
                'parent_id' => 0,
                'name' => 'அனிதா',
                'comment' => 'சுஜா சந்திரன் அவர்களின் நாவல்களுக்கே உரிய அழகான நடை! முதல் அத்தியாயமே மனதை தொட்டது.',
                'ip_address' => '127.0.0.1',
                'like_count' => 7,
                'status' => 1, // Approved
                'created_at' => now()->subDays(5),
            ]
        );

        Comment::updateOrCreate(
            ['post_id' => $post7->id, 'email' => 'karthik.trichy@example.com'],
            [
                'parent_id' => 0,
                'name' => 'கார்த்திக்',
                'comment' => 'அடுத்த அத்தியாயத்தில் அஞ்சலி கார்த்திக்கிடம் என்ன சொல்லப் போகிறாள்? தெரிந்துகொள்ள ஆவலாக உள்ளேன்.',
                'ip_address' => '127.0.0.1',
                'like_count' => 0,
                'status' => 0, // Pending
                'created_at' => now()->subHours(1),
            ]
        );

        // --- COMMENTS FOR POST 5 (Sorted List) ---
        Comment::updateOrCreate(
            ['post_id' => $post5->id, 'email' => 'bharathi.book@example.com'],
            [
                'parent_id' => 0,
                'name' => 'பாரதி ராஜா',
                'comment' => 'பட்டியலிடப்பட்டுள்ள 5 நாவல்களுமே தமிழ் வரலாற்று நாவல் உலகின் மணிமகுடங்கள். சாண்டில்யனின் யவன ராணியும் இதில் சேர்த்திருக்கலாம்.',
                'ip_address' => '127.0.0.1',
                'like_count' => 15,
                'status' => 1, // Approved
                'created_at' => now()->subDays(3),
            ]
        );

        Comment::updateOrCreate(
            ['post_id' => $post5->id, 'email' => 'saravanan.chennai@example.com'],
            [
                'parent_id' => 0,
                'name' => 'சரவணன்',
                'comment' => 'இந்த புத்தகங்களை எங்கு வாங்கலாம் என்ற விவரங்களையும் இணைத்தால் வாசகர்களுக்கு உதவியாக இருக்கும்.',
                'ip_address' => '127.0.0.1',
                'like_count' => 0,
                'status' => 0, // Pending
                'created_at' => now()->subHours(5),
            ]
        );

        // --- COMMENTS FOR POST 6 (Trivia Quiz) ---
        Comment::updateOrCreate(
            ['post_id' => $post6->id, 'email' => 'guru.tamil@example.com'],
            [
                'parent_id' => 0,
                'name' => 'குருமூர்த்தி',
                'comment' => '3/3 மதிப்பெண்கள் எடுத்தேன்! மிக அருமையான வினாக்கள், இன்னும் கூடுதல் வினாக்களுடன் அடுத்த பகுதி வேண்டும்.',
                'ip_address' => '127.0.0.1',
                'like_count' => 9,
                'status' => 1, // Approved
                'created_at' => now()->subDays(1),
            ]
        );

        Comment::updateOrCreate(
            ['post_id' => $post6->id, 'email' => 'hema.malini@example.com'],
            [
                'parent_id' => 0,
                'name' => 'ஹேமமாலினி',
                'comment' => 'சரியான விடைக்கு பச்சை நிறமும் தவறானதற்கு சிவப்பு நிறமும் உடனடியாக வருவது மிகவும் அருமையாக உள்ளது!',
                'ip_address' => '127.0.0.1',
                'like_count' => 0,
                'status' => 0, // Pending
                'created_at' => now()->subHours(3),
            ]
        );

        // --- COMMENTS FOR POST PERSONALITY (Personality Quiz) ---
        Comment::updateOrCreate(
            ['post_id' => $postPersonality->id, 'email' => 'mani.selvam@example.com'],
            [
                'parent_id' => 0,
                'name' => 'மணி செல்வம்',
                'comment' => 'எனக்கு வந்தியத்தேவன் முடிவு வந்தது! மிகச் சரியானது, நான் எப்போதுமே சாகசங்களை விரும்புபவன்.',
                'ip_address' => '127.0.0.1',
                'like_count' => 12,
                'status' => 1, // Approved
                'created_at' => now()->subDays(2),
            ]
        );

        Comment::updateOrCreate(
            ['post_id' => $postPersonality->id, 'email' => 'meena.s@example.com'],
            [
                'parent_id' => 0,
                'name' => 'மீனாட்சி',
                'comment' => 'இளைய பிராட்டி குந்தவை! நாவலில் எனக்கு மிகவும் பிடித்த கதாபாத்திரம் அதுதான். அருமையான வினாடி வினா வடிவமைப்பு.',
                'ip_address' => '127.0.0.1',
                'like_count' => 8,
                'status' => 1, // Approved
                'created_at' => now()->subDay(),
            ]
        );

        Comment::updateOrCreate(
            ['post_id' => $postPersonality->id, 'email' => 'ramesh.user@example.com'],
            [
                'parent_id' => 0,
                'name' => 'ரமேஷ் பாபு',
                'comment' => 'நண்பர்களுடன் வாட்ஸ்அப்பில் பகிர்ந்து கொள்ள ஷேர் பட்டன் வைக்க முடியுமா?',
                'ip_address' => '127.0.0.1',
                'like_count' => 0,
                'status' => 0, // Pending
                'created_at' => now()->subHours(2),
            ]
        );
    }
}

