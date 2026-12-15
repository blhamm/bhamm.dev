<?php

namespace App\Http\Controllers;

use App\Content\ContentCatalog;
use App\Content\ContentDocument;
use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
    public function index(ContentCatalog $catalog): View
    {
        return view('blog.index', [
            'posts' => $catalog->blog()->published(),
        ]);
    }

    public function show(ContentCatalog $catalog, string $slug): View
    {
        $blog = $catalog->blog();
        $post = $blog->findPublished($slug);

        if ($post === null) {
            abort(404);
        }

        $others = array_values(array_filter(
            $blog->published(),
            fn (ContentDocument $document): bool => $document->slug !== $post->slug,
        ));

        return view('blog.show', [
            'post' => $post,
            'others' => $others,
        ]);
    }
}
