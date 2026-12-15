<?php

namespace App\Http\Controllers;

use App\Content\ContentCatalog;
use App\Content\ContentDocument;
use App\Content\HtmlDocument;
use Illuminate\Contracts\View\View;

class CaseStudyController extends Controller
{
    public function index(ContentCatalog $catalog): View
    {
        return view('case-studies.index', [
            'studies' => $catalog->caseStudies()->published(),
        ]);
    }

    public function show(ContentCatalog $catalog, string $slug): View
    {
        $study = $catalog->caseStudies()->findPublished($slug);

        if ($study === null) {
            abort(404);
        }

        $parts = HtmlDocument::split($study->html);
        $related = [];

        foreach ($study->meta['related'] as $relatedSlug) {
            $post = $catalog->blog()->findPublished($relatedSlug);

            if ($post instanceof ContentDocument) {
                $related[] = $post;
            }
        }

        return view('case-studies.show', [
            'study' => $study,
            'lead' => $parts['lead'],
            'sections' => $parts['sections'],
            'related' => $related,
        ]);
    }
}
