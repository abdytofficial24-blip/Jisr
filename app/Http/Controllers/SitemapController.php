<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

        $urls[] = $this->url(url('/'), now());
        $urls[] = $this->url(route('jobs.index'), now());
        $urls[] = $this->url(route('privacy'), now());
        $urls[] = $this->url(route('contact'), now());

        $jobs = Job::query()
            ->where('is_active', true)
            ->latest('updated_at')
            ->get(['id', 'updated_at']);

        foreach ($jobs as $job) {
            $urls[] = $this->url(route('jobs.show', $job), $job->updated_at ?? now());
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        $xml .= implode("\n", $urls)."\n";
        $xml .= "</urlset>\n";

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function url(string $loc, \DateTimeInterface $lastmod): string
    {
        return '  <url>'
            .'<loc>'.e($loc).'</loc>'
            .'<lastmod>'.$lastmod->format('Y-m-d').'</lastmod>'
            .'</url>';
    }
}

