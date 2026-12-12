<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use App\Support\ReferenceMedia;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->pages() as $sort => $data) {
            $page = Page::updateOrCreate(
                ['template' => $data['template']],
                [
                    'slug' => $data['slug'],
                    'title' => $data['title'],
                    'eyebrow' => $data['eyebrow'],
                    'heading' => $data['heading'],
                    'intro' => $data['intro'],
                    'seo_title' => $data['seo_title'],
                    'seo_description' => $data['seo_description'],
                    'seo_keywords' => $data['seo_keywords'] ?? null,
                    'og_image_id' => ReferenceMedia::og()?->id,
                    'robots' => 'index, follow',
                    'is_published' => true,
                    'sort' => $sort,
                ],
            );

            foreach ($data['sections'] as $sectionSort => $section) {
                PageSection::updateOrCreate(
                    ['page_id' => $page->id, 'key' => $section[0]],
                    [
                        'eyebrow' => $section[1] ?? null,
                        'heading' => $section[2] ?? null,
                        'body' => $section[3] ?? null,
                        'is_visible' => true,
                        'sort' => $sectionSort,
                    ],
                );
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function pages(): array
    {
        return [
            [
                'template' => 'home',
                'slug' => 'home',
                'title' => 'Ida Bagus Ketut Widiartha, Ph.D. — Lecturer & Researcher',
                'eyebrow' => 'Lecturer · Researcher · Technology Practitioner',
                'heading' => 'Connecting|Technology,|Knowledge|and Society.',
                'intro' => 'I am Ida Bagus Ketut Widiartha, a lecturer and researcher in Informatics Engineering at the University of Mataram, Indonesia. My work focuses on artificial intelligence, smart systems, technology management, and their applications in education and society.',
                'seo_title' => 'Ida Bagus Ketut Widiartha, Ph.D. — Lecturer & Researcher',
                'seo_description' => 'Academic website of Ida Bagus Ketut Widiartha, Ph.D. — research in artificial intelligence, computer vision, smart systems, and technology management at the University of Mataram.',
                'seo_keywords' => 'Ida Bagus Ketut Widiartha,IBK Widiartha,University of Mataram,Informatics Engineering,artificial intelligence,computer vision,smart systems,smart city digital convergence,Internet of Things,technology management,academic publications,Indonesia',
                'sections' => [
                    ['research', 'Research', 'Research Interests & **Expertise.**', 'Six lines of inquiry, one connected practice. Intelligent computing, technology management, and digital systems are treated as one field of practice: technical, social, and placed in context.'],
                    ['indicators', 'Academic contributions', 'Measured in contributions, not noise.', 'A snapshot of citation indicators and recorded intellectual property from the December 2025 curriculum vitae.'],
                    ['selected_work', 'Selected work', 'Research with a **place** in the world.', 'Projects move between computer vision, connected systems, decision support, and the social questions that determine whether technology is adopted and sustained.'],
                    ['about', 'About me', 'A researcher at the meeting point of systems and **society.**', "I am a lecturer and researcher at the University of Mataram with an academic background in electrical engineering, information technology, and technology management.\n\nI received my Ph.D. from Seoul National University, South Korea, specializing in Technology Management, Economics, and Policy, with an integrated major in Smart City Digital Convergence.\n\nMy research interests include artificial intelligence, smart systems, technology adoption, decision support systems, and the application of digital technologies to societal challenges."],
                    ['publications', 'Publications', 'Recent **Publications.**', 'Selected peer-reviewed publications from the academic record. Metadata is shown only where verified.'],
                    ['teaching', 'Teaching', 'Teaching & Student **Supervision.**', 'Courses connect computing foundations, software craft, intelligent systems, and the contexts in which technology is used.'],
                    ['activities', 'Beyond the classroom', 'Community & International **Activities.**', 'Community fieldwork and international academic engagement are part of the same practice.'],
                    ['cta', 'Collaboration', "Let's Work **Together.**", 'I welcome opportunities for collaborative research, academic partnerships, student research projects, and technology development in artificial intelligence, smart systems, and technology management.'],
                ],
            ],
            [
                'template' => 'about',
                'slug' => 'about',
                'title' => 'About',
                'eyebrow' => 'About',
                'heading' => 'A scholar at the intersection of technology and **society.**',
                'intro' => 'My work brings together artificial intelligence, smart systems, technology management, and information systems — with a focus on applications that matter to education and communities.',
                'seo_title' => 'About | Ida Bagus Ketut Widiartha, Ph.D.',
                'seo_description' => 'Biography, education, professional experience, memberships, and awards of Ida Bagus Ketut Widiartha, Ph.D., lecturer at the University of Mataram.',
                'sections' => [
                    ['biography', 'Biography', 'Research, teaching, and academic **leadership.**', "I am Ida Bagus Ketut Widiartha, a lecturer and researcher in the Department of Informatics Engineering, Faculty of Engineering, University of Mataram, Indonesia.\n\nI received my Ph.D. from Seoul National University, South Korea, specializing in Technology Management, Economics, and Policy, with an integrated major in Smart City Digital Convergence. I hold a master's degree in Information Technology from Universitas Gadjah Mada and a bachelor's degree in Electrical Engineering from Universitas Udayana.\n\nMy academic interests bring together artificial intelligence, smart systems, technology management, and information systems. My research includes computer vision, intelligent transportation, decision support systems, technology adoption, and the application of digital technologies in education and community development.\n\nBeyond teaching and research, I have experience in academic leadership, institutional IT management, professional organizations, and international academic activities."],
                    ['principle', 'Research principle', null, 'Research is most useful when it can be understood, adopted, and sustained by the people it is meant to serve.'],
                    ['education', 'Academic background', 'Education', 'Formal training across electrical engineering, information technology, and technology management.'],
                    ['experience', 'Career', 'Professional experience', 'Academic leadership, institutional IT management, teaching, and international professional experience.'],
                    ['recognition', 'Recognition', 'Memberships & awards', 'Professional affiliations and selected recognition recorded in the December 2025 curriculum vitae.'],
                    ['cta', 'Collaborate', 'Interested in working **together?**', 'I am open to research collaboration, academic exchange, and student research projects in intelligent systems, computer vision, and technology management.'],
                ],
            ],
            [
                'template' => 'research',
                'slug' => 'research',
                'title' => 'Research',
                'eyebrow' => 'Research',
                'heading' => 'Intelligent systems for **real-world** challenges.',
                'intro' => 'My research explores intelligent computing, technology management, and digital solutions for real-world challenges. The work brings together computer vision, smart systems, decision support, and the social dimensions of technology adoption.',
                'seo_title' => 'Research | Ida Bagus Ketut Widiartha, Ph.D.',
                'seo_description' => 'Research overview, interests, projects, and intellectual property of Ida Bagus Ketut Widiartha, Ph.D., covering artificial intelligence, computer vision, smart systems, and technology management.',
                'sections' => [
                    ['approach', 'Approach', 'Applied research with a **human** dimension.', "The research programme connects computational methods with the contexts in which they are used: campuses, public services, tourism, agriculture, classrooms, and local communities.\n\nProjects combine technical development with evaluation, decision-making, and adoption. The aim is not only to build intelligent systems, but to understand whether they are useful, usable, and sustainable."],
                    ['approach_1', 'Approach', 'Computational methods', 'Machine learning, computer vision, fuzzy logic, genetic algorithms, and multi-criteria decision-making.'],
                    ['approach_2', 'Approach', 'Systems thinking', 'Connecting data, people, infrastructure, and institutions into coherent digital services.'],
                    ['approach_3', 'Approach', 'Real-world evaluation', 'Studying adoption, behaviour, governance, and long-term impact alongside technical performance.'],
                    ['areas', 'Expertise', 'Research **areas.**', 'Six connected areas that frame research, teaching, and supervision.'],
                    ['projects', 'Project archive', 'Selected **projects.**', '10 selected projects and research records. Browse selected projects and research records below.'],
                    ['ip', 'Intellectual property', 'Recorded **work.**', 'A record of intellectual property listed in the December 2025 curriculum vitae, with status and registration references where available.'],
                    ['cta', 'Research collaboration', 'Build the next project with **us.**', 'I welcome collaboration on applied artificial intelligence, smart systems, computer vision, decision support, and technology management, especially where research can create practical value for communities and institutions.'],
                ],
            ],
            [
                'template' => 'publications',
                'slug' => 'publications',
                'title' => 'Publications',
                'eyebrow' => 'Publications',
                'heading' => 'A record of **scholarly work.**',
                'intro' => 'Explore peer-reviewed publications across artificial intelligence, computer vision, smart systems, education, tourism, and information systems. Filter by year, research area, and classification.',
                'seo_title' => 'Publications | Ida Bagus Ketut Widiartha, Ph.D.',
                'seo_description' => 'Searchable academic publication record of Ida Bagus Ketut Widiartha, Ph.D., with year, research area, classification, and verified links where available.',
                'sections' => [
                    ['archive', 'Publication archive', 'All **publications.**', 'Browse the verified publication record by year, research area, and classification.'],
                    ['cta', 'Follow the record', 'Follow the **research record.**', 'DOI numbers, author lists, citation counts, and indexing claims are intentionally omitted when unknown.'],
                ],
            ],
            [
                'template' => 'teaching',
                'slug' => 'teaching',
                'title' => 'Teaching',
                'eyebrow' => 'Teaching',
                'heading' => 'Teaching & Student **Supervision.**',
                'intro' => 'My teaching combines computing fundamentals, software development, intelligent systems, and applied digital technologies. Courses are designed to connect theory with practical work, ethical awareness, and real community or industry contexts.',
                'seo_title' => 'Teaching | Ida Bagus Ketut Widiartha, Ph.D.',
                'seo_description' => 'Courses and student supervision themes in programming, intelligent systems, information systems, and digital technology at the University of Mataram.',
                'sections' => [
                    ['approach', 'Approach', 'From fundamentals to meaningful **application.**', 'Courses begin with clear conceptual foundations, then move into practical work: building, testing, evaluating, and reflecting. Students are encouraged to connect technical decisions with the people, institutions, and contexts they serve.'],
                    ['groups', 'Teaching portfolio', 'Course **groups.**', 'Course materials and presentation files are shared with enrolled students through the university learning platform.'],
                    ['supervision', 'Student supervision', 'Research themes for **students.**', 'I supervise student research across applied computing, intelligent systems, and the management of technology. These are starting points for conversation, not a fixed list.'],
                    ['cta', 'Supervision', 'Have a research **idea?**', 'Prepare a short description of the problem, the context, and the data or methods you would like to explore. Prospective students are welcome to get in touch.'],
                ],
            ],
            [
                'template' => 'community',
                'slug' => 'community',
                'title' => 'Community Engagement',
                'eyebrow' => 'Community engagement',
                'heading' => 'Technology for Community **Development.**',
                'intro' => 'Applying academic knowledge and digital technologies to support local communities in Lombok and West Nusa Tenggara.',
                'seo_title' => 'Community Engagement | Ida Bagus Ketut Widiartha, Ph.D.',
                'seo_description' => 'Community development work in Lombok and West Nusa Tenggara, including business digitalisation and IoT-based smart irrigation.',
                'sections' => [
                    ['projects', 'Fieldwork', 'Selected community **projects.**', 'Projects connect academic knowledge with practical needs identified by communities and local institutions.'],
                    ['focus', 'Focus', 'Where technology meets **community.**', 'The work is organised around practical areas where digital tools can support local capacity and opportunity.'],
                    ['focus_smart_farming', 'Focus', 'Smart farming', 'Connecting sensors, water management, and practical automation to agricultural and school environments.'],
                    ['focus_digital_literacy', 'Focus', 'Digital literacy', 'Helping community members use digital tools with confidence, safety, and purpose.'],
                    ['focus_tourism', 'Focus', 'Tourism development', 'Supporting destination information, village websites, and digital services for local tourism.'],
                    ['focus_business', 'Focus', 'Business digitalization', 'Strengthening small businesses through digital presence, operations, and market access.'],
                    ['notes', 'Project notes', 'Field **notes.**', 'Community project descriptions are based on the December 2025 curriculum vitae. Documentation photographs will be added only when authentic project images are available.'],
                    ['cta', 'Community collaboration', 'Have a community challenge worth **exploring?**', 'I am interested in community-based projects that combine appropriate technology, local knowledge, and sustainable capacity building.'],
                ],
            ],
            [
                'template' => 'international',
                'slug' => 'international',
                'title' => 'International Activities',
                'eyebrow' => 'International activities',
                'heading' => 'International Academic **Engagement.**',
                'intro' => 'My international academic experience includes doctoral studies, industry experience, international conferences, and professional training in smart city development and entrepreneurship.',
                'seo_title' => 'International Activities | Ida Bagus Ketut Widiartha, Ph.D.',
                'seo_description' => 'International academic experience of Ida Bagus Ketut Widiartha, Ph.D., including doctoral study in South Korea, conferences, training, and research presentations.',
                'sections' => [
                    ['timeline', 'Experience', 'An international **timeline.**', 'Doctoral study, professional programmes, industry experience, conferences, and research presentations.'],
                    ['gallery', 'Photographs', 'International work in **focus.**', 'A space for authentic documentation from study, conferences, professional programmes, and collaborations.'],
                    ['collaboration', 'Future collaborations', 'Open to future **collaboration**', "I welcome conversations about joint research, academic exchange, visiting lectures, and collaborative projects in artificial intelligence, smart systems, smart cities, and technology management.\n\nJoint research proposals and publications\nAcademic exchange and visiting scholar activity\nGuest lectures and research seminars\nSmart city, IoT, and community technology projects\n\nThis page describes academic and professional experience from the curriculum vitae. It does not imply a current formal partnership or institutional agreement unless one is separately documented."],
                    ['cta', 'Start a conversation', 'Share the **research theme.**', 'Share the research theme, institution, and intended format of collaboration. I will respond to relevant academic enquiries.'],
                ],
            ],
            [
                'template' => 'gallery',
                'slug' => 'gallery',
                'title' => 'Gallery',
                'eyebrow' => 'Gallery',
                'heading' => 'Moments from research, teaching, and community **work.**',
                'intro' => 'A curated visual archive. Real photographs are used where available; missing documentation is shown as a clearly labelled illustration rather than a fabricated image.',
                'seo_title' => 'Gallery | Ida Bagus Ketut Widiartha, Ph.D.',
                'seo_description' => 'A photographic archive of academic activities, research projects, international activities, conferences, community engagement, and teaching.',
                'sections' => [
                    ['archive', 'Archive index', 'Browse the **archive.**', 'Browse the archive by activity type; all entries are shown below.'],
                    ['note', 'Documentation', 'A note on the archive', 'The gallery currently contains a real profile portrait and clearly labelled placeholder illustrations. No fabricated photographs of the website owner, students, or activities are used. Replace the placeholder files and gallery records with authentic documentation when available.'],
                ],
            ],
            [
                'template' => 'contact',
                'slug' => 'contact',
                'title' => 'Contact',
                'eyebrow' => 'Contact',
                'heading' => "Let's **Connect.**",
                'intro' => 'I welcome opportunities for collaborative research, academic partnerships, student research projects, and technology development.',
                'seo_title' => 'Contact | Ida Bagus Ketut Widiartha, Ph.D.',
                'seo_description' => 'Contact Ida Bagus Ketut Widiartha, Ph.D. at the Department of Informatics Engineering, University of Mataram, for research collaboration and academic enquiries.',
                'sections' => [
                    ['direct', 'Direct contact', 'Direct **contact**', 'Department of Informatics Engineering, Faculty of Engineering, University of Mataram.'],
                    ['guidance', 'Research collaboration', 'What to include in your **message**', "Collaborative research in artificial intelligence, computer vision, smart systems, and technology management\nAcademic partnerships and international exchange\nStudent research projects and supervision enquiries\nTechnology development for communities and public institutions\n\nFor student supervision enquiries, include a short description of the proposed problem, the context, and any data or methods you hope to use."],
                    ['note', 'Contact channel', 'No contact **form.**', 'This website does not use a contact form. Email is the intentional contact channel, so messages arrive directly in the institutional inbox.'],
                ],
            ],
        ];
    }
}
