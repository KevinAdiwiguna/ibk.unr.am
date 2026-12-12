<?php

namespace App\Support;

use App\Models\Media;

class ReferenceMedia
{
    /**
     * @return array<int, array{path: string, title: string, alt: string, folder: string}>
     */
    public static function all(): array
    {
        $images = [
            ['logos/logo-unram-mark.png', 'University of Mataram crest', 'University of Mataram crest', 'logos'],
            ['logos/logo-unram.png', 'University of Mataram logo', 'University of Mataram', 'logos'],
            ['logos/google-scholar.svg', 'Google Scholar', 'Google Scholar', 'logos'],
            ['logos/scopus.svg', 'Scopus', 'Scopus', 'logos'],
            ['logos/orcid.svg', 'ORCID', 'ORCID', 'logos'],
            ['logos/researchgate.svg', 'ResearchGate', 'ResearchGate', 'logos'],
            ['profile/Ida-Bagus-Widiartha.webp', 'Ida Bagus Ketut Widiartha portrait', 'Ida Bagus Ketut Widiartha standing outdoors in falling snow', 'profile'],
            ['profile/hero-b.jpg', 'Ida Bagus Ketut Widiartha portrait', 'Warm monochrome portrait of Ida Bagus Ketut Widiartha', 'profile'],
            ['profile/Ida-Bagus-Widiartha-warm.webp', 'Ida Bagus Ketut Widiartha portrait', 'Warm-toned portrait of Ida Bagus Ketut Widiartha', 'profile'],
            ['research/ai-vision.svg', 'Artificial intelligence and computer vision', 'Illustration of artificial intelligence and computer vision', 'research'],
            ['research/smart-city.svg', 'Smart city and digital convergence', 'Illustration of a connected city skyline', 'research'],
            ['research/technology-management.svg', 'Technology management and innovation', 'Illustration of a rising chart connected to a network of nodes', 'research'],
            ['research/iot.svg', 'Smart systems and Internet of Things', 'Illustration of a sensor chip, radio waves, and a connected landscape', 'research'],
            ['research/decision-support.svg', 'Decision support and optimization', 'Illustration of a decision tree with a central check mark', 'research'],
            ['research/information-systems.svg', 'Information systems and IT governance', 'Illustration of a dashboard window connected to a database', 'research'],
            ['activities/community-digitalization.svg', 'Community business digitalisation', 'Illustration of a local shop connected to a mobile digital platform', 'activities'],
            ['activities/smart-irrigation.svg', 'IoT-based smart irrigation', 'Illustration of an IoT-controlled drip irrigation system', 'activities'],
            ['activities/international.svg', 'International academic collaboration', 'Illustration of international academic collaboration', 'activities'],
            ['gallery/conference.svg', 'Conference presentation', 'Illustration of a conference presentation', 'gallery'],
            ['gallery/teaching.svg', 'Teaching session', 'Illustration of a teaching session', 'gallery'],
        ];

        return array_map(fn (array $item): array => [
            'path' => 'assets/images/'.$item[0],
            'title' => $item[1],
            'alt' => $item[2],
            'folder' => $item[3],
        ], $images);
    }

    public static function media(string $relative): ?Media
    {
        return Media::query()
            ->where('disk', 'assets')
            ->where('path', 'assets/images/'.$relative)
            ->first();
    }

    public static function id(string $relative): ?int
    {
        return static::media($relative)?->id;
    }

    public static function og(): ?Media
    {
        return Media::query()->where('disk', 'assets')->where('path', 'assets/og/academic-card.png')->first();
    }
}
