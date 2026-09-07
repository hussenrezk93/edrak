<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Purchase;
use Illuminate\Support\Facades\Hash;

class DemoLearningSeeder extends Seeder
{
    public function run(): void
    {
        // ── Teachers ─────────────────────────────────
        $karim = User::firstOrCreate(
            ['email' => 'karim@idraak.test'],
            ['name' => 'كريم العبدلله', 'password' => Hash::make('password'), 'role' => 'teacher']
        );
        $nour = User::firstOrCreate(
            ['email' => 'nour@idraak.test'],
            ['name' => 'نور عبد الرحمن', 'password' => Hash::make('password'), 'role' => 'teacher']
        );
        $hala = User::firstOrCreate(
            ['email' => 'hala@idraak.test'],
            ['name' => 'هالة محمد', 'password' => Hash::make('password'), 'role' => 'teacher']
        );

        // ── Demo Student ─────────────────────────────
        $omar = User::firstOrCreate(
            ['email' => 'omar@idraak.test'],
            ['name' => 'عمر حسن', 'password' => Hash::make('password'), 'role' => 'student']
        );

        // ── Categories ───────────────────────────────
        $prog   = Category::where('slug', 'programming')->first();
        $design = Category::where('slug', 'design')->first();
        $mkt    = Category::where('slug', 'marketing')->first();
        $lang   = Category::where('slug', 'languages')->first();
        $biz    = Category::where('slug', 'business')->first();

        // ── Courses ──────────────────────────────────
        $webDev = Course::firstOrCreate(['title_ar' => 'تطوير الويب الكامل — من الصفر للاحتراف'], [
            'teacher_id'     => $karim->id,
            'category_id'    => $prog->id,
            'title_en'       => 'Full Web Development — Zero to Pro',
            'description_ar' => 'كورس شامل بيغطي HTML, CSS, JavaScript, و React. من أول سطر كود لبناء مشروع كامل.',
            'description_en' => 'A comprehensive course covering HTML, CSS, JavaScript, and React. From first line to a full project.',
            'price'          => 120.00,
            'original_price' => 170.00,
            'is_published'   => true,
        ]);

        $uiux = Course::firstOrCreate(['title_ar' => 'تصميم UI/UX للمبتدئين'], [
            'teacher_id'     => $nour->id,
            'category_id'    => $design->id,
            'title_en'       => 'UI/UX Design for Beginners',
            'description_ar' => 'اتعلم أساسيات تصميم واجهات المستخدم وتجربة المستخدم. من الفكرة للتنفيذ في Figma.',
            'description_en' => 'Learn UI/UX design fundamentals. From concept to execution in Figma.',
            'price'          => 90.00,
            'original_price' => 135.00,
            'is_published'   => true,
        ]);

        $digMkt = Course::firstOrCreate(['title_ar' => 'التسويق الرقمي من الألف للياء'], [
            'teacher_id'     => $hala->id,
            'category_id'    => $mkt->id,
            'title_en'       => 'Digital Marketing A to Z',
            'description_ar' => 'إعلانات فيسبوك، SEO، وتسويق المحتوى. كل اللي محتاج تعرفه عشان تبدأ.',
            'description_en' => 'Facebook ads, SEO, and content marketing. Everything you need to get started.',
            'price'          => 75.00,
            'original_price' => 100.00,
            'is_published'   => true,
        ]);

        $engWork = Course::firstOrCreate(['title_ar' => 'الإنجليزية للمقابلات والعمل'], [
            'teacher_id'     => $hala->id,
            'category_id'    => $lang->id,
            'title_en'       => 'English for Interviews & Work',
            'description_ar' => 'محادثة، كتابة إيميلات، وعرض تقديمي بالإنجليزي. مصمم للسوق المصري.',
            'description_en' => 'Conversation, email writing, and presentations in English.',
            'price'          => 100.00,
            'original_price' => 150.00,
            'is_published'   => true,
        ]);

        // ── Lessons ──────────────────────────────────
        Lesson::firstOrCreate(['title_ar' => 'أساسيات HTML و CSS للمبتدئين'], [
            'teacher_id'       => $karim->id,
            'course_id'        => $webDev->id,
            'category_id'      => $prog->id,
            'title_en'         => 'HTML & CSS Basics for Beginners',
            'description_ar'   => 'في الدرس ده هنتعلم أساسيات بناء صفحات الويب باستخدام HTML و CSS من الصفر. هنبدأ بالمفاهيم الأساسية وبعد كده هنطبق عملي.',
            'description_en'   => 'In this lesson we learn the fundamentals of building web pages using HTML and CSS from scratch.',
            'price'            => 35.00,
            'video_url'        => null,
            'duration_minutes' => 45,
            'access_days'      => 365,
            'level'            => 'beginner',
            'is_published'     => true,
        ]);

        Lesson::firstOrCreate(['title_ar' => 'تصميم لوجو احترافي في Illustrator'], [
            'teacher_id'       => $nour->id,
            'course_id'        => $uiux->id,
            'category_id'      => $design->id,
            'title_en'         => 'Professional Logo Design in Illustrator',
            'description_ar'   => 'هنتعلم إزاي نصمم لوجو احترافي باستخدام Adobe Illustrator خطوة بخطوة.',
            'description_en'   => 'Learn how to design a professional logo using Adobe Illustrator step by step.',
            'price'            => 45.00,
            'duration_minutes' => 60,
            'level'            => 'beginner',
            'is_published'     => true,
        ]);

        Lesson::firstOrCreate(['title_ar' => 'إعلانات فيسبوك من الصفر'], [
            'teacher_id'       => $hala->id,
            'course_id'        => $digMkt->id,
            'category_id'      => $mkt->id,
            'title_en'         => 'Facebook Ads from Scratch',
            'description_ar'   => 'اتعلم إزاي تعمل إعلانات فيسبوك فعالة من الصفر وتوصل لعملاء جداد.',
            'description_en'   => 'Learn how to create effective Facebook ads from scratch and reach new customers.',
            'price'            => 25.00,
            'duration_minutes' => 40,
            'level'            => 'beginner',
            'is_published'     => true,
        ]);

        Lesson::firstOrCreate(['title_ar' => 'مقدمة في React.js'], [
            'teacher_id'       => $karim->id,
            'course_id'        => $webDev->id,
            'category_id'      => $prog->id,
            'title_en'         => 'Introduction to React.js',
            'description_ar'   => 'مقدمة شاملة في React.js. هنتعلم المفاهيم الأساسية: components, state, props, وهنبني تطبيق بسيط.',
            'description_en'   => 'A comprehensive introduction to React.js. We cover components, state, props and build a simple app.',
            'price'            => 50.00,
            'duration_minutes' => 50,
            'level'            => 'intermediate',
            'is_published'     => true,
        ]);

        Lesson::firstOrCreate(['title_ar' => 'المحادثة الإنجليزية في المقابلات'], [
            'teacher_id'       => $hala->id,
            'course_id'        => $engWork->id,
            'category_id'      => $lang->id,
            'title_en'         => 'English Conversation for Interviews',
            'description_ar'   => 'اتعلم إزاي تتكلم إنجليزي بثقة في مقابلات العمل. أهم الأسئلة وإزاي تجاوب.',
            'description_en'   => 'Learn how to speak English confidently in job interviews. Key questions and how to answer them.',
            'price'            => 30.00,
            'duration_minutes' => 35,
            'level'            => 'beginner',
            'is_published'     => true,
        ]);

        Lesson::firstOrCreate(['title_ar' => 'أساسيات Excel للمحاسبين'], [
            'teacher_id'       => $karim->id,
            'course_id'        => null,
            'category_id'      => $biz->id,
            'title_en'         => 'Excel Essentials for Accountants',
            'description_ar'   => 'كل اللي محتاج تعرفه عن Excel عشان تشتغل في المحاسبة. من المعادلات لل pivot tables.',
            'description_en'   => 'Everything you need to know about Excel for accounting. From formulas to pivot tables.',
            'price'            => 40.00,
            'duration_minutes' => 55,
            'level'            => 'beginner',
            'is_published'     => true,
        ]);

        // ── Demo Purchases for Omar ──────────────────
        $htmlLesson = Lesson::where('title_en', 'HTML & CSS Basics for Beginners')->first();
        $reactLesson = Lesson::where('title_en', 'Introduction to React.js')->first();

        if ($htmlLesson) {
            Purchase::firstOrCreate([
                'user_id'   => $omar->id,
                'lesson_id' => $htmlLesson->id,
            ], [
                'amount'            => 35.00,
                'payment_method'    => 'instapay',
                'payment_reference' => 'DEMO-001',
                'status'            => 'confirmed',
                'access_expires_at' => now()->addDays(365),
            ]);
        }

        if ($reactLesson) {
            Purchase::firstOrCreate([
                'user_id'   => $omar->id,
                'lesson_id' => $reactLesson->id,
            ], [
                'amount'            => 50.00,
                'payment_method'    => 'wallet',
                'payment_reference' => 'DEMO-002',
                'status'            => 'confirmed',
                'access_expires_at' => now()->addDays(365),
            ]);
        }
    }
}
