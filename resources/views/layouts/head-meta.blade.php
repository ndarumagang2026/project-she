@php
    $pageMeta = config('page-meta.'.str_replace('.', '\.', '/'.trim(request()->path(), '/')));
    $metaTitle = $pageMeta['title'] ?? (($title ?? __('tps.sidebar.items.dashboard')).' | '.__('tps.app.title'));
    $metaDescription = $pageMeta['description'] ?? __('tps.app.description');
@endphp
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
