<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\CommunityProject;
use App\Models\Course;
use App\Models\Education;
use App\Models\Experience;
use App\Models\GalleryItem;
use App\Models\IntellectualProperty;
use App\Models\InternationalActivity;
use App\Models\Media;
use App\Models\Membership;
use App\Models\Page;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResearchArea;
use App\Models\Setting;
use App\Models\SocialLink;
use App\Models\SupervisionTheme;
use App\Models\TeachingGroup;
use App\Support\SiteData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

class PageController extends Controller
{
    public function home(): View
    {
        $page = $this->page('home');

        $heroMain = $this->mediaSetting('home.hero_main_media_id');
        $heroSecondary = $this->mediaSetting('home.hero_secondary_media_id');
        $heroTertiary = $this->mediaSetting('home.hero_tertiary_media_id');

        return $this->render($page, [
            'areas' => ResearchArea::query()->visible()->featured()->orderBy('sort')->limit(6)->get(),
            'projects' => Project::query()->published()->with(['thumbnail', 'researchAreas'])->orderBy('sort')->limit(6)->get(),
            'publications' => Publication::query()->published()->with('researchArea')->orderByDesc('year')->orderBy('sort')->limit(4)->get(),
            'teachingGroups' => TeachingGroup::query()->visible()->with(['courses' => fn ($query) => $query->where('is_visible', true)])->orderBy('sort')->get(),
            'communityProjects' => CommunityProject::query()->published()->with('thumbnail')->orderBy('sort')->limit(2)->get(),
            'internationalActivities' => InternationalActivity::query()->visible()->orderBy('sort')->limit(2)->get(),
            'socialLinks' => SocialLink::query()->visible()->with('icon')->get(),
            'heroMain' => $heroMain,
            'heroSecondary' => $heroSecondary,
            'heroTertiary' => $heroTertiary,
            'heroNoteTitle' => Setting::get('home.hero_note_title'),
            'heroNoteSubtitle' => Setting::get('home.hero_note_subtitle'),
            'heroMetaLocation' => Setting::get('home.hero_meta_location'),
            'heroMetaDegree' => Setting::get('home.hero_meta_degree'),
            'stats' => [
                'gs' => Setting::get('stats.gs_h_index', '10'),
                'scopus' => Setting::get('stats.scopus_h_index', '5'),
                'ip' => Setting::get('stats.ip_records', '7'),
                'granted' => Setting::get('stats.ip_granted', '6'),
            ],
        ]);
    }

    public function about(): View
    {
        return $this->render($this->page('about'), [
            'educations' => Education::query()->visible()->orderBy('sort')->get(),
            'experiences' => Experience::query()->visible()->orderBy('sort')->get(),
            'memberships' => Membership::query()->visible()->orderBy('sort')->get(),
            'awards' => Award::query()->visible()->orderBy('sort')->get(),
            'socialLinks' => SocialLink::query()->visible()->with('icon')->get(),
        ]);
    }

    public function research(): View
    {
        return $this->render($this->page('research'), [
            'featuredAreas' => ResearchArea::query()->visible()->featured()->orderBy('sort')->get(),
            'allAreas' => ResearchArea::query()->visible()->orderBy('sort')->get(),
            'projects' => Project::query()->published()->with(['thumbnail', 'researchAreas'])->orderBy('sort')->get(),
            'intellectualProperties' => IntellectualProperty::query()->published()->orderBy('sort')->get(),
        ]);
    }

    public function publications(): View
    {
        return $this->render($this->page('publications'), [
            'publications' => Publication::query()->published()->with('researchArea')->orderByDesc('year')->orderBy('sort')->get(),
            'areas' => ResearchArea::query()->visible()->orderBy('sort')->get(),
            'socialLinks' => SocialLink::query()->visible()->with('icon')->get(),
        ]);
    }

    public function teaching(): View
    {
        return $this->render($this->page('teaching'), [
            'groups' => TeachingGroup::query()->visible()->with(['courses' => fn ($query) => $query->where('is_visible', true)->orderBy('sort')])->orderBy('sort')->get(),
            'supervisionThemes' => SupervisionTheme::query()->visible()->orderBy('sort')->get(),
            'courseCount' => Course::query()->visible()->count(),
        ]);
    }

    public function community(): View
    {
        return $this->render($this->page('community'), [
            'projects' => CommunityProject::query()->published()->with('thumbnail')->orderBy('sort')->get(),
            'focusSections' => $this->page('community')->sections()
                ->where('key', 'like', 'focus_%')
                ->where('is_visible', true)
                ->get(),
        ]);
    }

    public function international(): View
    {
        return $this->render($this->page('international'), [
            'activities' => InternationalActivity::query()->visible()->orderBy('sort')->get(),
            'galleryItems' => GalleryItem::query()->visible()->with('media')->orderBy('sort')->limit(4)->get(),
        ]);
    }

    public function gallery(): View
    {
        $items = GalleryItem::query()->visible()->with('media')->orderBy('sort')->get();

        return $this->render($this->page('gallery'), [
            'items' => $items,
            'categories' => $items->pluck('category')->unique()->values(),
        ]);
    }

    public function contact(): View
    {
        return $this->render($this->page('contact'), [
            'socialLinks' => SocialLink::query()->visible()->with('icon')->get(),
            'mapUrl' => 'https://www.google.com/maps/search/?api=1&query='.urlencode(Profile::current()->address ?: 'University of Mataram Jl. Majapahit No. 62 Mataram'),
        ]);
    }

    public function custom(Page $page): View|RedirectResponse
    {
        abort_unless($page->is_published, 404);

        if ($page->is_core) {
            $route = $page->template;

            if ($route !== 'home' && Route::has($route)) {
                return redirect()->route($route);
            }
        }

        return $this->render($page);
    }

    private function page(string $template): Page
    {
        return Page::query()->published()->where('template', $template)->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function render(Page $page, array $data = []): View
    {
        $page->loadMissing(['sections', 'ogImage']);

        $data = array_merge(SiteData::all(), ['page' => $page], $data);

        return match ($page->template) {
            'home' => view('pages.home', $data),
            'about' => view('pages.about', $data),
            'research' => view('pages.research', $data),
            'publications' => view('pages.publications', $data),
            'teaching' => view('pages.teaching', $data),
            'community' => view('pages.community', $data),
            'international' => view('pages.international', $data),
            'gallery' => view('pages.gallery', $data),
            'contact' => view('pages.contact', $data),
            default => view('pages.standard', $data),
        };
    }

    private function mediaSetting(string $key): ?Media
    {
        $id = Setting::get($key);

        return $id ? Media::query()->whereKey($id)->first() : null;
    }
}
