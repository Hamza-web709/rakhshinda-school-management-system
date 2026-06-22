@extends('layouts.public')

@section('title', 'Gallery | Rakhshinda Group of School')

@section('content')

@php
    $galleryRoot = public_path('assets/images/gallery');
    $preferredFolders = [
        'children-day',
        'exhibition-day',
        'final-functions',
        'indepandance-day',
        'independance-day',
        'milad-un-nabi',
        'picnic-day',
        'prize-distribuition-ceremony',
        'prize-distribution-ceremony',
        'sports-day',
    ];

    $categoryLabels = [
        'children-day' => 'Children Day',
        'exhibition-day' => 'Exhibition Day',
        'final-functions' => 'Final Functions',
        'indepandance-day' => 'Independence Day',
        'independance-day' => 'Independence Day',
        'milad-un-nabi' => 'Milad-un-Nabi',
        'picnic-day' => 'Picnic Day',
        'prize-distribuition-ceremony' => 'Prize Distribution',
        'prize-distribution-ceremony' => 'Prize Distribution',
        'sports-day' => 'Sports Day',
    ];

    $categoryIcons = [
        'children-day' => 'bi-balloon-heart',
        'exhibition-day' => 'bi-palette',
        'final-functions' => 'bi-stars',
        'indepandance-day' => 'bi-flag',
        'independance-day' => 'bi-flag',
        'milad-un-nabi' => 'bi-moon-stars',
        'picnic-day' => 'bi-tree',
        'prize-distribuition-ceremony' => 'bi-trophy',
        'prize-distribution-ceremony' => 'bi-trophy',
        'sports-day' => 'bi-dribbble',
    ];

    $folderPaths = is_dir($galleryRoot) ? glob($galleryRoot . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR) : [];
    $foundFolders = [];

    foreach ($folderPaths ?: [] as $folderPath) {
        $foundFolders[] = basename($folderPath);
    }

    $orderedFolders = [];

    foreach ($preferredFolders as $folder) {
        if (in_array($folder, $foundFolders, true) && !in_array($folder, $orderedFolders, true)) {
            $orderedFolders[] = $folder;
        }
    }

    foreach ($foundFolders as $folder) {
        if (!in_array($folder, $orderedFolders, true)) {
            $orderedFolders[] = $folder;
        }
    }

    $galleryCategories = [];
    $galleryImages = [];
    $imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'JPG', 'JPEG', 'PNG', 'WEBP', 'AVIF'];

    foreach ($orderedFolders as $folder) {
        $folderPath = $galleryRoot . DIRECTORY_SEPARATOR . $folder;

        if (!is_dir($folderPath)) {
            continue;
        }

        $files = [];

        foreach ($imageExtensions as $extension) {
            $files = array_merge($files, glob($folderPath . DIRECTORY_SEPARATOR . '*.' . $extension) ?: []);
        }

        usort($files, static function ($left, $right) {
            return strnatcasecmp(basename($left), basename($right));
        });

        if (empty($files)) {
            continue;
        }

        $label = $categoryLabels[$folder] ?? ucwords(str_replace(['-', '_'], ' ', $folder));
        $icon = $categoryIcons[$folder] ?? 'bi-images';
        $categoryImages = [];

        foreach ($files as $index => $filePath) {
            $size = @getimagesize($filePath) ?: [206, 206];
            $image = [
                'src' => 'assets/images/gallery/' . $folder . '/' . basename($filePath),
                'category' => $folder,
                'category_label' => $label,
                'icon' => $icon,
                'alt' => $label . ' photo ' . ($index + 1),
                'width' => $size[0] ?? 206,
                'height' => $size[1] ?? 206,
            ];

            $categoryImages[] = $image;
            $galleryImages[] = $image;
        }

        $galleryCategories[] = [
            'slug' => $folder,
            'label' => $label,
            'icon' => $icon,
            'count' => count($categoryImages),
        ];
    }

    $totalImages = count($galleryImages);
    $featuredImage = $galleryImages[0] ?? [
        'src' => 'assets/images/rps-building.webp',
        'category' => 'campus',
        'category_label' => 'School Gallery',
        'icon' => 'bi-images',
        'alt' => 'Rakhshinda school gallery',
        'width' => 382,
        'height' => 510,
    ];
@endphp

