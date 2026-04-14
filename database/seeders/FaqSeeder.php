<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'ما الفرق بين التشفير والاختراق؟',
                'answer' => 'التشفير وسيلة لحماية البيانات باستخدام مفاتيح رقمية، بينما الاختراق هو محاولة غير قانونية للوصول إلى تلك البيانات أو الأنظمة.',
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'ما الخطوات الأساسية لتأمين الخادم؟',
                'answer' => 'تحديث الأنظمة، استخدام جدران الحماية، تفعيل التوثيق الثنائي، ومراقبة الأنشطة الغريبة هي بعض الخطوات الأساسية.',
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'ما هو الجدار الناري ولماذا يُستخدم؟',
                'answer' => 'الجدار الناري هو أداة أمان تراقب وتتحكم في حركة البيانات الصادرة والواردة لحماية الشبكة من التهديدات.',
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'هل تمثل الأجهزة المحمولة خطرًا أمنيًا؟',
                'answer' => 'نعم، فهي عرضة للتطبيقات الخبيثة، الشبكات العامة، وفقدان البيانات إذا لم يتم تأمينها بشكل مناسب.',
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'كيف يمكن الحماية من التصيد الإلكتروني؟',
                'answer' => 'تأكد من صحة الروابط، لا تفتح المرفقات المشبوهة، وتحقق دائمًا من هوية المرسل قبل التفاعل مع أي رسالة.',
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'ما هي تكلفة الهجمات السيبرانية على المؤسسات؟',
                'answer' => 'يمكن أن تتراوح من خسائر مالية مباشرة، إلى فقدان السمعة، توقف الخدمات، ودفع غرامات قانونية ضخمة.',
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('faqs')->insert($faqs);
    }
}
