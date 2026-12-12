<?php

namespace Database\Seeders;

use App\Models\CommunityProject;
use App\Models\GalleryItem;
use App\Models\InternationalActivity;
use App\Support\ReferenceMedia;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $community = [
            ['Community Empowerment and Business Digitalization', '2025', 'Empowering the NTB community through Korean language training and business digitalization to enhance tourism and SMEs.', 'This programme combines Korean language training with business digitalization support. The focus is on strengthening tourism and small and medium enterprises in West Nusa Tenggara by connecting language skills, digital tools, and practical business needs.', ['Korean language training', 'Business digitalization', 'Tourism and SMEs'], 'West Nusa Tenggara, Indonesia', 'Funding institution not specified in the source CV', 'activities/community-digitalization.svg'],
            ['IoT-Based Smart Irrigation', '2024', 'Implementation of the Internet of Things for automation and management of drip irrigation at Nurul Haramain Narmada Islamic Boarding School, West Lombok.', 'This project applies the Internet of Things to drip irrigation at Nurul Haramain Narmada Islamic Boarding School. The emphasis is on automation and practical water management for the school environment.', ['Internet of Things', 'Drip irrigation', 'Automation'], 'Nurul Haramain Narmada Islamic Boarding School, West Lombok, Indonesia', 'Funding institution not specified in the source CV', 'activities/smart-irrigation.svg'],
        ];

        foreach ($community as $i => [$title, $year, $summary, $description, $tags, $location, $funding, $thumb]) {
            CommunityProject::updateOrCreate(
                ['title' => $title],
                [
                    'year_label' => $year,
                    'summary' => $summary,
                    'description' => $description,
                    'focus_tags' => $tags,
                    'location' => $location,
                    'funding' => $funding,
                    'thumbnail_media_id' => ReferenceMedia::id($thumb),
                    'sort' => $i + 1,
                    'is_published' => true,
                ],
            );
        }

        $international = [
            ['2019–2022', 'Doctoral study', 'Seoul, South Korea', 'Doctoral Studies at Seoul National University', 'Ph.D. in Technology Management, Economics, and Policy, with an integrated major in Smart City Digital Convergence.'],
            ['2021', 'Professional programme', 'Seoul, South Korea', 'Smart City Global Convergence', 'Program organised by the World Bank and Seoul National University.'],
            ['2020', 'Industry experience', 'South Korea', 'Industry Internship at Cyber-Perseus', 'Industry experience in South Korea alongside doctoral research.'],
            ['2019', 'Seminar', 'South Korea', 'Business Start-Ups in Korea Special Seminars', 'Seminars organised by the Global Start-up Immigration Center and Seoul National University.'],
            ['2024', 'Research presentation', 'South Korea', 'Research presentation on helmeted rider detection', 'Presentation of research on helmeted rider detection in smart parking systems.'],
            ['2021', 'Conference', 'South Korea', 'Presentation of Title Matching System for Integrated Public Lost and Found at ICEAS 2021', 'Presentation of a title matching system for an integrated public lost-and-found service at ICEAS 2021.'],
        ];

        foreach ($international as $i => [$year, $type, $location, $title, $description]) {
            InternationalActivity::updateOrCreate(
                ['title' => $title],
                ['year_label' => $year, 'type' => $type, 'location' => $location, 'description' => $description, 'sort' => $i + 1, 'is_visible' => true],
            );
        }

        $gallery = [
            ['Profile photograph — Ida Bagus Ketut Widiartha', 'Academic Activities', 'photo', 'profile/Ida-Bagus-Widiartha.webp', 'Ida Bagus Ketut Widiartha standing outdoors in falling snow'],
            ['Smart parking research — documentation pending', 'Research Projects', 'illustration', 'research/ai-vision.svg', 'Illustration representing AI and computer vision research'],
            ['IoT irrigation project — documentation pending', 'Community Engagement', 'illustration', 'activities/smart-irrigation.svg', 'Illustration of an IoT-controlled drip irrigation system'],
            ['Doctoral studies in Seoul — documentation pending', 'International Activities', 'illustration', 'activities/international.svg', 'Illustration of international academic collaboration'],
            ['International conference presentation — documentation pending', 'Conferences', 'illustration', 'gallery/conference.svg', 'Illustration of a conference presentation'],
            ['Community business digitalisation — documentation pending', 'Community Engagement', 'illustration', 'activities/community-digitalization.svg', 'Illustration of a local shop connected to a mobile digital platform'],
            ['Teaching session — documentation pending', 'Teaching Activities', 'illustration', 'gallery/teaching.svg', 'Illustration of a teaching session'],
            ['Campus and smart-city research context — documentation pending', 'Academic Activities', 'illustration', 'research/smart-city.svg', 'Illustration of a connected city skyline'],
        ];

        foreach ($gallery as $i => [$title, $category, $kind, $media, $caption]) {
            GalleryItem::updateOrCreate(
                ['title' => $title],
                [
                    'category' => $category,
                    'kind' => $kind,
                    'media_id' => ReferenceMedia::id($media),
                    'caption' => $caption,
                    'sort' => $i + 1,
                    'is_visible' => true,
                ],
            );
        }
    }
}
