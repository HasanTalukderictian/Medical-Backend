<?php

namespace Database\Seeders;

use App\Models\IcSetting;
use App\Models\IcLanguage;
use App\Models\IcHelp;
use App\Models\IcMode;
use App\Models\IcCity;
use App\Models\IcPromise;
use App\Models\IcFaq;
use App\Models\IcChat;
use Illuminate\Database\Seeder;

class InterpreterContentSeeder extends Seeder
{
    public function run(): void
    {
        /* ---------------- settings ---------------- */
        IcSetting::updateOrCreate(['id' => 1], [
            'hero_badge' => 'Medical Interpreter Service',
            'hero_title' => 'Understand every word',
            'hero_highlight' => 'your doctor says',
            'hero_text' => 'Trained medical interpreters who speak Bangla and the local language, so you can talk to your doctor clearly, ask every question and make the right decisions with confidence.',
            'contact_phone' => '+8801XXX-XXXXXX',
            'contact_phone_link' => 'tel:+8801XXXXXXXXX',
            'contact_whatsapp' => 'https://wa.me/8801XXXXXXXXX',
            'chat_title' => 'Consultation · Orthopedics',
            'chat_pair_left' => 'EN',
            'chat_pair_right' => 'বাং',
            'helps_eyebrow' => 'Where we help',
            'helps_title' => 'An interpreter by your side, at every step',
            'helps_text' => 'From the first consultation to the day you go home, nothing gets lost in translation.',
            'lang_eyebrow' => 'Languages',
            'lang_title' => "We speak your language, and your doctor's",
            'lang_text' => 'Every interpreter speaks Bangla, plus the language of the hospital, so the conversation flows naturally.',
            'lang_points' => ['Native Bangla speakers', 'Trained in medical terms', 'Female interpreters on request'],
            'book_eyebrow' => 'Book an interpreter',
            'book_title' => 'Tell us when you need help',
            'book_text' => 'We confirm your interpreter on WhatsApp, with their name and phone number, before your appointment.',
            'book_points' => ['Strict patient confidentiality', 'Same interpreter for all your visits', '24/7 emergency phone line'],
        ]);

        /* ---------------- languages ---------------- */
        $languages = [
            ['Bangla', 'বাংলা', true],
            ['English', 'English', false],
            ['Hindi', 'हिन्दी', false],
            ['Tamil', 'தமிழ்', false],
            ['Telugu', 'తెలుగు', false],
            ['Thai', 'ไทย', false],
            ['Malay', 'Bahasa Melayu', false],
            ['Chinese', '中文', false],
            ['Arabic', 'العربية', false],
        ];
        foreach ($languages as $i => [$name, $native, $main]) {
            IcLanguage::updateOrCreate(['name' => $name], ['native' => $native, 'is_main' => $main, 'is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- helps ---------------- */
        $helps = [
            ['stetho', 'Doctor consultations', 'Understand your diagnosis, options and every question you ask, word by word.'],
            ['doc', 'Consent & discharge', 'Know exactly what you sign before surgery and what to do after going home.'],
            ['lab', 'Tests & reports', 'Clear instructions for fasting, scans and lab tests, and help reading results.'],
            ['pill', 'Medicines & pharmacy', 'Dose, timing and side effects explained in your own language.'],
            ['bill', 'Billing & insurance', 'Help at the billing desk so you understand every charge.'],
            ['siren', 'Emergency support', 'Urgent phone or video interpreting, 24 hours a day.'],
        ];
        foreach ($helps as $i => [$icon, $title, $text]) {
            IcHelp::updateOrCreate(['title' => $title], compact('icon', 'text') + ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- modes ---------------- */
        $modes = [
            ['person', 'users', 'In-person', 'Your interpreter sits with you at the hospital for consultations, tests and procedures.', 30, '/ half day', ['Best for surgery & long visits', 'Available in 5 cities', 'Book 24 hours ahead'], true],
            ['video', 'video', 'Video call', "Join your doctor's appointment over video, from anywhere.", 12, '/ 30 minutes', ['Online consultations', 'Follow-ups from home', 'Book same day'], false],
            ['phone', 'phone', 'Phone', 'A quick call for short questions at the pharmacy, desk or ward.', 6, '/ 15 minutes', ['Short conversations', 'Pharmacy & reception', '24/7 emergency line'], false],
        ];
        foreach ($modes as $i => [$slug, $icon, $title, $text, $price, $unit, $points, $popular]) {
            IcMode::updateOrCreate(['slug' => $slug], compact('icon', 'title', 'text', 'price', 'unit', 'points', 'popular') + ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- cities ---------------- */
        $cities = ['Chennai', 'Vellore', 'Kolkata', 'Delhi NCR', 'Mumbai', 'Bangalore', 'Hyderabad', 'Bangkok', 'Kuala Lumpur', 'Online (video / phone)'];
        foreach ($cities as $i => $name) {
            IcCity::updateOrCreate(['name' => $name], ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- promises ---------------- */
        $promises = [
            ['60+', 'Trained interpreters'],
            ['9', 'Languages'],
            ['24/7', 'Emergency line'],
            ['100%', 'Confidential'],
        ];
        foreach ($promises as $i => [$value, $label]) {
            IcPromise::updateOrCreate(['label' => $label], compact('value') + ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- faqs ---------------- */
        $faqs = [
            ['Why not use a family member or a translation app?', 'Medical words are hard to translate correctly, and a small mistake can change a treatment decision. Our interpreters are trained in medical terms, stay neutral, and keep everything private, so the patient and family can just focus on care.'],
            ['Are the interpreters trained in medical language?', 'Yes. Every interpreter is trained in common medical terms, hospital procedures and patient privacy before working with patients.'],
            ['Can the same interpreter stay with me for the whole treatment?', 'Yes. For in-person bookings we try to keep the same interpreter for all your visits, so you feel comfortable and do not have to repeat your story.'],
            ['Is my medical information kept private?', 'Always. Our interpreters follow strict confidentiality rules and never share your information with anyone outside your care team.'],
            ['Can I get a female interpreter?', 'Yes. Tell us when booking and we will arrange a female interpreter wherever possible.'],
        ];
        foreach ($faqs as $i => [$question, $answer]) {
            IcFaq::updateOrCreate(['question' => $question], compact('answer') + ['is_active' => true, 'sort_order' => $i]);
        }

        /* ---------------- hero demo chat ---------------- */
        $chat = [
            ['doctor', 'Doctor', 'English', 'Your scan looks good. We can do the knee surgery next Monday.'],
            ['interpreter', 'Interpreter', 'বাংলা', 'আপনার স্ক্যান রিপোর্ট ভালো। আগামী সোমবার হাঁটুর অপারেশন করা যাবে।'],
            ['patient', 'Patient', 'বাংলা', 'অপারেশনের পর কতদিন হাসপাতালে থাকতে হবে?'],
            ['interpreter', 'Interpreter', 'English', 'How many days will I need to stay in the hospital after surgery?'],
        ];
        foreach ($chat as $i => [$who, $name, $lang, $text]) {
            IcChat::updateOrCreate(['sort_order' => $i], compact('who', 'name', 'lang', 'text') + ['is_active' => true]);
        }
    }
}
