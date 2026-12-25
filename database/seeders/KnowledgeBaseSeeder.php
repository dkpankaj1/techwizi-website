<?php

namespace Database\Seeders;

use App\Models\KnowledgeBaseEntry;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KnowledgeBaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the TechWizi knowledge base used by the AI chat assistant.
     *
     * Content mirrors the live site (services, contact details, process).
     */
    public function run(): void
    {
        $entries = [
            // Business overview
            ['business', 'What does TechWizi do?', 'TechWizi (brand "Wizi") delivers web development, custom software, mobile apps, CCTV & security and IT solutions for growing businesses.'],
            ['business', 'Who is TechWizi for?', 'We work with single-site shops as well as multi-branch teams, from small businesses to growing companies.'],

            // Services
            ['services', 'What services does TechWizi offer?', 'We offer Web Development, Custom Software Development, Mobile App Development, CCTV & Security Solutions and IT Solutions.'],
            ['services', 'Do you build web platforms and web applications?', 'Yes. We build web platforms, custom software and mobile apps, including responsive and search-friendly websites.'],
            ['services', 'What is included in web development?', 'Responsive, fast-loading websites and web applications built with modern standards, clean code and SEO-ready structure.'],
            ['services', 'Do you develop mobile apps?', 'Yes, we offer mobile app development as one of our core services.'],
            ['services', 'Do you provide CCTV and security?', 'Yes. We supply CCTV and IT security as part of our delivery, including hosting setup and security.'],
            ['services', 'Do you offer custom software development?', 'Yes, custom software development is one of our core services for businesses with specific requirements.'],
            ['services', 'Do you provide IT solutions?', 'Yes, IT solutions are among our core services.'],

            // Contact
            ['contact', 'How do I contact TechWizi?', 'You can email techwiziofficial@gmail.com or call +91-9919823355. You can also send an enquiry through the website form.'],
            ['contact', 'What is the TechWizi phone number?', 'Our phone number is +91-9919823355.'],
            ['contact', 'What is the TechWizi email address?', 'Our email is techwiziofficial@gmail.com.'],
            ['contact', 'Where is TechWizi located?', 'Telganwa, Hata-Piprich Road, Kushinagar, Uttar Pradesh 274149, India.'],
            ['contact', 'What are the office hours?', 'Our office hours are Monday to Friday, 9:00-18:00.'],
            ['contact', 'Can I reach you on WhatsApp?', 'Yes, you can reach us on WhatsApp at https://wa.me/919919823355.'],

            // Process / enquiries
            ['process', 'How do I get a quote?', 'Send the enquiry form or call us. We reply within one business day.'],
            ['process', 'How long does a typical project take?', 'Most engagements run four to twelve weeks depending on scope.'],
            ['process', 'How quickly do you reply?', 'We usually reply within one working day.'],
            ['process', 'Do you handle hosting and security?', 'Yes. We set up hosting, CCTV and IT security as part of delivery.'],
        ];

        foreach ($entries as [$category, $question, $answer]) {
            KnowledgeBaseEntry::create([
                'category' => $category,
                'question' => $question,
                'answer' => $answer,
                'is_active' => true,
            ]);
        }
    }
}
