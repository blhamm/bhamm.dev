<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class LlmsTextController extends Controller
{
    /**
     * Serve llms.txt or llms-full.txt as markdown, the type AI agents expect, rather than the plain text a static file would get.
     */
    public function __invoke(string $file): Response
    {
        $path = public_path($file);

        abort_unless(File::isFile($path), 404);

        return response(File::get($path), 200, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
        ]);
    }
}
