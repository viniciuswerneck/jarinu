<?php

namespace App\Http\Controllers;

use App\Enums\BusinessStatus;
use App\Models\BusinessPost;
use App\Models\Classified;
use App\Models\Event;
use Illuminate\Http\Response;

class RssFeedController extends Controller
{
    public function __invoke(): Response
    {
        $items = collect();

        Event::query()
            ->published()
            ->upcoming()
            ->with('category')
            ->orderBy('starts_at')
            ->limit(30)
            ->get()
            ->each(function (Event $event) use ($items): void {
                $items->push([
                    'title' => $event->title,
                    'link' => route('events.show', $event),
                    'guid' => route('events.show', $event),
                    'description' => $event->description,
                    'pubDate' => $event->updated_at ?? $event->starts_at,
                    'category' => $event->category?->name ?? 'Agenda',
                ]);
            });

        Classified::query()
            ->visible()
            ->with('category')
            ->latest('published_at')
            ->limit(30)
            ->get()
            ->each(function (Classified $classified) use ($items): void {
                $items->push([
                    'title' => $classified->title.' — '.$classified->formattedPrice(),
                    'link' => route('classifieds.show', $classified),
                    'guid' => route('classifieds.show', $classified),
                    'description' => $classified->description,
                    'pubDate' => $classified->published_at ?? $classified->updated_at,
                    'category' => $classified->category?->name ?? 'Classificados',
                ]);
            });

        BusinessPost::query()
            ->published()
            ->whereHas('business', fn ($query) => $query->where('status', BusinessStatus::PUBLISHED))
            ->with('business')
            ->latest('published_at')
            ->limit(30)
            ->get()
            ->each(function (BusinessPost $post) use ($items): void {
                $items->push([
                    'title' => $post->title.' — '.$post->business->name,
                    'link' => route('guide.show', $post->business),
                    'guid' => route('guide.show', $post->business).'#post-'.$post->id,
                    'description' => $post->body,
                    'pubDate' => $post->published_at ?? $post->updated_at,
                    'category' => $post->type->label(),
                ]);
            });

        $items = $items
            ->sortByDesc(fn (array $item) => $item['pubDate']?->getTimestamp() ?? 0)
            ->take(50)
            ->values();

        $lastBuildDate = ($items->first()['pubDate'] ?? now())->toRfc2822String();
        $siteName = config('app.name', 'Tem em Jarinu');
        $siteUrl = route('home');
        $feedUrl = route('feed');

        $escape = fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">'."\n";
        $xml .= "  <channel>\n";
        $xml .= '    <title>'.$escape($siteName)."</title>\n";
        $xml .= '    <link>'.$escape($siteUrl)."</link>\n";
        $xml .= '    <description>'.$escape('Novidades de Jarinu: agenda, classificados e comércios.')."</description>\n";
        $xml .= '    <language>pt-BR</language>'."\n";
        $xml .= '    <lastBuildDate>'.$lastBuildDate."</lastBuildDate>\n";
        $xml .= '    <atom:link href="'.$escape($feedUrl).'" rel="self" type="application/rss+xml" />'."\n";

        foreach ($items as $item) {
            $xml .= "    <item>\n";
            $xml .= '      <title>'.$escape($item['title'])."</title>\n";
            $xml .= '      <link>'.$escape($item['link'])."</link>\n";
            $xml .= '      <guid isPermaLink="false">'.$escape($item['guid'])."</guid>\n";
            $xml .= '      <description>'.$escape($item['description'])."</description>\n";
            if ($item['pubDate']) {
                $xml .= '      <pubDate>'.$item['pubDate']->toRfc2822String()."</pubDate>\n";
            }
            if (! empty($item['category'])) {
                $xml .= '      <category>'.$escape($item['category'])."</category>\n";
            }
            $xml .= "    </item>\n";
        }

        $xml .= "  </channel>\n";
        $xml .= '</rss>';

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }
}
