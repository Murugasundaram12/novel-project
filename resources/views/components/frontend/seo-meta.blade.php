@props([
    'title' => 'Tamil Novels Hub',
    'description' => 'Read Tamil and English novels, serial stories, and competition entries online.',
    'canonical' => url()->current(),
    'type' => 'website',
    'image' => asset('assets/covers/en_mogath_theeye.svg'),
])
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags((string) $description), 160) }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:site_name" content="Tamil Novels Hub">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit(strip_tags((string) $description), 160) }}">
<meta name="twitter:image" content="{{ $image }}">