<section class="rps-gallery-page gallery-page-header">
    <div class="container">
        <div class="rps-gallery-shell" data-aos="fade-up">
            <div class="rps-gallery-heading">
                <span class="rgs-kicker">
                    <i class="bi bi-images"></i>
                    School Gallery
                </span>
                <h1>School Visual Diary</h1>
                <p>
                    See the school world through our lens: celebrations, activities,
                    performances and campus life in photos.
                </p>
            </div>

            @if($totalImages)
                <div class="rps-gallery-filters" role="toolbar" aria-label="Filter gallery categories">
                    <button class="rps-gallery-filter is-active" type="button" data-gallery-filter="all" aria-pressed="true">
                        <i class="bi bi-grid-3x3-gap"></i>
                        <span>All</span>
                        <em>{{ $totalImages }}</em>
                    </button>

                    @foreach($galleryCategories as $category)
                        <button class="rps-gallery-filter" type="button" data-gallery-filter="{{ $category['slug'] }}" aria-pressed="false">
                            <i class="bi {{ $category['icon'] }}"></i>
                            <span>{{ $category['label'] }}</span>
                            <em>{{ $category['count'] }}</em>
                        </button>
                    @endforeach
                </div>

                <div class="rps-gallery-panel" data-rps-gallery>
                    <div class="rps-gallery-viewport" data-gallery-viewport>
                        <div class="rps-gallery-track" data-gallery-track>
                            @foreach($galleryImages as $index => $image)
                                <button
                                    class="rps-gallery-slide {{ $index === 0 ? 'is-active' : '' }}"
                                    type="button"
                                    data-gallery-slide
                                    data-gallery-index="{{ $index }}"
                                    data-category="{{ $image['category'] }}"
                                    data-title="{{ $image['category_label'] }}"
                                    data-caption="{{ $image['alt'] }}"
                                    aria-label="Open {{ $image['alt'] }}"
                                >
                                    <span class="rps-gallery-slide-frame">
                                        <img
                                            src="{{ asset($image['src']) }}"
                                            alt="{{ $image['alt'] }}"
                                            width="{{ $image['width'] }}"
                                            height="{{ $image['height'] }}"
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </span>

                                    <span class="rps-gallery-slide-label">
                                        <i class="bi {{ $image['icon'] }}"></i>
                                        {{ $image['category_label'] }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="rps-gallery-controls" aria-label="Gallery controls">
                        <button type="button" data-gallery-prev aria-label="Previous gallery image">
                            <i class="bi bi-arrow-left"></i>
                        </button>

                        <button type="button" data-gallery-next aria-label="Next gallery image">
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>

                    <div class="rps-gallery-status visually-hidden" aria-live="polite">
                        <span data-gallery-eyebrow>All Moments</span>
                        <strong data-gallery-title>{{ $featuredImage['category_label'] }}</strong>
                        <span data-gallery-status>Showing {{ $totalImages }} photos</span>
                        <div class="rps-gallery-progress" aria-hidden="true">
                            <span data-gallery-progress></span>
                        </div>
                    </div>
                </div>

                <div class="rps-gallery-lightbox" data-gallery-lightbox role="dialog" aria-modal="true" aria-hidden="true" aria-label="Gallery image preview">
                    <button class="rps-lightbox-btn rps-lightbox-close" type="button" data-lightbox-close aria-label="Close image preview">
                        <i class="bi bi-x-lg"></i>
                    </button>

                    <button class="rps-lightbox-btn rps-lightbox-prev" type="button" data-lightbox-prev aria-label="Previous image">
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <figure class="rps-lightbox-figure">
                        <img src="{{ asset($featuredImage['src']) }}" alt="{{ $featuredImage['alt'] }}" width="{{ $featuredImage['width'] }}" height="{{ $featuredImage['height'] }}" data-lightbox-image decoding="async">
                        <figcaption data-lightbox-caption>{{ $featuredImage['alt'] }}</figcaption>
                    </figure>

                    <button class="rps-lightbox-btn rps-lightbox-next" type="button" data-lightbox-next aria-label="Next image">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            @else
                <div class="rps-gallery-empty">
                    <i class="bi bi-images"></i>
                    <h2>Gallery images will appear here soon.</h2>
                    <p>Please add image folders inside <span>public/assets/images/gallery</span>.</p>
                </div>
            @endif
        </div>
    </div>
</section>

@endsection

@push('styles')
<link href="{{ asset('assets/css/gallery-mobile-carousel.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('assets/js/gallery-mobile-carousel.js') }}"></script>
@endpush
