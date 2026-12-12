<?php

namespace Database\Seeders;

use App\Models\IntellectualProperty;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResearchArea;
use App\Support\ReferenceMedia;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ResearchSeeder extends Seeder
{
    /**
     * @var array<string, ResearchArea>
     */
    private array $areas = [];

    public function run(): void
    {
        $this->seedAreas();
        $this->seedProjects();
        $this->seedPublications();
        $this->seedIntellectualProperty();
    }

    private function seedAreas(): void
    {
        $areas = [
            ['Artificial Intelligence & Computer Vision', 'Artificial Intelligence', 'Machine learning, deep learning, image classification, facial recognition, and intelligent recognition systems.', 'research/ai-vision.svg', true],
            ['Smart City & Digital Convergence', 'Smart City', 'Smart urban environments, intelligent transportation, and integrated digital technologies.', 'research/smart-city.svg', true],
            ['Technology Management & Innovation', 'Technology Management', 'Technology adoption, innovation management, behavioral analysis, and technology policy.', 'research/technology-management.svg', true],
            ['Smart Systems & Internet of Things', 'Smart Systems & IoT', 'Intelligent monitoring, connected devices, automation, smart parking, and agricultural technology.', 'research/iot.svg', true],
            ['Decision Support & Optimization', 'Decision Support Systems', 'Multi-criteria decision-making, fuzzy logic, genetic algorithms, and computational optimization.', 'research/decision-support.svg', true],
            ['Information Systems & IT Governance', 'Information Systems', 'Information system development, IT governance, software quality, and digital transformation.', 'research/information-systems.svg', true],
            ['Computer Vision', 'Computer Vision', 'Image analysis, recognition, and visual inspection.', null, false],
            ['Smart Tourism', 'Smart Tourism', 'Intelligent tourism recommendation and geographic information systems.', null, false],
            ['Educational Technology', 'Educational Technology', 'Technology acceptance, digital learning, and multimedia content.', null, false],
        ];

        foreach ($areas as $i => [$name, $short, $description, $icon, $featured]) {
            $area = ResearchArea::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'short_label' => $short,
                    'description' => $description,
                    'icon_media_id' => $icon ? ReferenceMedia::id($icon) : null,
                    'is_featured' => $featured,
                    'is_visible' => true,
                    'sort' => $i + 1,
                ],
            );

            $this->areas[$short] = $area;
        }
    }

    private function seedProjects(): void
    {
        $projects = [
            ['AI-Based Smart Parking System', 'Improving facial and license plate recognition using computer vision, automatic shutter systems, and incremental learning methods.', 'Research into more effective, secure parking access using computer vision and incremental learning. The work examines helmeted facial recognition, license plate recognition, automatic shutter control, and connected parking infrastructure in a university setting.', '2024', 'Artificial Intelligence', null, 'research/ai-vision.svg', ['Artificial Intelligence', 'Computer Vision', 'Smart Systems & IoT', 'Smart City'], true],
            ['Sustainability of International Community Engagement', 'Evaluating international community engagement programs using Behavioral Reasoning Theory and the Theory of Planned Behavior.', 'An evaluation of the sustainability and impact of an international community engagement program, using Behavioral Reasoning Theory and the Theory of Planned Behavior to understand participant decisions and outcomes.', null, 'Technology Management', null, 'research/technology-management.svg', ['Technology Management'], true],
            ['Skyline Query and Multi-Criteria Decision-Making', 'Integrating Skyline Query and TOPSIS to support structural official selection through multiple decision criteria.', 'A decision-support study that combines Skyline Query with the TOPSIS multi-criteria decision-making method, applied to the selection of structural officials using multiple criteria.', null, 'Decision Support Systems', null, 'research/decision-support.svg', ['Decision Support Systems'], true],
            ['Intelligent Tourism Recommendation System', 'Applying fuzzy logic, geographic information systems, and genetic algorithms to tourism recommendations and travel route optimization.', 'Research on intelligent tourism recommendations and travel routes for Lombok, combining fuzzy logic, geographic information systems, and genetic algorithms.', null, 'Smart Tourism', null, 'research/smart-city.svg', ['Smart Tourism', 'Decision Support Systems'], true],
            ['Building Damage Classification', 'Investigating machine learning and image processing techniques for recognition and classification of structural cracks.', 'Image-processing and machine-learning research on recognising and classifying building cracks, including work connected to building damage after the Lombok earthquake.', null, 'Computer Vision', null, 'research/information-systems.svg', ['Computer Vision', 'Artificial Intelligence'], true],
            ['Technology Adoption in Higher Education', 'Examining students’ acceptance of learning technologies and lecturers’ intentions to develop multimedia learning content.', 'Research on how students and lecturers adopt digital learning technologies, including acceptance of new learning frameworks and intentions to create multimedia learning content.', null, 'Educational Technology', null, 'research/technology-management.svg', ['Educational Technology', 'Technology Management'], true],
            ['Evaluation of the Sustainability of the Impact of the International KKN Program on the NTB Community: Perspectives of Behavioral Reasoning Theory and Theory of Planned Behavior', 'An evaluation of the sustainability and community impact of the International KKN program in West Nusa Tenggara.', 'An evaluation of the sustainability and impact of the International KKN program on the NTB community, examined through Behavioral Reasoning Theory and the Theory of Planned Behavior.', '2025', 'Technology Management', 'University of Mataram', 'research/technology-management.svg', ['Technology Management'], false],
            ['Improving the Effectiveness of Facial and License Plate Recognition Systems in Smart Parking Systems by Using Automatic Shutter Systems and Relearning Process Innovations', 'A funded project on facial and license plate recognition, automatic shutters, and relearning processes for smart parking.', 'A research project focused on improving recognition effectiveness in smart parking through automatic shutter systems and relearning process innovations.', '2024', 'Computer Vision', 'University of Mataram', 'research/ai-vision.svg', ['Computer Vision', 'Artificial Intelligence', 'Smart Systems & IoT', 'Smart City'], false],
            ['Designing and Developing a Pornographic Video Detection System and Its Application on Android Smartphone', 'Design and development of a video detection system for Android smartphones.', 'A research and development project on a pornographic video detection system and its application on Android smartphones.', '2018–2019', 'Computer Vision', null, 'research/ai-vision.svg', ['Computer Vision', 'Artificial Intelligence'], false],
            ['Optimization of the Geographic Information System for Tourism NTB Using ME-GA to Improve Services in Tourism', 'Optimising a tourism geographic information system for West Nusa Tenggara using a multi-element genetic algorithm.', 'A project on optimising the geographic information system for tourism in West Nusa Tenggara using a multi-element genetic algorithm to improve tourism services.', '2018', 'Smart Tourism', null, 'research/smart-city.svg', ['Smart Tourism', 'Information Systems'], false],
        ];

        foreach ($projects as $i => [$title, $summary, $description, $year, $category, $funding, $thumb, $areas, $featured]) {
            $project = Project::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'summary' => $summary,
                    'description' => $description,
                    'year_label' => $year,
                    'category' => $category,
                    'funding' => $funding,
                    'thumbnail_media_id' => ReferenceMedia::id($thumb),
                    'is_featured' => $featured,
                    'is_published' => true,
                    'sort' => $i + 1,
                ],
            );

            $project->researchAreas()->sync(
                collect($areas)->map(fn (string $name) => $this->areas[$name]->id)->all(),
            );
        }
    }

    private function seedPublications(): void
    {
        $publications = [
            [2025, 'Computer Vision', 'Journal Article', 'Incremental CNN-k-NN Hybrid Facial Recognition for Helmeted Facial Recognition in IoT-Enabled Smart Parking: A Case Study at Universitas Mataram', 'Jurnal Teknik Informatika (JUTIF)', 'https://jutif.if.unsoed.ac.id/index.php/jurnal/article/view/5447'],
            [2025, 'Decision Support Systems', null, 'Integration of Skyline Query with the TOPSIS MCDM Method: A Case Study on Structural Official Selection', null, null],
            [2024, 'Computer Vision', null, 'Boosting Time Efficiency in Helmeted Face Recognition with Transfer Learning and k-NN', null, null],
            [2024, 'Smart Systems & IoT', null, 'Implementation of IoT for Irrigation System at Nurul Haramain Islamic Boarding School, Narmada, West Lombok', null, null],
            [2024, 'Smart Systems & IoT', null, 'Integrated Notification System for Smart Parking Security Using Bot Telegram', null, null],
            [2024, 'Information Systems', null, 'Management and Development of Tourist Village Websites in Sokong Village, North Lombok', null, null],
            [2023, 'Educational Technology', null, 'Analysis of Professors’ Intention to Create Multimedia Contents: A Case in Indonesia Using Behavioral Reasoning Theory', null, null],
            [2023, 'Educational Technology', null, 'Analysis of Resilience of Education System in Higher Education Due to Covid-19 Pandemic in Indonesia: A Systematic Literature Review', null, null],
            [2023, 'Artificial Intelligence', null, 'Concrete Damage Interpretation Based on Acoustic Emission Signal Using Discrete Wavelet Analysis, PCA and SVM Classifier', null, null],
            [2023, 'Educational Technology', null, 'Measuring and Analyzing Students’ Acceptance toward a New Learning Framework: A Case in Indonesia Using Extension of Technology Acceptance Model', null, null],
            [2023, 'Educational Technology', null, 'Relation of Determinant Factors and Their Effect on Improving the Online Learning: A Systematic Literature Review', null, null],
            [2021, 'Information Systems', null, 'Analisis Tata Kelola Teknologi Informasi Untuk Mendefinisikan Arsitektur Informasi Dengan Framework COBIT 4.1 (Studi Kasus Instalasi Rawat Jalan RSUD Prov. NTB)', null, null],
            [2021, 'Computer Vision', null, 'Klasifikasi Jenis dan Tingkat Kesegaran Daging Berdasarkan Warna, Tekstur dan Invariant Moment Menggunakan Klasifikasi LDA', null, null],
            [2020, 'Smart Tourism', 'Journal Article', 'Aplikasi Pertimbangan Wisata di Pulau Lombok dengan Metode Fuzzy Mamdani & Algoritma Genetika', 'Jurnal Teknologi Informasi dan Ilmu Komputer (JTIIK)', null],
            [2020, 'Computer Vision', 'Conference Paper', 'Building Crack Due to Lombok Earthquake Classification Based on GLCM Features and SVM Classifier', 'International Conference on Advanced Mechatronics, Intelligent Manufacture, and Industrial Automation (ICAMIMIA)', null],
            [2020, 'Computer Vision', null, 'Buildings Cracks Classification Using Zoning and Invariant Moment Features and Quadratic Discriminant Analysis Classifier', null, null],
            [2020, 'Computer Vision', null, 'Classification of Building Cracks Image Using the Convolutional Neural Network Method', null, null],
            [2019, 'Computer Vision', null, 'Fast Pornographic Image Recognition Using Compact Holistic Features and Multi-Layer Neural Network', null, null],
            [2018, 'Decision Support Systems', null, 'Traveling Salesman Problem Using Multi-Element Genetic Algorithm', null, null],
        ];

        foreach ($publications as $i => [$year, $area, $type, $title, $venue, $url]) {
            Publication::updateOrCreate(
                ['title' => $title],
                [
                    'year' => $year,
                    'research_area_id' => $this->areas[$area]->id ?? null,
                    'type' => $type,
                    'venue' => $venue,
                    'url' => $url,
                    'sort' => $i + 1,
                    'is_published' => true,
                ],
            );
        }
    }

    private function seedIntellectualProperty(): void
    {
        $records = [
            [2025, 'Integrated Reasoning-Behavior Model (IRBM) as an Approach to the Evaluation of Determining Factors in Participant Decisions to Participate in Programs/Events and Their Impacts', 'granted', null],
            [2024, 'Website Desa Sokong', 'granted', null],
            [2024, 'Modul Formulasi Permen Madu Trigona (Gummy Candy)', 'granted', null],
            [2023, 'AI-Based Smart Parking System Architecture', 'granted', null],
            [2021, 'Server and Method for Managing Lost Article and Found Article', 'registered', 'PN139746'],
            [2018, 'WISDAS Intelligent Tourism Android Application', 'granted', 'EC00201826660'],
            [2018, 'Lombok Tourism Recommendation Android Application Using Fuzzy Mamdani and Genetic Algorithms', 'granted', 'EC00201852898'],
        ];

        foreach ($records as $i => [$year, $title, $status, $reference]) {
            IntellectualProperty::updateOrCreate(
                ['title' => $title],
                ['year' => $year, 'status' => $status, 'reference' => $reference, 'sort' => $i + 1, 'is_published' => true],
            );
        }
    }
}
