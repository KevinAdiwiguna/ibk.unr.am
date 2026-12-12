<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\SupervisionTheme;
use App\Models\TeachingGroup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TeachingSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            [
                'Programming & Computing',
                'Building the foundations of computational thinking, algorithm design, and program implementation.',
                [
                    ['Algorithms and Data Structures', 'Core algorithmic techniques and data structures, with emphasis on complexity, correctness, and practical implementation.', ['Complexity analysis and algorithm tracing', 'Implementing lists, stacks, queues, trees, and graphs', 'Designing solutions for sorting, searching, and graph problems'], 'VisuAlgo visualisations', 'https://visualgo.net/en'],
                    ['Algorithms and Programming', 'An introduction to program design, control structures, functions, and problem-solving with a modern programming language.', ['Control flow and function design', 'Array and string processing', 'Structured problem-solving exercises'], 'Python tutorial', 'https://docs.python.org/3/tutorial/'],
                    ['Visual Programming', 'Event-driven and visual development concepts for building interactive desktop or web interfaces.', ['Interface and event design', 'Component-based application construction', 'Small application project'], null, null],
                    ['Numerical Methods', 'Numerical techniques for solving mathematical problems computationally, including approximation and error analysis.', ['Root finding and interpolation', 'Numerical integration and differentiation', 'Solving linear systems computationally'], 'SciPy documentation', 'https://docs.scipy.org/doc/scipy/'],
                ],
            ],
            [
                'Intelligent Systems & Modeling',
                'Understanding intelligent computation, modelling, and the design of systems that support decisions.',
                [
                    ['Fuzzy Logic', 'Fuzzy sets, membership functions, inference systems, and applications to decision-making and control.', ['Designing membership functions', 'Building Mamdani and Sugeno inference systems', 'Applying fuzzy logic to a case study'], 'scikit-fuzzy documentation', 'https://scikit-fuzzy.readthedocs.io/'],
                    ['Agent-Based Modeling', 'Modelling complex systems through autonomous agents, interaction rules, and simulation experiments.', ['Defining agent behaviours and environments', 'Running and interpreting simulation experiments', 'Analysing emergent patterns'], 'NetLogo', 'https://ccl.northwestern.edu/netlogo/'],
                    ['Smart City Applications', 'Applied smart-city concepts, digital services, and intelligent systems for urban and community contexts.', ['Mapping a local service challenge', 'Designing a smart-city application concept', 'Evaluating feasibility and social impact'], null, null],
                ],
            ],
            [
                'Information Systems & Software',
                'Designing, building, and evaluating information systems and software with attention to quality and governance.',
                [
                    ['Information Systems', 'Information system concepts, analysis, design, implementation, and the relationship between systems and organisations.', ['Requirements and stakeholder analysis', 'Process and data modelling', 'System concept presentation'], null, null],
                    ['Database Technology', 'Relational data modelling, query languages, normalisation, transactions, and database implementation.', ['Entity-relationship modelling', 'SQL query practice', 'Normalisation and schema design'], 'PostgreSQL documentation', 'https://www.postgresql.org/docs/'],
                    ['Software Quality Assurance', 'Quality principles, testing strategies, review practices, and software process improvement.', ['Designing test cases', 'Reviewing software quality attributes', 'Preparing a lightweight test plan'], 'ISTQB glossary', 'https://glossary.istqb.org/'],
                    ['Introduction to Information Technology', 'A foundation in digital technology, computing infrastructure, data, and the role of IT in society.', ['Exploring computing and network concepts', 'Digital literacy and responsible technology use', 'Technology trend analysis'], null, null],
                ],
            ],
            [
                'Digital Technology & Society',
                'Examining how digital technologies shape organisations, public services, tourism, and everyday life.',
                [
                    ['Introduction to Smart City Global Convergence', 'Smart-city concepts, global digital convergence, and the integration of technology, policy, and urban life.', ['Analysing smart-city components', 'Comparing international approaches', 'Developing a local convergence scenario'], null, null],
                    ['Social Informatics and E-Government', 'The social dimensions of information systems and the design and governance of digital public services.', ['Mapping stakeholders in a public service', 'Assessing digital inclusion', 'Evaluating an e-government service'], null, null],
                    ['Information and Technology-Based Tourism', 'Digital platforms, information systems, and technology-enabled experiences in tourism destinations.', ['Auditing destination information', 'Designing a digital tourism concept', 'Considering sustainability and local impact'], 'UN Tourism', 'https://www.unwto.org/'],
                    ['Multimedia Information Management in Multiplatform Technology', 'Managing multimedia content across formats and platforms, with attention to access, quality, and user experience.', ['Planning a multimedia content structure', 'Evaluating cross-platform delivery', 'Accessibility and media quality review'], 'MDN Web Media', 'https://developer.mozilla.org/en-US/docs/Web/Media'],
                    ['21st Century Literacy', 'Digital, information, media, and data literacy for responsible participation in a connected society.', ['Source evaluation and information verification', 'Digital ethics and privacy scenarios', 'Communicating evidence for public audiences'], null, null],
                ],
            ],
        ];

        foreach ($groups as $groupIndex => [$name, $description, $courses]) {
            $group = TeachingGroup::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $description, 'sort' => $groupIndex + 1, 'is_visible' => true],
            );

            foreach ($courses as $courseIndex => [$title, $courseDescription, $exercises, $resourceLabel, $resourceUrl]) {
                Course::updateOrCreate(
                    ['teaching_group_id' => $group->id, 'title' => $title],
                    [
                        'description' => $courseDescription,
                        'exercises' => $exercises,
                        'materials' => 'Shared with enrolled students on the university learning platform.',
                        'resource_label' => $resourceLabel,
                        'resource_url' => $resourceUrl,
                        'sort' => $courseIndex + 1,
                        'is_visible' => true,
                    ],
                );
            }
        }

        $themes = [
            ['Artificial Intelligence', 'Machine learning, deep learning, intelligent recognition, and applied AI systems.'],
            ['Smart Systems', 'Intelligent monitoring, automation, decision support, and connected services.'],
            ['Computer Vision', 'Image classification, face and object recognition, and visual inspection.'],
            ['Decision Support Systems', 'Multi-criteria methods, fuzzy systems, optimisation, and recommendation.'],
            ['Technology Management', 'Technology adoption, innovation, digital transformation, and policy.'],
            ['Smart City', 'Urban digital services, smart mobility, and integrated city data.'],
            ['Internet of Things', 'Sensors, embedded systems, smart agriculture, and remote monitoring.'],
            ['Software Engineering', 'Requirements, design, quality assurance, and maintainable information systems.'],
        ];

        foreach ($themes as $i => [$title, $description]) {
            SupervisionTheme::updateOrCreate(
                ['title' => $title],
                ['description' => $description, 'sort' => $i + 1, 'is_visible' => true],
            );
        }
    }
}
