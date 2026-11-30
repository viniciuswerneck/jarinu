<?php

namespace App\Http\Controllers;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Classified;
use App\Models\Event;
use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [];

        $add = function (string $loc, ?\DateTimeInterface $lastmod = null) use (&$urls): void {
            $urls[] = [
                'loc' => $loc,
                'lastmod' => $lastmod?->format(DATE_ATOM),
            ];
        };

        $add(route('home'));

        $add(route('guide.index'), Business::query()->where('status', BusinessStatus::PUBLISHED)->latest('updated_at')->value('updated_at'));
        $add(route('events.index'), Event::query()->published()->latest('updated_at')->value('updated_at'));
        $add(route('classifieds.index'), Classified::query()->visible()->latest('updated_at')->value('updated_at'));
        $add(route('history.index'), Page::query()->published()->section(Page::SECTION_HISTORY)->latest('updated_at')->value('updated_at'));
        $add(route('tourism.index'), Page::query()->published()->section(Page::SECTION_TOURISM)->latest('updated_at')->value('updated_at'));

        Page::query()
            ->published()
            ->orderBy('section')
            ->orderBy('position')
            ->get(['section', 'slug', 'updated_at'])
            ->each(fn (Page $page) => $add($page->url(), $page->updated_at));

        Business::query()
            ->where('status', BusinessStatus::PUBLISHED)
            ->orderBy('id')
            ->get(['slug', 'updated_at'])
            ->each(fn (Business $business) => $add(route('guide.show', $business), $business->updated_at));

        Event::query()
            ->published()
            ->orderByDesc('starts_at')
            ->get(['slug', 'updated_at'])
            ->each(fn (Event $event) => $add(route('events.show', $event), $event->updated_at));

        Classified::query()
            ->visible()
            ->orderByDesc('published_at')
            ->get(['slug', 'updated_at'])
            ->each(fn (Classified $classified) => $add(route('classifieds.show', $classified), $classified->updated_at));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.htmlspecialchars($url['loc'], ENT_XML1)."</loc>\n";
            if ($url['lastmod']) {
                $xml .= '    <lastmod>'.$url['lastmod']."</lastmod>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
