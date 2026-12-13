@props([
    'title' => 'Brandon Hamm | Senior Product Engineer',
    'description' => 'Brandon Hamm is a Senior Product Engineer building enterprise Laravel platforms: APIs, queues, observability, and the interfaces that tie them together.',
])

{{-- Everything a crawler or link preview reads: title, description, Open Graph, Twitter, and a schema.org Person
     that recruiting tools and search engines use to tell who this is and what he works on. --}}
@php
    $url = rtrim(config('app.url'), '/').'/';
    $image = $url.'images/og.png';
    $person = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => 'Brandon Hamm',
        'jobTitle' => 'Senior Product Engineer',
        'url' => $url,
        'image' => $image,
        'description' => $description,
        'knowsAbout' => ['PHP', 'Laravel', 'Livewire', 'TypeScript', 'Vue', 'React', 'Tailwind CSS', 'PostgreSQL', 'MySQL', 'Redis', 'REST API design', 'OAuth2', 'Event-driven architecture', 'Docker', 'Laravel Cloud', 'AWS', 'Google Cloud', 'Linux', 'DigitalOcean', 'Laravel Forge', 'Azure', 'Apple Developer Program', 'Terraform', 'CI/CD', 'Observability', 'OpenTelemetry', 'Design systems', 'Pest', 'PHPStan'],
        'hasOccupation' => [
            '@type' => 'Occupation',
            'name' => 'Senior Product Engineer',
            'occupationalCategory' => '15-1252.00 Software Developers',
            'description' => 'Full-stack product engineer leading enterprise Laravel platforms end to end, 18+ years building for the web.',
            'skills' => 'PHP, Laravel, TypeScript, Vue, React, PostgreSQL, Redis, Laravel Cloud, AWS, Google Cloud, Linux, DigitalOcean, Azure, Laravel Forge, Docker, Terraform, CI/CD, observability, API design, OAuth2, Apple Developer Program',
        ],
        'sameAs' => ['https://github.com/blhamm', 'https://www.linkedin.com/in/blhamm/'],
    ];
@endphp
@include('partials.head', ['title' => $title])
<meta name="description" content="{{ $description }}">
<meta name="author" content="Brandon Hamm">
<link rel="canonical" href="{{ $url }}">
<meta property="og:type" content="profile">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Brandon Hamm, Senior Product Engineer">
<meta property="profile:first_name" content="Brandon">
<meta property="profile:last_name" content="Hamm">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
<script type="application/ld+json">{!! json_encode($person, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
