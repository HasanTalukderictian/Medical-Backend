<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\TestimonialSetting;
use Illuminate\Database\Seeder;

/**
 * php artisan db:seed --class=TestimonialSeeder
 * Bam pasher lekha ar 4 ta review banay (website er Testominal.jsx er motoi).
 * Age thekei thakle kichu bodlay na. Photo admin panel theke upload korte hobe
 * (na korle website nijer local photo dekhay, slug diye mil kore).
 */
class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        if (! TestimonialSetting::query()->exists()) {
            TestimonialSetting::create(TestimonialSetting::defaults());
        }

        if (Testimonial::query()->exists()) {
            return;
        }

        $items = [
            ['maleena-gomez', 'Maleena Gomez', 'Check-up & surgery',
                'Akashbari Medical has not only guided me and my family during my check up and post-operative period but also monitored each & every steps of my treatment like an extended family. Due to their guidance we could save at least 15-20% treatment cost.'],
            ['muhib-ahmed-shahin', 'Dr. Muhib Ahmed Shahin', 'Diagnosis & treatment',
                'I found out about Akashbari Medical Healthcare through a family friend. I was kindly advised and also guided with choosing the right doctor for diagnosis and also the whole process. I really appreciate the service and kind help Akashbari Medical Healthcare provide during the treatment period.'],
            ['anwar-hossain-pahari', 'Anwar Hossain Pahari', 'Medical visa',
                'Akashbari Medical helped me getting the medical visa. They actually organized all the papers regarding the visa. They arranged meeting With the doctor and provided me the best facility. They called and asked me about my health and other problems as if I Were their full responsibility.'],
            ['zulia-akhter', 'Zulia Akhter', 'Health check-up',
                'It was great experience with Akashbari Medical. I was kindly advised & also guided with choosing the right doctor. I really appreciate the service & kind help they provided during the check-up, tests & getting the reports on time. It all went very smoothly for me.'],
        ];

        foreach ($items as $i => [$slug, $name, $tag, $text]) {
            Testimonial::create([
                'slug' => $slug,
                'name' => $name,
                'location' => 'Dhaka, Bangladesh',
                'tag' => $tag,
                'rating' => 5,
                'text' => $text,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
