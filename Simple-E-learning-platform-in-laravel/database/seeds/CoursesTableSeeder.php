<?php

use Illuminate\Database\Seeder;

class CoursesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('courses')->insert(
            [
                [
                    'title' => 'UNESCO Digital Pedagogy & Open Learning Systems',
                    'thumbnail' => 'images/sample.jpg',
                    'user_id' => 1,
                    'description' => "This curriculum establishes core foundational competencies in digital inclusive pedagogy aligned with United Nations SDG-4.\n\nModules include:\n1. Universal Learning Principles & Global Cognitive Equity\n2. Open Educational Resource (OER) Architecture\n3. Cross-Border Assessment & Micro-Credential Verification\n\nScholars will master strategies to design and distribute low-bandwidth, accessible curricula across underserved educational networks worldwide.",
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'title' => 'Climate Informatics & Planetary Ecological Stewardship',
                    'thumbnail' => 'images/climate.jpg',
                    'user_id' => 1,
                    'description' => "Explore the convergence of satellite Earth observation telemetry, environmental data analytics, and decentralized community resilience.\n\nCore Syllabus Outline:\n1. Global Climate Models and Remote Sensing Infrastructure\n2. Open Geospatial Telemetry & Data Processing in Python\n3. Community Adaptation and Disaster Risk Reduction Frameworks\n\nDesigned for environmental scientists, policy makers, and community researchers.",
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'title' => 'Ethical AI & Global Algorithmic Governance',
                    'thumbnail' => 'images/ai.jpg',
                    'user_id' => 1,
                    'description' => "Investigate international ethical guidelines for autonomous systems, algorithmic bias mitigation, and data sovereignty under UNESCO standards.\n\nKey Discussion Sections:\n1. The UNESCO Recommendation on the Ethics of Artificial Intelligence\n2. Transparency, Explainability, and Algorithmic Auditability\n3. Protecting Digital Human Rights across Generative Cognitive Models\n\nRequired study for technological architects and human rights advocates.",
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ]
        );
    }
}
