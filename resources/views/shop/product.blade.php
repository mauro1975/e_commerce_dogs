@extends('layouts.app')

@section('title', $product->name . ' – .rosmarino')
@section('meta_description', $product->description ? Str::limit(strip_tags($product->description), 155) : $product->name . ' – premium dog accessories.')

@section('head')
<style>
/* â”€â”€ Product page layout â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pdp-wrap {
    display: grid;
    grid-template-columns: 1fr 420px;
    gap: 0 56px;
    max-width: 1320px;
    margin: 0 auto;
    padding: 40px 24px 72px;
    align-items: start;
    overflow-x: clip;
}

/* â”€â”€ Desktop image grid â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pdp-media-col {
    min-width: 0;
    overflow: hidden;
    scrollbar-width: none;
}
.pdp-media-col::-webkit-scrollbar { display: none; width: 0; height: 0; }
.pdp-media-caption {
    margin-top: 8px;
    padding-top: 12px;
    border-top: 1px solid #eee;
}
.pdp-media-caption-title {
    font-family: var(--font-serif);
    font-size: clamp(20px, 2.4vw, 26px);
    font-weight: 400;
    line-height: 1.25;
    margin: 0 0 4px;
    color: var(--black);
}
.pdp-media-caption-color {
    font-family: var(--font-serif);
    font-size: clamp(15px, 1.75vw, 18px);
    font-weight: 400;
    line-height: 1.3;
    margin: 0 0 16px;
    color: #555;
}
.pdp-media-caption-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px 24px;
    align-items: stretch;
}
.pdp-media-caption-copy {
    min-width: 0;
    padding: 16px 18px;
    border: 1px solid #eee;
    border-radius: 12px;
    background: #fff;
}
.pdp-media-caption-kicker {
    margin: 0 0 10px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.1px;
    text-transform: uppercase;
    color: #888;
}
.pdp-leather-care-link {
    display: inline-block;
    margin-top: 14px;
    border: none;
    background: transparent;
    color: var(--green-dark);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    text-decoration: underline;
    text-underline-offset: 3px;
    cursor: pointer;
    padding: 0;
    font-family: var(--font-sans);
}
.pdp-leather-care-link:hover { color: var(--black); }
.pdp-leather-care-dialog { max-width: 560px; max-height: 90vh; overflow-y: auto; }
.pdp-leather-care-body { font-size: 14px; line-height: 1.65; color: #444; }
.pdp-leather-care-body .pdp-size-guide-intro,
.pdp-leather-care-text {
    text-align: justify;
    text-align-last: left;
}
.pdp-leather-care-heading {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--black);
    margin: 20px 0 6px;
}
.pdp-leather-care-text { margin: 0 0 4px; }

.pdp-media-caption-desc {
    font-size: 14px;
    line-height: 1.7;
    color: #444;
    margin: 0;
    white-space: pre-line;
    text-align: justify;
    text-align-last: left;
}
.pdp-option-label-main {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.pdp-size-guide-open {
    flex-shrink: 0;
    border: none;
    background: transparent;
    color: var(--green-dark);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    text-decoration: underline;
    text-underline-offset: 3px;
    cursor: pointer;
    padding: 2px 0;
    font-family: var(--font-sans);
}
.pdp-size-guide-open:hover { color: var(--black); }
.pdp-size-guide-size-note {
    display: block;
    font-family: var(--font-sans);
    font-size: 10px;
    font-weight: 500;
    color: #888;
    margin-top: 2px;
    letter-spacing: 0;
    text-transform: none;
}
.pdp-size-guide-intro {
    margin: -8px 0 18px;
    font-size: 13px;
    line-height: 1.65;
    color: #666;
    max-width: 52em;
}
.pdp-size-guide-size { white-space: nowrap; }
.pdp-size-guide-modal {
    position: fixed;
    inset: 0;
    z-index: 1200;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px 16px;
}
.pdp-size-guide-modal.is-open { display: flex; }
.pdp-size-guide-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.52);
}
.pdp-size-guide-dialog {
    position: relative;
    width: min(920px, 100%);
    max-height: min(90vh, 720px);
    overflow: auto;
    background: #fff;
    border-radius: 12px;
    padding: 28px 24px 24px;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.2);
}
.pdp-size-guide-close {
    position: absolute;
    top: 12px;
    right: 14px;
    border: none;
    background: none;
    font-size: 28px;
    line-height: 1;
    color: #888;
    cursor: pointer;
    padding: 4px 8px;
}
.pdp-size-guide-close:hover { color: var(--black); }
.pdp-size-guide-title {
    margin: 0 0 20px;
    font-family: var(--font-serif);
    font-size: clamp(22px, 3vw, 28px);
    font-weight: 400;
    color: var(--black);
}
.pdp-size-guide-body { display: flex; flex-direction: column; gap: 20px; }
.pdp-size-guide-dog-figure {
    position: relative;
    width: 100%;
    max-width: 400px;
    margin: 0 auto 8px;
}
.pdp-size-guide-dog-img {
    width: 100%;
    height: auto;
    display: block;
}
.pdp-size-guide-dog-overlay {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}
.pdp-size-guide-table-wrap { overflow-x: auto; }
.pdp-size-guide-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    font-family: var(--font-sans);
}
.pdp-size-guide-table th,
.pdp-size-guide-table td {
    padding: 10px 12px;
    text-align: left;
    border-bottom: 1px solid #ececec;
    vertical-align: top;
}
.pdp-size-guide-table th {
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.55px;
    color: #666;
    background: #f6f8f7;
    font-weight: 700;
    white-space: nowrap;
}
.pdp-size-guide-size { font-weight: 700; color: var(--black); }
.pdp-media-desktop {
    display: flex;
    flex-direction: column;
    gap: 8px;
    width: 100%;
    max-width: 50%;
    background: #fff;
}
.pdp-media-hero,
.pdp-media-item {
    position: relative;
    overflow: hidden;
    background: #fff;
    line-height: 0;
    font-size: 0;
    isolation: isolate;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px 4px;
    box-sizing: border-box;
}
.pdp-media-hero img,
.pdp-media-item img {
    width: auto;
    height: auto;
    max-width: 100%;
    max-height: min(58vh, 540px);
    object-fit: contain;
    object-position: center top;
    display: block;
    flex: 0 0 auto;
    border: 0;
    outline: none;
    opacity: 1;
    transition: opacity 0.2s ease;
    transform: translateZ(0);
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
}
.pdp-media-item img.pdp-img-pending { opacity: 0; }
.pdp-carousel-slide img.pdp-img-pending { opacity: 0; }
.pdp-carousel-slide img { transition: opacity 0.2s ease; }

/* â”€â”€ Mobile carousel â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pdp-media-mobile { display: none; }
.pdp-carousel-track { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; gap: 8px; scrollbar-width: none; }
.pdp-carousel-track::-webkit-scrollbar { display: none; }
.pdp-carousel-slide {
    flex: 0 0 100%;
    scroll-snap-align: start;
    overflow: hidden;
    background: #fff;
    line-height: 0;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: 0 8px 8px;
    box-sizing: border-box;
    min-height: 0;
}
.pdp-carousel-slide img {
    width: auto;
    height: auto;
    max-width: 100%;
    max-height: min(58vh, 520px);
    object-fit: contain;
    object-position: center top;
    display: block;
    flex: 0 0 auto;
}
.pdp-thumbs-strip { display: flex; gap: 6px; margin-top: 8px; overflow-x: auto; scrollbar-width: none; padding-bottom: 2px; }
.pdp-thumbs-strip::-webkit-scrollbar { display: none; }
.pdp-thumbs-strip--desktop { margin-top: 4px; }
.pdp-thumbs-strip--desktop .pdp-thumb { flex: 0 0 72px; height: 72px; }
.pdp-thumb {
    flex: 0 0 60px;
    height: 60px;
    padding: 0;
    border-radius: 4px;
    overflow: hidden;
    border: 2px solid transparent;
    cursor: pointer;
    transition: border-color .2s;
    background: #fff;
    appearance: none;
    font: inherit;
}
.pdp-thumb img { width: 100%; height: 100%; object-fit: contain; object-position: center; display: block; }
.pdp-thumb.active { border-color: var(--black); }

/* â”€â”€ Right panel â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pdp-panel { position: sticky; top: 90px; }
.pdp-breadcrumb { font-size: 12px; color: #888; margin-bottom: 20px; }
.pdp-breadcrumb a { color: #888; text-decoration: none; }
.pdp-breadcrumb a:hover { color: var(--black); }
.pdp-breadcrumb span { margin: 0 5px; }
.pdp-cat-label { font-size: 11px; letter-spacing: 3px; text-transform: uppercase; color: var(--green-dark); font-weight: 600; margin-bottom: 8px; }
.pdp-title { font-size: 28px; line-height: 1.2; font-weight: 700; margin-bottom: 16px; }
.pdp-price { margin-bottom: 20px; display: flex; align-items: baseline; gap: 10px; }
.pdp-price-current { font-size: 24px; font-weight: 700; color: var(--black); }
.pdp-price-original { font-size: 16px; color: #aaa; text-decoration: line-through; }
.pdp-price-badge { background: var(--green); color: #fff; font-size: 11px; padding: 2px 7px; border-radius: 3px; font-weight: 700; }
.pdp-features { list-style: none; padding: 0; margin: 0 0 22px; font-size: 14px; line-height: 1.6; color: #444; }
.pdp-features li::before { content: '› '; color: var(--green-dark); font-weight: 700; }
.pdp-divider { border: none; border-top: 1px solid #eee; margin: 20px 0; }
.pdp-option-label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 10px; color: var(--black); display: flex; justify-content: space-between; align-items: center; }
.pdp-option-label span { font-weight: 400; text-transform: none; letter-spacing: 0; color: #666; font-size: 13px; }

/* Size pills */
.pdp-size-list { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
.pdp-size-pill {
    min-width: 52px; height: 44px; padding: 0 14px;
    border: 1.5px solid #ddd; background: #fff;
    border-radius: 4px; cursor: pointer; font-size: 14px;
    font-weight: 500; transition: all .18s;
    display: flex; align-items: center; justify-content: center;
}
.pdp-size-pill:hover { border-color: var(--black); }
.pdp-size-pill.active { border-color: var(--black); background: var(--black); color: #fff; }

/* Collar size custom select */
.pdp-collar-size { position: relative; margin-bottom: 22px; font-family: Georgia, 'Times New Roman', serif; }
.pdp-collar-size-label { font-size: 15px; margin-bottom: 10px; color: var(--black); }
.pdp-collar-size-trigger {
    width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 14px 16px; border: 1px solid #d8d8d8; background: #fff; border-radius: 2px;
    font: inherit; font-size: 15px; color: var(--black); cursor: pointer; text-align: left;
}
.pdp-collar-size-trigger.is-open { border-bottom-left-radius: 0; border-bottom-right-radius: 0; }
.pdp-collar-size-chevron {
    width: 10px; height: 10px; border-right: 1.5px solid #333; border-bottom: 1.5px solid #333;
    transform: rotate(45deg); margin-top: -4px; flex-shrink: 0; transition: transform .2s;
}
.pdp-collar-size-trigger.is-open .pdp-collar-size-chevron { transform: rotate(-135deg); margin-top: 4px; }
.pdp-collar-size-panel {
    position: absolute; left: 0; right: 0; z-index: 30;
    border: 1px solid #d8d8d8; border-top: none; background: #fff;
    max-height: 280px; overflow-y: auto;
}
.pdp-collar-size-option {
    width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 12px 16px; border: none; border-top: 1px solid #eee; background: #fff;
    font: inherit; font-size: 14px; color: var(--black); cursor: pointer; text-align: left;
}
.pdp-collar-size-option:first-child { border-top: none; }
.pdp-collar-size-option:hover:not(.is-disabled) { background: #fafafa; }
.pdp-collar-size-option.is-selected { font-weight: 600; }
.pdp-collar-size-option.is-disabled { color: #b5b5b5; cursor: pointer; }
.pdp-collar-size-option.is-disabled .pdp-collar-size-option-text { color: #b5b5b5; }
.pdp-collar-size-status { font-size: 13px; white-space: nowrap; flex-shrink: 0; color: #3d7a5a; font-style: italic; }
.pdp-collar-size-status.is-out { color: #b5b5b5; }
.pdp-collar-size-option.is-disabled .pdp-collar-size-status { color: #b5b5b5; }

/* Color swatches */
.pdp-color-list { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
.pdp-color-swatch {
    width: 52px;
    height: 64px;
    border-radius: 4px;
    cursor: pointer;
    border: 2px solid #e5e5e5;
    transition: border-color .18s, transform .15s;
    position: relative;
    background: #fff;
    padding: 4px;
    box-sizing: border-box;
    flex-shrink: 0;
}
.pdp-color-swatch:hover { transform: scale(1.06); }
.pdp-color-swatch.active { border-color: var(--black); outline: 2px solid var(--black); outline-offset: 2px; }
.pdp-color-swatch .swatch-inner {
    width: 100%;
    height: 100%;
    border-radius: 2px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #fff;
    box-shadow: inset 0 0 0 1px rgba(0,0,0,0.06);
}
.pdp-color-swatch .swatch-inner img {
    width: auto;
    height: auto;
    max-width: 88%;
    max-height: 88%;
    object-fit: contain;
    object-position: center center;
    display: block;
    flex: 0 0 auto;
    pointer-events: none;
}

/* Qty + cart */
.pdp-cart-row { display: flex; gap: 12px; margin-bottom: 12px; }
.pdp-qty { display: inline-flex; align-items: center; border: 1.5px solid #ddd; border-radius: 4px; overflow: hidden; }
.pdp-qty button { width: 40px; height: 50px; border: none; background: #fff; font-size: 20px; cursor: pointer; color: var(--black); }
.pdp-qty button:hover { background: #f5f5f5; }
.pdp-qty input { width: 48px; height: 50px; border: none; border-left: 1.5px solid #ddd; border-right: 1.5px solid #ddd; text-align: center; font-size: 15px; }
.pdp-add-btn {
    flex: 1; height: 50px;
    background: var(--black); color: #fff;
    border: none; border-radius: 4px;
    font-size: 14px; font-weight: 600;
    letter-spacing: 1px; text-transform: uppercase;
    cursor: pointer; transition: background .2s;
}
.pdp-add-btn:hover { background: #333; }
.pdp-add-btn:disabled { background: #aaa; cursor: not-allowed; }

/* Related – horizontal cards */
.pdp-related-section { margin-top: 28px; padding-top: 20px; border-top: 1px solid #eee; }
.pdp-related-title { font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #888; font-weight: 600; margin-bottom: 14px; }
.pdp-hcard { display: flex; gap: 12px; align-items: center; padding: 10px 0; border-bottom: 1px solid #f0f0f0; text-decoration: none; color: inherit; transition: opacity .2s; }
.pdp-hcard:hover { opacity: .75; }
.pdp-hcard-img { width: 72px; height: 72px; flex-shrink: 0; border-radius: 4px; overflow: hidden; background: #f5f5f3; }
.pdp-hcard-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
.pdp-hcard-name { font-size: 13px; font-weight: 600; line-height: 1.3; margin-bottom: 4px; }
.pdp-hcard-price { font-size: 13px; color: #666; }

/* Stock badge */
.pdp-stock-low { font-size: 13px; color: #e67e22; margin-top: 8px; }
.pdp-stock-out { font-size: 13px; color: #e74c3c; margin-top: 8px; }

/* Below-fold related grid */
.pdp-below-related { max-width: 1320px; margin: 0 auto; padding: 0 24px 72px; }
.pdp-below-related h2 { font-size: 22px; font-weight: 700; margin-bottom: 28px; }
.related-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 24px; }

/* â”€â”€ Responsive â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
@media(max-width: 1024px) {
    .pdp-wrap { grid-template-columns: 1fr 360px; gap: 0 32px; }
}
@media (min-width: 769px) {
    .pdp-media-mobile {
        display: none !important;
        visibility: hidden;
        height: 0;
        overflow: hidden;
        margin: 0;
        pointer-events: none;
    }
}
@media(max-width: 768px) {
    .pdp-wrap { grid-template-columns: 1fr; padding: 20px 16px 48px; }
    .pdp-media-desktop { display: none; max-width: 100%; }
    .pdp-media-mobile { display: block; margin-bottom: 8px; visibility: visible; height: auto; pointer-events: auto; }
    .pdp-panel { position: static; }
    .related-grid { grid-template-columns: repeat(2,1fr); gap: 12px; }
    .pdp-title { font-size: 22px; }
}
</style>
@endsection

@section('content')
@php
    $usesPerSizeColorImagesPdp = $usesPerSizeColorImages ?? (($isCollarProduct ?? false) || ($isHarnessProduct ?? false));
    $imgs = [];
    if (! $usesPerSizeColorImagesPdp) {
        $imgs = is_array($product->images) ? $product->images : (json_decode($product->images, true) ?? []);
        if (empty($imgs) && $product->image) {
            $imgs = [$product->image];
        }
    }
    $placeholder = 'https://placehold.co/600x600/f8f8f6/9ad7a0?text='.urlencode($product->name);
    $colors = is_array($product->available_colors) ? $product->available_colors : (json_decode($product->available_colors ?? '[]', true) ?? []);
    $sizes = $sizes ?? (is_array($product->available_sizes) ? $product->available_sizes : (json_decode($product->available_sizes ?? '[]', true) ?? []));
    $catalogHex = \App\Models\ProductColor::hexMap();

    // Per-color image map for JS (full asset URLs)
    $colorImgsMap = [];
    foreach ($colors as $col) {
        $colName = $col['name'] ?? '';
        $colImgs = !empty($col['images']) ? $col['images'] : (!empty($col['image']) ? [$col['image']] : []);
        $colorImgsMap[$colName] = array_map(fn($p) => asset($p), $colImgs);
    }

    $collarVariantImgsMap = $collarVariantImgsMap ?? [];

    if ($usesPerSizeColorImagesPdp && ! empty($colors)) {
        $colorParam = request()->query('color');
        $startCol = null;
        if ($colorParam) {
            foreach ($colors as $col) {
                if (is_array($col) && ($col['name'] ?? '') === $colorParam) {
                    $startCol = $col;
                    break;
                }
            }
        }
        if (! $startCol && ! empty($colors[0]) && is_array($colors[0])) {
            $startCol = $colors[0];
        }
        if ($startCol) {
            $firstPaths = \App\Support\CollarVariantImages::pathsForColorAndSize($startCol, $sizes[0] ?? null, $sizes);
            if ($firstPaths === [] && is_array($startCol['images_by_size'] ?? null)) {
                foreach ($sizes as $sizeCode) {
                    $firstPaths = \App\Support\CollarVariantImages::pathsForColorAndSize($startCol, (string) $sizeCode, $sizes);
                    if ($firstPaths !== []) {
                        break;
                    }
                }
            }
            $imgs = $firstPaths;
        }
    }

    $firstColorName = !empty($colors[0]['name']) ? $colors[0]['name'] : '';
    $pdpDescText = $product->description ? trim(strip_tags($product->description)) : '';
    $showLeatherCare = $product->isLeatherProduct();
    $showSizeChart = $showSizeChart ?? (($product->category?->slug === 'maglioncini') || !empty($sizes));
    $pdpGuideRows = $pdpGuideRows ?? [];
    $pdpSizeGuideActive = $pdpSizeGuideActive ?? false;
@endphp

<div class="pdp-wrap">

    {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• LEFT: image grid (desktop) / carousel (mobile) â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
    <div class="pdp-media-col">
        {{-- Desktop gallery: hero + thumbnails --}}
        <div class="pdp-media-desktop">
            <div class="pdp-media-hero">
                @if(!empty($imgs))
                    <img id="pdpDesktopMainImg" src="{{ asset($imgs[0]) }}" alt="{{ $product->name }}" loading="eager" decoding="async" fetchpriority="high">
                @else
                    <img id="pdpDesktopMainImg" src="{{ $placeholder }}" alt="{{ $product->name }}">
                @endif
            </div>
            @if(count($imgs) > 1)
            <div class="pdp-thumbs-strip pdp-thumbs-strip--desktop" id="desktopThumbStrip" role="tablist" aria-label="{{ __('front.pdp_gallery_thumbs') }}">
                @foreach($imgs as $i => $img)
                    <button type="button" class="pdp-thumb {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}" data-pdp-select-image aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-label="{{ __('front.pdp_gallery_view_image', ['n' => $i + 1]) }}">
                        <img src="{{ asset($img) }}" alt="" loading="lazy" decoding="async">
                    </button>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Mobile carousel --}}
        <div class="pdp-media-mobile">
            <div class="pdp-carousel-track" id="mobileCarousel">
                @forelse($imgs as $i => $img)
                    <div class="pdp-carousel-slide">
                        <img src="{{ asset($img) }}" alt="{{ $product->name }} {{ $i+1 }}" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                    </div>
                @empty
                    <div class="pdp-carousel-slide">
                        <img src="{{ $placeholder }}" alt="{{ $product->name }}">
                    </div>
                @endforelse
            </div>
            @if(count($imgs) > 1)
            <div class="pdp-thumbs-strip" id="mobileThumbStrip">
                @foreach($imgs as $i => $img)
                    <button type="button" class="pdp-thumb {{ $i===0?'active':'' }}" data-index="{{ $i }}" onclick="scrollToSlide({{ $i }})" aria-label="{{ __('front.pdp_gallery_view_image', ['n' => $i + 1]) }}">
                        <img src="{{ asset($img) }}" alt="" loading="lazy" decoding="async">
                    </button>
                @endforeach
            </div>
            @endif
        </div>

        @if($product->name !== '' || !empty($colors) || $pdpDescText !== '' || $showLeatherCare)
        <div class="pdp-media-caption">
            @if($product->name !== '' || !empty($colors))
                <h2 class="pdp-media-caption-title" id="pdpProductTitle">{{ $product->name }}</h2>
                @if(!empty($colors))
                    <p class="pdp-media-caption-color" id="pdpVariantColor">{{ $firstColorName }}</p>
                @endif
            @endif
            @if($pdpDescText !== '' || $showLeatherCare)
            <div class="pdp-media-caption-grid">
                <div class="pdp-media-caption-copy">
                    @if($pdpDescText !== '')
                        <p class="pdp-media-caption-kicker">{{ __('front.pdp_description_heading') }}</p>
                        <p class="pdp-media-caption-desc">{{ $pdpDescText }}</p>
                    @endif
                    @if($showLeatherCare)
                        <button type="button" class="pdp-leather-care-link" data-pdp-leather-care-open>
                            {{ __('front.pdp_leather_care_link') }}
                        </button>
                    @endif
                </div>
            </div>
            @endif
        </div>
        @endif
    </div>

    {{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• RIGHT: product panel â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
    <div class="pdp-panel">

        {{-- Breadcrumb --}}
        <nav class="pdp-breadcrumb">
            <a href="{{ route('home') }}">{{ __('front.pdp_home') }}</a>
            @if($product->category)
                <span>/</span>
                <a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a>
            @endif
            <span>/</span>
            {{ $product->name }}
        </nav>

        {{-- Category + Title --}}
        @if($product->category)
            <p class="pdp-cat-label">{{ $product->category->name }}</p>
        @endif
        <h1 class="pdp-title">{{ $product->name }}</h1>

        {{-- Price --}}
        <div class="pdp-price">
            @if($product->discount_percent > 0)
                <span class="pdp-price-current">€{{ number_format($product->final_price, 2) }}</span>
                <span class="pdp-price-original">€{{ number_format($product->price, 2) }}</span>
                <span class="pdp-price-badge">-{{ $product->discount_percent }}%</span>
            @else
                <span class="pdp-price-current">€{{ number_format($product->price, 2) }}</span>
            @endif
        </div>

        <hr class="pdp-divider">

        <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            {{-- Color --}}
            @if(!empty($colors))
            <div style="margin-bottom:20px;">
                <div class="pdp-option-label">
                    {{ __('front.pdp_color_label') }} <span id="colorLabel">{{ $colors[0]['name'] ?? '' }}</span>
                </div>
                <div class="pdp-color-list">
                    @foreach($colors as $i => $color)
                        @php
                            $cName = $color['name'] ?? '';
                            $cHex = $catalogHex[$cName] ?? ($color['hex'] ?? '#ccc');
                            $cImgs = !empty($color['images']) ? $color['images'] : (!empty($color['image']) ? [$color['image']] : []);
                        @endphp
                        <div class="pdp-color-swatch {{ $i===0?'active':'' }}"
                             title="{{ $cName }}"
                             onclick="selectColor(@js($cName), this)"
                             data-color="{{ $cName }}">
                            <div class="swatch-inner" @if(empty($cImgs)) style="background-color:{{ $cHex }};" @endif>
                                @if(!empty($cImgs))
                                    <img src="{{ asset($cImgs[0]) }}" alt="{{ $cName }}" loading="lazy" decoding="async">
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <input type="hidden" name="color" id="selectedColor" value="{{ $colors[0]['name'] ?? '' }}">
            </div>
            @endif

            {{-- Size --}}
            @if(!empty($sizes))
            @if($isCatalogSizeProduct ?? false)
                @include('partials.pdp-collar-size-select', ['catalogSizeRows' => $catalogSizeRows ?? []])
                <input type="hidden" name="size" id="selectedSize" value="">
            @else
            <div style="margin-bottom:22px;">
                <div class="pdp-option-label">
                    <span class="pdp-option-label-main">
                        {{ __('front.pdp_size_label') }}
                        @if($showSizeChart && ($pdpSizeGuideActive ?? false))
                            <button type="button" class="pdp-size-guide-open" data-pdp-size-guide-open>
                                {{ __('front.pdp_size_guide_link') }}
                            </button>
                        @endif
                    </span>
                    <span id="sizeLabel">{{ __('front.pdp_select_size') }}</span>
                </div>
                <div class="pdp-size-list">
                    @foreach($sizes as $size)
                        <button type="button" class="pdp-size-pill"
                                onclick="selectSize('{{ $size }}', this)"
                                data-size="{{ $size }}">{{ $size }}</button>
                    @endforeach
                </div>
                <input type="hidden" name="size" id="selectedSize" value="">
            </div>
            @endif
            @endif

            {{-- Qty + Add to cart --}}
            <div class="pdp-cart-row">
                <div class="pdp-qty">
                    <button type="button" onclick="changeQty(-1)" aria-label="-">−</button>
                    <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="{{ $product->stock ?? 99 }}">
                    <button type="button" onclick="changeQty(1)">+</button>
                </div>
                <button type="submit" class="pdp-add-btn"
                    @if(($product->stock ?? 0) === 0) disabled @endif>
                    @if(($product->stock ?? 0) === 0)
                        {{ __('front.pdp_out_of_stock') }}
                    @else
                        <i class="bi bi-bag-plus me-2"></i>{{ __('front.pdp_add_to_bag') }}
                    @endif
                </button>
            </div>

            @if(($product->stock ?? 0) < 10 && ($product->stock ?? 0) > 0)
                <p class="pdp-stock-low"><i class="bi bi-exclamation-triangle me-1"></i>{{ __('front.pdp_low_stock', ['count' => $product->stock]) }}</p>
            @endif
        </form>

        @if($product->sku)
            <p style="font-size:12px;color:#aaa;margin-top:14px;">SKU: {{ $product->sku }}</p>
        @endif

        {{-- Related products as horizontal cards (in panel) --}}
        @if(isset($related) && $related->count() > 0)
        <div class="pdp-related-section">
            <p class="pdp-related-title">{{ __('front.pdp_related_title') }}</p>
            @foreach($related->take(4) as $rp)
            @php
                $rImgs  = is_array($rp->images) ? $rp->images : (json_decode($rp->images, true) ?? []);
                $rThumb = !empty($rImgs) ? asset($rImgs[0]) : 'https://placehold.co/80x80/f8f8f6/9ad7a0?text=' . urlencode($rp->name);
            @endphp
            <a href="{{ route('product.show', $rp->slug) }}" class="pdp-hcard">
                <div class="pdp-hcard-img">
                    <img src="{{ $rThumb }}" alt="{{ $rp->name }}" loading="lazy">
                </div>
                <div>
                    <p class="pdp-hcard-name">{{ $rp->name }}</p>
                    <p class="pdp-hcard-price">€{{ number_format($rp->final_price ?? $rp->price, 2) }}</p>
                </div>
            </a>
            @endforeach
        </div>
        @endif

    </div>{{-- /.pdp-panel --}}
</div>{{-- /.pdp-wrap --}}

@if($showSizeChart && ($pdpSizeGuideActive ?? false))
    @if($isHarnessProduct ?? false)
        @include('partials.pdp-harness-size-guide-modal', ['guideRows' => $pdpGuideRows])
    @else
        @include('partials.pdp-size-guide-modal', ['guideRows' => $pdpGuideRows])
    @endif
@endif
@if($showLeatherCare)
    @include('partials.pdp-leather-care-modal')
@endif

{{-- Below-fold related grid (remaining products) --}}
@if(isset($related) && $related->count() > 4)
<div class="pdp-below-related">
    <h2>{{ __('front.pdp_you_may_like') }}</h2>
    <div class="related-grid">
        @foreach($related->skip(4) as $rp)
            @include('partials.product-card', ['product' => $rp])
        @endforeach
    </div>
</div>
@elseif(isset($related) && $related->count() > 0 && $related->count() <= 4)
{{-- show full grid when there are â‰¤4 related and none shown in panel... already shown above --}}
@endif

@push('scripts')
<script>
const colorImages = @json($colorImgsMap);
const collarVariantImages = @json($collarVariantImgsMap);
const pdpUsesPerSizeImages = @json($usesPerSizeColorImagesPdp ?? false);
const pdpCollarSizeOrder = @json(array_values($sizes ?? []));
const pdpBaseName = @json($product->name);
const pdpPreloaded = new Set();
let pdpGalleryImgs = [];
let pdpGalleryLabel = @json($product->name);
const pdpVariantStock = @json($variantStockMap ?? []);
const pdpFallbackStock = @json($fallbackStock ?? 0);
const pdpUsesProductPool = @json($usesProductPool ?? false);
const pdpIsCatalogSizeProduct = @json($isCatalogSizeProduct ?? false);
const pdpCollarPlaceholder = @json(__('front.pdp_collar_size_placeholder'));
const pdpSizeAvailable = @json(__('front.pdp_size_available'));
const pdpSizeSoldOut = @json(__('front.pdp_size_sold_out'));

function pdpCurrentColor() {
    const el = document.getElementById('selectedColor');
    return el ? el.value : '';
}

function stockForCollarSize(size) {
    const color = (pdpCurrentColor() || '').trim();
    const sizeKey = String(size);
    const byColor = color ? pdpVariantStock[color] : null;
    if (byColor && Object.prototype.hasOwnProperty.call(byColor, sizeKey)) {
        return Number(byColor[sizeKey]) || 0;
    }
    if (pdpUsesProductPool && pdpFallbackStock > 0) {
        return pdpFallbackStock;
    }
    return 0;
}

function pdpSelectFirstColorWithStock() {
    if (!pdpIsCatalogSizeProduct) return;
    const colorParam = new URLSearchParams(window.location.search).get('color');
    if (colorParam) return;

  let bestColor = null;
    let bestStock = 0;
    Object.entries(pdpVariantStock || {}).forEach(([color, bySize]) => {
        const max = Math.max(...Object.values(bySize || {}).map(v => Number(v) || 0));
        if (max > bestStock) {
            bestStock = max;
            bestColor = color;
        }
    });
    if (!bestColor) return;

    const swatch = document.querySelector(`.pdp-color-swatch[data-color="${bestColor}"]`);
    if (swatch) selectColor(bestColor, swatch);
}

function refreshCollarSizeOptions() {
    const panel = document.getElementById('pdpCollarSizePanel');
    if (!panel) return;
    const hidden = document.getElementById('selectedSize');
  const current = hidden ? hidden.value : '';
    let currentStillOk = false;

    panel.querySelectorAll('.pdp-collar-size-option').forEach(btn => {
        const size = btn.dataset.size;
        const stock = stockForCollarSize(size);
        const disabled = stock <= 0;
        btn.classList.toggle('is-disabled', disabled);
        btn.disabled = false;
        btn.setAttribute('aria-disabled', disabled ? 'true' : 'false');
        const statusEl = btn.querySelector('.pdp-collar-size-status');
        if (statusEl) {
            statusEl.textContent = disabled ? pdpSizeSoldOut : pdpSizeAvailable;
            statusEl.classList.toggle('is-out', disabled);
            statusEl.classList.remove('is-in');
            if (!disabled) statusEl.classList.add('is-in');
        }
        if (!disabled && size === current) currentStillOk = true;
    });

    const color = (pdpCurrentColor() || '').trim();
    const sizeWithPhotos = pdpFirstSizeWithPhotos(color);
    let preferredBtn = null;
    if (sizeWithPhotos) {
        preferredBtn = panel.querySelector(`.pdp-collar-size-option[data-size="${sizeWithPhotos}"]`);
    }
    const firstAvail = [...panel.querySelectorAll('.pdp-collar-size-option')].find(b => !b.classList.contains('is-disabled'));
    const btnToSelect = preferredBtn || firstAvail;

    if (!currentStillOk) {
        if (hidden) hidden.value = '';
        const triggerText = document.getElementById('pdpCollarSizeTriggerText');
        if (triggerText) triggerText.textContent = pdpCollarPlaceholder;
        panel.querySelectorAll('.pdp-collar-size-option').forEach(b => b.classList.remove('is-selected'));
        if (btnToSelect) btnToSelect.click();
    }
}

function initCollarSizeSelect() {
    const wrap = document.getElementById('pdpCollarSize');
    if (!wrap) return;
    const trigger = document.getElementById('pdpCollarSizeTrigger');
    const panel = document.getElementById('pdpCollarSizePanel');
    const triggerText = document.getElementById('pdpCollarSizeTriggerText');
    const hidden = document.getElementById('selectedSize');
    if (!trigger || !panel || !hidden) return;

    trigger.addEventListener('click', () => {
        refreshCollarSizeOptions();
        const open = !trigger.classList.contains('is-open');
        trigger.classList.toggle('is-open', open);
        panel.hidden = !open;
        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    panel.querySelectorAll('.pdp-collar-size-option').forEach(btn => {
        btn.addEventListener('click', () => {
            const sizeKey = btn.dataset.size;
            const color = (pdpCurrentColor() || '').trim();
            const hasPhotos = pdpUsesPerSizeImages
                && collarVariantImages[color]
                && collarVariantImages[color][sizeKey]?.length;
            if (btn.classList.contains('is-disabled') && !hasPhotos) return;
            hidden.value = sizeKey;
            if (triggerText) {
                const soldOut = btn.classList.contains('is-disabled');
                triggerText.textContent = `${btn.dataset.label} — ${soldOut ? pdpSizeSoldOut : pdpSizeAvailable}`;
            }
            panel.querySelectorAll('.pdp-collar-size-option').forEach(b => b.classList.remove('is-selected'));
            btn.classList.add('is-selected');
            trigger.classList.remove('is-open');
            panel.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            if (pdpUsesPerSizeImages) refreshPdpImagesForVariant();
        });
    });

    document.addEventListener('click', (e) => {
        if (!wrap.contains(e.target)) {
            trigger.classList.remove('is-open');
            panel.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
        }
    });

    refreshCollarSizeOptions();
}

function updatePdpVariantTitle(colorName) {
    const el = document.getElementById('pdpVariantColor');
    if (!el) return;
    el.textContent = (colorName || '').trim();
}

function preloadPdpUrl(url) {
    if (!url || pdpPreloaded.has(url)) return Promise.resolve(url);
    return new Promise(resolve => {
        const im = new Image();
        im.decoding = 'async';
        const done = () => { pdpPreloaded.add(url); resolve(url); };
        im.onload = done;
        im.onerror = done;
        im.src = url;
        if (im.complete) done();
    });
}

function preloadAllColorImages() {
    const urls = new Set();
    Object.values(colorImages).forEach(list => (list || []).forEach(u => urls.add(u)));
    return Promise.all([...urls].map(preloadPdpUrl));
}

function setImgSrc(img, src, alt) {
    if (!img || img.getAttribute('src') === src) return;
    img.classList.add('pdp-img-pending');
    img.alt = alt;
    const reveal = () => {
        img.classList.remove('pdp-img-pending');
        img.removeEventListener('load', reveal);
        img.removeEventListener('error', reveal);
    };
    img.addEventListener('load', reveal);
    img.addEventListener('error', reveal);
    img.src = src;
    if (img.complete) reveal();
}

function resolvePdpImages(color, size) {
    if (pdpUsesPerSizeImages && collarVariantImages && color) {
        const bySize = collarVariantImages[color];
        if (bySize) {
            if (size && bySize[size]?.length) return bySize[size];
            for (const s of pdpCollarSizeOrder) {
                if (bySize[s]?.length) return bySize[s];
            }
        }
        return [];
    }
    return colorImages[color] || [];
}

function pdpFirstSizeWithPhotos(color) {
    if (!pdpUsesPerSizeImages || !collarVariantImages[color]) return null;
    const bySize = collarVariantImages[color];
    for (const s of pdpCollarSizeOrder) {
        if (bySize[s]?.length) return s;
    }
    return null;
}

function pdpSelectedSize() {
    const el = document.getElementById('selectedSize');
    return el ? String(el.value || '').trim() : '';
}

function refreshPdpImagesForVariant() {
    const color = pdpCurrentColor();
    const size = pdpSelectedSize();
    const imgs = resolvePdpImages(color, size);
    if (imgs.length) {
        updatePdpImages(imgs, color);
    } else if (pdpUsesPerSizeImages) {
        updatePdpImages([], color);
    }
}

function selectColor(name, el) {
    document.querySelectorAll('.pdp-color-swatch').forEach(s => s.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('selectedColor').value = name;
    document.getElementById('colorLabel').textContent = name;
    updatePdpVariantTitle(name);
    refreshPdpImagesForVariant();
    if (pdpIsCatalogSizeProduct) refreshCollarSizeOptions();
}

function selectPdpImage(index) {
    const hero = document.getElementById('pdpDesktopMainImg');
    if (!hero || !pdpGalleryImgs[index]) return;
    setImgSrc(hero, pdpGalleryImgs[index], pdpGalleryLabel);
    const strip = document.getElementById('desktopThumbStrip');
    if (strip) {
        strip.querySelectorAll('.pdp-thumb').forEach((t, i) => {
            const on = i === index;
            t.classList.toggle('active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
    }
}

function bindDesktopThumbStrip() {
    const strip = document.getElementById('desktopThumbStrip');
    if (!strip || strip.dataset.bound === '1') return;
    strip.dataset.bound = '1';
    strip.addEventListener('click', (e) => {
        const btn = e.target.closest('.pdp-thumb[data-index]');
        if (!btn || !strip.contains(btn)) return;
        const index = parseInt(btn.dataset.index, 10);
        if (!Number.isNaN(index)) selectPdpImage(index);
    });
}

function renderDesktopThumbs(imgs) {
    let strip = document.getElementById('desktopThumbStrip');
    const desktop = document.querySelector('.pdp-media-desktop');
    if (!desktop) return;

    if (imgs.length <= 1) {
        if (strip) strip.remove();
        return;
    }

    if (!strip) {
        strip = document.createElement('div');
        strip.id = 'desktopThumbStrip';
        strip.className = 'pdp-thumbs-strip pdp-thumbs-strip--desktop';
        strip.setAttribute('role', 'tablist');
        desktop.appendChild(strip);
        delete strip.dataset.bound;
    }

    strip.style.display = '';
    strip.innerHTML = imgs.map((src, i) =>
        `<button type="button" class="pdp-thumb ${i === 0 ? 'active' : ''}" data-index="${i}" data-pdp-select-image aria-selected="${i === 0 ? 'true' : 'false'}">` +
        `<img src="${src}" alt="" loading="lazy" decoding="async"></button>`
    ).join('');
    bindDesktopThumbStrip();
}

async function updatePdpImages(imgs, label) {
    await Promise.all(imgs.map(preloadPdpUrl));
    pdpGalleryImgs = imgs;
    pdpGalleryLabel = label || pdpBaseName;

    const hero = document.getElementById('pdpDesktopMainImg');
    if (hero && imgs.length) {
        setImgSrc(hero, imgs[0], pdpGalleryLabel);
    }
    renderDesktopThumbs(imgs);

  const track = document.getElementById('mobileCarousel');
  if (track) {
    const slides = [...track.querySelectorAll('.pdp-carousel-slide')];
    if (slides.length === imgs.length && slides.length > 0) {
      slides.forEach((slide, i) => {
        let img = slide.querySelector('img');
        if (!img) {
          img = document.createElement('img');
          img.loading = 'eager';
          img.decoding = 'async';
          slide.appendChild(img);
        }
        setImgSrc(img, imgs[i], `${label} ${i + 1}`);
      });
    } else {
      track.innerHTML = imgs.map((src, i) =>
        `<div class="pdp-carousel-slide"><img src="${src}" alt="" loading="eager" decoding="async"></div>`
      ).join('');
      track.querySelectorAll('img').forEach((img, i) => { img.alt = `${label} ${i + 1}`; });
    }
  }

  const strip = document.getElementById('mobileThumbStrip');
  if (strip) {
    strip.style.display = imgs.length > 1 ? '' : 'none';
    if (imgs.length > 1) {
      const thumbs = [...strip.querySelectorAll('.pdp-thumb')];
      if (thumbs.length === imgs.length) {
        thumbs.forEach((t, i) => {
          t.classList.toggle('active', i === 0);
          t.dataset.index = i;
          t.onclick = () => scrollToSlide(i);
          let img = t.querySelector('img');
          if (!img) { img = document.createElement('img'); t.appendChild(img); }
          setImgSrc(img, imgs[i], '');
        });
      } else {
        strip.innerHTML = imgs.map((src, i) =>
          `<button type="button" class="pdp-thumb ${i===0?'active':''}" data-index="${i}" onclick="scrollToSlide(${i})"><img src="${src}" alt="" loading="eager" decoding="async"></button>`
        ).join('');
      }
    } else {
      strip.innerHTML = '';
    }
  }
}

document.addEventListener('DOMContentLoaded', () => {
    pdpGalleryImgs = @json(array_values(array_map(fn ($p) => asset($p), $imgs)));
    bindDesktopThumbStrip();
    preloadAllColorImages();
    const colorParam = new URLSearchParams(window.location.search).get('color');
    if (colorParam) {
        document.querySelectorAll('.pdp-color-swatch').forEach((swatch) => {
            if (swatch.dataset.color === colorParam) {
                selectColor(colorParam, swatch);
            }
        });
    }
    if (pdpIsCatalogSizeProduct) {
        if (!colorParam) {
            pdpSelectFirstColorWithStock();
        }
        initCollarSizeSelect();
    }

    const sizeGuideModal = document.getElementById('pdpSizeGuideModal');
    const openSizeGuide = () => {
        if (!sizeGuideModal) return;
        sizeGuideModal.classList.add('is-open');
        sizeGuideModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    };
    const closeSizeGuide = () => {
        if (!sizeGuideModal) return;
        sizeGuideModal.classList.remove('is-open');
        sizeGuideModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };
    document.querySelectorAll('[data-pdp-size-guide-open]').forEach(btn => {
        btn.addEventListener('click', openSizeGuide);
    });
    document.querySelectorAll('[data-pdp-size-guide-close]').forEach(el => {
        el.addEventListener('click', closeSizeGuide);
    });

    const leatherCareModal = document.getElementById('pdpLeatherCareModal');
    const openLeatherCare = () => {
        if (!leatherCareModal) return;
        leatherCareModal.classList.add('is-open');
        leatherCareModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    };
    const closeLeatherCare = () => {
        if (!leatherCareModal) return;
        leatherCareModal.classList.remove('is-open');
        leatherCareModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };
    document.querySelectorAll('[data-pdp-leather-care-open]').forEach(btn => {
        btn.addEventListener('click', openLeatherCare);
    });
    document.querySelectorAll('[data-pdp-leather-care-close]').forEach(el => {
        el.addEventListener('click', closeLeatherCare);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeSizeGuide();
            closeLeatherCare();
        }
    });
});
function selectSize(size, el) {
    document.querySelectorAll('.pdp-size-pill').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('selectedSize').value = size;
    document.getElementById('sizeLabel').textContent = size;
    if (pdpUsesPerSizeImages) refreshPdpImagesForVariant();
}
function changeQty(delta) {
    const input = document.getElementById('qtyInput');
    input.value = Math.max(1, parseInt(input.value) + delta);
}
// Mobile carousel: scroll-snap + sync thumbnails
function scrollToSlide(index) {
    const track = document.getElementById('mobileCarousel');
    if (!track) return;
    const slide = track.querySelectorAll('.pdp-carousel-slide')[index];
    if (slide) slide.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'start' });
    const strip = document.getElementById('mobileThumbStrip');
    if (strip) {
        strip.querySelectorAll('.pdp-thumb').forEach((t, i) => t.classList.toggle('active', i === index));
    }
}
(function() {
    const track = document.getElementById('mobileCarousel');
    if (!track) return;
    track.addEventListener('scroll', () => {
        const slides = track.querySelectorAll('.pdp-carousel-slide');
        let closest = 0, minDist = Infinity;
        slides.forEach((s, i) => {
            const dist = Math.abs(s.getBoundingClientRect().left - track.getBoundingClientRect().left);
            if (dist < minDist) { minDist = dist; closest = i; }
        });
        const strip = document.getElementById('mobileThumbStrip');
        if (strip) {
            strip.querySelectorAll('.pdp-thumb').forEach((t, i) => t.classList.toggle('active', i === closest));
        }
    }, { passive: true });
})();
</script>
@endpush
@endsection

