<?php

namespace Database\Seeders;

use App\Models\Award;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Membership;
use Illuminate\Database\Seeder;

class CvSeeder extends Seeder
{
    public function run(): void
    {
        $educations = [
            ['Seoul National University, South Korea', 'Doctor of Philosophy (Ph.D.)', 'Technology Management, Economics, and Policy. Integrated Major: Smart City Digital Convergence', 2019, 2022, false],
            ['Universitas Gadjah Mada, Indonesia', "Master's Degree", 'Information Technology', 1998, 2000, false],
            ['Universitas Udayana, Indonesia', "Bachelor's Degree", 'Electrical Engineering', 1989, 1996, false],
        ];

        foreach ($educations as $i => [$institution, $degree, $field, $start, $end, $current]) {
            Education::updateOrCreate(
                ['institution' => $institution, 'degree' => $degree],
                ['field' => $field, 'start_year' => $start, 'end_year' => $end, 'is_current' => $current, 'sort' => $i + 1, 'is_visible' => true],
            );
        }

        $experiences = [
            ['University of Mataram', 'Secretary, Center of Information Technology and Communication (UPA TIK)', '2024', '2028', false],
            ['S-Cube Center', 'Secretary Manager', '2022', 'Present', true],
            ['Department of Informatics Engineering, University of Mataram', 'Lecturer', '2019', 'Present', true],
            ['Department of Informatics Engineering, University of Mataram', 'Head, Information System Laboratory', '2023', '2024', false],
            ['Cyber-Perseus, South Korea', 'Industry Internship', '2020', null, false],
            ['University of Mataram', 'Head, Informatics Engineering Department', '2012', '2017', false],
            ['West Nusa Tenggara', 'Regional Head, Indonesian ICT Volunteers', '2012', '2018', false],
            ['Faculty of Engineering, University of Mataram', 'Faculty Senate Member', '2012', '2017', false],
        ];

        foreach ($experiences as $i => [$organization, $role, $start, $end, $current]) {
            Experience::updateOrCreate(
                ['organization' => $organization, 'role' => $role, 'start_label' => $start],
                ['end_label' => $end, 'is_current' => $current, 'sort' => $i + 1, 'is_visible' => true],
            );
        }

        $memberships = [
            ['Indonesian ICT Volunteers', 'Member', '2012'],
            ['APTIKOM', 'Member', '2015'],
        ];

        foreach ($memberships as $i => [$name, $role, $since]) {
            Membership::updateOrCreate(
                ['name' => $name],
                ['role' => $role, 'since' => $since, 'sort' => $i + 1, 'is_visible' => true],
            );
        }

        $awards = [
            [2024, 'Second Best Presenter', 'Pepadu National Seminar, University of Mataram', null],
            [2021, 'Best Presentation Award', 'ICEAS 2021', null],
            [2016, 'Microsoft Technology Associate (MTA) certification', null, 'Historical certification — not presented as currently active.'],
            [2006, 'Appropriate Technology Award', 'Governor of West Nusa Tenggara', null],
            [2006, 'Cisco Certified Network Associate (CCNA) certification', null, 'Historical certification — not presented as currently active.'],
        ];

        foreach ($awards as $i => [$year, $title, $issuer, $description]) {
            Award::updateOrCreate(
                ['title' => $title, 'year' => $year],
                ['issuer' => $issuer, 'description' => $description, 'sort' => $i + 1, 'is_visible' => true],
            );
        }
    }
}
