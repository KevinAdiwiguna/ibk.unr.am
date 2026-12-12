<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\SocialLink;
use App\Support\ReferenceMedia;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'Ida Bagus Ketut Widiartha',
                'display_title' => 'Ida Bagus Ketut Widiartha, Ph.D.',
                'professional_title' => 'Lecturer · Researcher · Technology Practitioner',
                'biography' => "I am Ida Bagus Ketut Widiartha, a lecturer and researcher in the Department of Informatics Engineering, Faculty of Engineering, University of Mataram, Indonesia.\n\nI received my Ph.D. from Seoul National University, South Korea, specializing in Technology Management, Economics, and Policy, with an integrated major in Smart City Digital Convergence. I hold a master's degree in Information Technology from Universitas Gadjah Mada and a bachelor's degree in Electrical Engineering from Universitas Udayana.\n\nMy academic interests bring together artificial intelligence, smart systems, technology management, and information systems. My research includes computer vision, intelligent transportation, decision support systems, technology adoption, and the application of digital technologies in education and community development.\n\nBeyond teaching and research, I have experience in academic leadership, institutional IT management, professional organizations, and international academic activities.",
                'short_bio' => 'Lecturer and researcher in Informatics Engineering at the University of Mataram, Indonesia.',
                'location' => 'Mataram, Lombok, West Nusa Tenggara, Indonesia',
                'email' => 'widi@unram.ac.id',
                'phone' => null,
                'affiliation' => 'University of Mataram',
                'department' => 'Department of Informatics Engineering, Faculty of Engineering',
                'address' => 'Jl. Majapahit No. 62, Mataram, Lombok, West Nusa Tenggara, Indonesia',
                'photo_media_id' => ReferenceMedia::id('profile/Ida-Bagus-Widiartha.webp'),
                'cv_media_id' => null,
                'teaching_since' => '2019',
                'research_principle' => 'Research is most useful when it can be understood, adopted, and sustained by the people it is meant to serve.',
                'footer_role' => 'Lecturer, researcher & technology practitioner.',
            ],
        );

        $links = [
            ['Google Scholar', 'https://scholar.google.co.id/citations?user=ywMfBI8AAAAJ&hl=en', 'logos/google-scholar.svg', 'Citations and publication history', 1],
            ['Scopus', 'https://www.scopus.com/authid/detail.uri?authorId=56724266000', 'logos/scopus.svg', 'Author ID 56724266000', 2],
            ['ORCID', 'https://orcid.org/0000-0002-8014-6653', 'logos/orcid.svg', '0000-0002-8014-6653', 3],
            ['SINTA', 'https://sinta.kemdikbud.go.id/authors/profile/6011029', null, 'Author profile 6011029', 4],
            ['ResearchGate', 'https://www.researchgate.net/profile/Ida-Bagus-Widiartha', 'logos/researchgate.svg', 'Research profile and outputs', 5],
        ];

        foreach ($links as $link) {
            SocialLink::updateOrCreate(
                ['url' => $link[1]],
                [
                    'label' => $link[0],
                    'icon_media_id' => $link[2] ? ReferenceMedia::id($link[2]) : null,
                    'handle' => $link[3],
                    'group' => 'academic',
                    'sort' => $link[4],
                    'is_visible' => true,
                ],
            );
        }
    }
}
