@extends('layouts.admin')

@section('title', 'Aggiungi Prodotto')
@section('page_title', 'Nuovo Prodotto')

@section('content')
<div style="max-width:900px;">
    <a href="{{ route('admin.products') }}" style="color:var(--green-dark);font-size:14px;display:inline-flex;align-items:center;gap:6px;margin-bottom:24px;">
        <i class="bi bi-arrow-left"></i> Torna ai Prodotti
    </a>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:16px;margin-bottom:24px;">
            <ul style="margin:0;padding-left:20px;color:#dc2626;font-size:14px;">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
        @endif

        <div class="row g-4">
            {{-- Left --}}
            <div class="col-lg-8">
                <div style="background:#fff;border:1px solid #eee;border-radius:16px;padding:28px;margin-bottom:20px;">
                    <h5 style="font-weight:700;margin-bottom:20px;">Informazioni di base</h5>

                    {{-- Italian --}}
                    <div style="background:#f9fafb;border:1px solid #eee;border-radius:10px;padding:16px 18px;margin-bottom:16px;">
                        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#888;margin-bottom:14px;">🇮🇹 Italiano</div>
                        <div class="mb-3">
                            <label class="form-label">Nome prodotto *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Descrizione</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    {{-- English --}}
                    <div style="background:#f0f7ff;border:1px solid #d0e8ff;border-radius:10px;padding:16px 18px;margin-bottom:16px;">
                        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#5a8fc4;margin-bottom:14px;">🇬🇧 English</div>
                        <div class="mb-3">
                            <label class="form-label">Product name <span style="font-weight:400;color:#999;">(lascia vuoto per usare il nome italiano)</span></label>
                            <input type="text" name="name_en" class="form-control" value="{{ old('name_en') }}">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Description</label>
                            <textarea name="description_en" class="form-control" rows="3">{{ old('description_en') }}</textarea>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Slug (generato automaticamente se vuoto)</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="e.g. leather-collar-red">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">SKU</label>
                        <input type="text" name="sku" class="form-control" value="{{ old('sku') }}">
                    </div>
                </div>

                <div style="background:#fff;border:1px solid #eee;border-radius:16px;padding:28px;margin-bottom:20px;">
                    <h5 style="font-weight:700;margin-bottom:20px;">Prezzo e Giacenza</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Prezzo (€) *</label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ old('price') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sconto (%)</label>
                            <input type="number" name="discount_percent" class="form-control" min="0" max="100" value="{{ old('discount_percent', 0) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Giacenza *</label>
                            <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', 0) }}" required>
                        </div>
                    </div>
                </div>

                <div style="background:#fff;border:1px solid #eee;border-radius:16px;padding:28px;margin-bottom:20px;">
                    <h5 style="font-weight:700;margin-bottom:20px;">Colori e taglie</h5>
                    <p style="font-size:13px;color:#888;margin:-12px 0 16px;">
                        I colori si gestiscono in <a href="{{ route('admin.colors') }}">Admin → Colori</a>.
                        <span id="createPerSizeImgHint" style="display:{{ ($isOldCollar || $isOldHarness) ? 'inline' : 'none' }};">
                            Per <strong>collari e pettorine</strong>, carica le foto per ogni <strong>colore e taglia</strong>.
                        </span>
                    </p>

                    @php
                        $collarSizePresets = $collarSizePresets ?? [];
                        $leashSizePresets = $leashSizePresets ?? [];
                        $harnessSizePresets = $harnessSizePresets ?? [];
                        $collarCategoryId = $collarCategoryId ?? null;
                        $leashCategoryId = $leashCategoryId ?? null;
                        $harnessCategoryId = $harnessCategoryId ?? null;
                        $bagHolderCategoryId = $bagHolderCategoryId ?? null;
                        $sweaterSizes = ['XXS', 'XS', 'S', 'SM', 'M', 'L'];
                        $collarSizes = array_column($collarSizePresets, 'size');
                        $leashSizes = array_column($leashSizePresets, 'size');
                        $harnessSizes = array_column($harnessSizePresets, 'size');
                        $oldColors = old('colors', []);
                        $oldSizes  = old('sizes', []);
                        $oldCategory = old('category_id');
                        $isOldCollar = $collarCategoryId && (string) $oldCategory === (string) $collarCategoryId;
                        $isOldLeash = $leashCategoryId && (string) $oldCategory === (string) $leashCategoryId;
                        $isOldHarness = $harnessCategoryId && (string) $oldCategory === (string) $harnessCategoryId;
                        $noSizeCategoryIds = $noSizeCategoryIds ?? [];
                        $isOldBagHolder = $oldCategory && in_array((int) $oldCategory, $noSizeCategoryIds, true);
                        $isOldCatalogSize = $isOldCollar || $isOldLeash || $isOldHarness;
                        $sizeOptions = $isOldBagHolder
                            ? []
                            : ($isOldCollar
                                ? $collarSizes
                                : ($isOldLeash ? $leashSizes : ($isOldHarness ? $harnessSizes : $sweaterSizes)));
                        $colorOptions = $colorOptions ?? [];
                        $catalogSizeLabelMap = [];
                        if ($isOldLeash) {
                            foreach ($leashSizePresets as $preset) {
                                $catalogSizeLabelMap[$preset['size']] = \App\Support\LeashSizeOptions::label($preset);
                            }
                        } elseif ($isOldHarness) {
                            foreach ($harnessSizePresets as $preset) {
                                $catalogSizeLabelMap[$preset['size']] = \App\Support\HarnessSizeOptions::label($preset);
                            }
                        } elseif ($isOldCollar) {
                            foreach ($collarSizePresets as $preset) {
                                $catalogSizeLabelMap[$preset['size']] = \App\Support\CollarSizeOptions::label($preset);
                            }
                        }
                    @endphp

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Colori disponibili</label>
                        @if(empty($colorOptions))
                            <p style="font-size:13px;color:#888;margin:8px 0 0;">
                                Nessun colore attivo. <a href="{{ route('admin.colors') }}">Aggiungi colori</a> prima di assegnarli al prodotto.
                            </p>
                        @endif
                        <div class="d-flex gap-4 flex-wrap mt-1" id="colorCheckboxes">
                            @foreach($colorOptions as $colorName => $colorHex)
                                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;">
                                    <input type="checkbox" name="colors[]" value="{{ $colorName }}"
                                           data-color="{{ $colorName }}"
                                           class="color-cb"
                                           onchange="toggleColorImg(this)"
                                           {{ in_array($colorName, $oldColors) ? 'checked' : '' }}>
                                    <span style="width:20px;height:20px;border-radius:50%;background:{{ $colorHex }};border:1px solid #ddd;display:inline-block;flex-shrink:0;"></span>
                                    {{ $colorName }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Per-color image uploads --}}
                    <div id="colorImgUploads">
                        @foreach($colorOptions as $colorName => $colorHex)
                            @php $slugCreate = Str::slug($colorName); @endphp
                            <div id="colorImg_{{ $slugCreate }}"
                                 style="display:{{ in_array($colorName, $oldColors) ? 'block' : 'none' }};background:#f9f9f9;border:1px solid #eee;border-radius:8px;padding:14px;margin-bottom:10px;">
                                <label class="form-label" style="font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;margin-bottom:10px;">
                                    <span style="width:14px;height:14px;border-radius:50%;background:{{ $colorHex }};display:inline-block;"></span>
                                    Foto per {{ $colorName }}
                                </label>
                                @php $isOldPerSize = $isOldCollar || $isOldHarness; @endphp
                                <div class="create-color-flat-imgs" style="display:{{ $isOldPerSize ? 'none' : 'block' }};">
                                    <div id="createColorPreviews_{{ $slugCreate }}" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:8px;"></div>
                                    <input type="file" name="color_images[{{ $colorName }}][]" class="form-control form-control-sm" accept="image/*" multiple
                                           onchange="previewCreateColorImgs(this, '{{ $slugCreate }}')">
                                </div>
                                <div class="create-per-size-imgs-wrap" style="display:{{ $isOldPerSize ? 'block' : 'none' }};">
                                    <div class="create-per-size-imgs-collar" style="display:{{ $isOldCollar ? 'block' : 'none' }};">
                                    @foreach($collarSizes as $sizeCode)
                                        @php
                                            $sizeSlugCreate = $slugCreate.'-'.Str::slug($sizeCode);
                                            $sizeLabelCreate = \App\Support\CollarSizeOptions::label(
                                                collect($collarSizePresets)->firstWhere('size', $sizeCode) ?? ['size' => $sizeCode]
                                            );
                                            $sizeVisibleCreate = $isOldCollar && in_array($sizeCode, $oldSizes);
                                        @endphp
                                        <div class="per-size-img-block"
                                             data-size-code="{{ $sizeCode }}"
                                             style="display:{{ $sizeVisibleCreate ? 'block' : 'none' }};border-top:1px solid #e8e8e8;margin-top:8px;padding-top:8px;">
                                            <div style="font-size:12px;font-weight:600;margin-bottom:6px;">
                                                Taglia <strong>{{ $sizeCode }}</strong>
                                                <span style="font-weight:400;color:#888;">— {{ $sizeLabelCreate }}</span>
                                            </div>
                                            <div id="createColorPreviews_{{ $sizeSlugCreate }}" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:6px;"></div>
                                            <input type="file" name="color_size_images[{{ $colorName }}][{{ $sizeCode }}][]"
                                                   class="form-control form-control-sm" accept="image/*" multiple
                                                   onchange="previewCreateColorImgs(this, '{{ $sizeSlugCreate }}')">
                                        </div>
                                    @endforeach
                                    </div>
                                    <div class="create-per-size-imgs-harness" style="display:{{ $isOldHarness ? 'block' : 'none' }};">
                                    @foreach($harnessSizes as $sizeCode)
                                        @php
                                            $sizeSlugCreate = $slugCreate.'-h-'.Str::slug($sizeCode);
                                            $sizeLabelCreate = \App\Support\HarnessSizeOptions::label(
                                                collect($harnessSizePresets)->firstWhere('size', $sizeCode) ?? ['size' => $sizeCode]
                                            );
                                            $sizeVisibleCreate = $isOldHarness && in_array($sizeCode, $oldSizes);
                                        @endphp
                                        <div class="per-size-img-block"
                                             data-size-code="{{ $sizeCode }}"
                                             style="display:{{ $sizeVisibleCreate ? 'block' : 'none' }};border-top:1px solid #e8e8e8;margin-top:8px;padding-top:8px;">
                                            <div style="font-size:12px;font-weight:600;margin-bottom:6px;">
                                                Taglia <strong>{{ $sizeCode }}</strong>
                                                <span style="font-weight:400;color:#888;">— {{ $sizeLabelCreate }}</span>
                                            </div>
                                            <div id="createColorPreviews_{{ $sizeSlugCreate }}" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:6px;"></div>
                                            <input type="file" name="color_size_images[{{ $colorName }}][{{ $sizeCode }}][]"
                                                   class="form-control form-control-sm" accept="image/*" multiple
                                                   onchange="previewCreateColorImgs(this, '{{ $sizeSlugCreate }}')">
                                        </div>
                                    @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3" id="createProductSizesBlock" style="display:{{ $isOldBagHolder ? 'none' : 'block' }};">
                        <label class="form-label fw-semibold">Taglie disponibili</label>
                        <p id="createCollarSizesHint" style="font-size:12px;color:#888;margin:4px 0 10px;display:{{ $isOldCollar ? 'block' : 'none' }};">
                            Misure catalogo collari da <a href="{{ route('admin.collar-sizes') }}">Admin → Misure collari</a>.
                        </p>
                        <p id="createLeashSizesHint" style="font-size:12px;color:#888;margin:4px 0 10px;display:{{ $isOldLeash ? 'block' : 'none' }};">
                            Misure guinzagli da <a href="{{ route('admin.leash-sizes') }}">Admin → Misure guinzagli</a> (larghezza + lunghezza 1,20 m).
                        </p>
                        <p id="createHarnessSizesHint" style="font-size:12px;color:#888;margin:4px 0 10px;display:{{ $isOldHarness ? 'block' : 'none' }};">
                            Taglie pettorine: <strong>XS</strong>, <strong>S</strong>, <strong>M</strong>, <strong>L</strong>.
                        </p>
                        <div class="d-flex gap-3 flex-wrap mt-1" id="createSizesCheckboxes">
                            @foreach($sizeOptions as $size)
                                <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;font-size:14px;">
                                    <input type="checkbox" name="sizes[]" value="{{ $size }}"
                                           class="create-size-cb"
                                           {{ in_array($size, $oldSizes) ? 'checked' : '' }}>
                                    @if($isOldCatalogSize && isset($catalogSizeLabelMap[$size]))
                                        <span style="font-size:13px;line-height:1.35;">{{ $catalogSizeLabelMap[$size] }}</span>
                                    @else
                                        <span style="min-width:32px;height:28px;padding:0 8px;border:1.5px solid #ddd;border-radius:4px;font-size:12px;font-weight:600;display:inline-flex;align-items:center;justify-content:center;">{{ $size }}</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div style="background:#fff;border:1px solid #eee;border-radius:16px;padding:28px;">
                    <h5 style="font-weight:700;margin-bottom:20px;">Immagine aggiuntiva</h5>
                    <label class="form-label">Carica immagini extra (facoltativo)</label>
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                    <p style="font-size:12px;color:#999;margin-top:6px;">Le foto dei colori vengono aggiunte automaticamente. Qui puoi aggiungerne altre.</p>
                </div>
            </div>

            {{-- Right --}}
            <div class="col-lg-4">
                <div style="background:#fff;border:1px solid #eee;border-radius:16px;padding:28px;margin-bottom:20px;">
                    <h5 style="font-weight:700;margin-bottom:20px;">Organizzazione</h5>
                    <div class="mb-3">
                        <label class="form-label">Categoria *</label>
                        <select name="category_id" id="createProductCategory" class="form-select" required data-collar-category-id="{{ $collarCategoryId }}" data-leash-category-id="{{ $leashCategoryId }}" data-harness-category-id="{{ $harnessCategoryId }}" data-no-size-category-ids="{{ implode(',', $noSizeCategoryIds ?? []) }}">
                            <option value="">Seleziona categoria</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div style="background:#fff;border:1px solid #eee;border-radius:16px;padding:28px;margin-bottom:20px;">
                    <h5 style="font-weight:700;margin-bottom:20px;">Visibilità</h5>
                    <div class="mb-3">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active',1)?'checked':'' }}> Attivo (visibile nel negozio)
                        </label>
                    </div>
                    <div class="mb-3">
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured')?'checked':'' }}> Prodotto in evidenza
                        </label>
                    </div>
                    <div>
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;">
                            <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller')?'checked':'' }}> Best seller
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn-admin-primary w-100" style="padding:14px;font-size:15px;justify-content:center;">
                    <i class="bi bi-check-lg"></i> Salva Prodotto
                </button>
            </div>
        </div>
    </form>
</div>

<script>
const collarSizePresetsJs = @json(array_map(fn ($p) => ['size' => $p['size'], 'label' => \App\Support\CollarSizeOptions::label($p)], $collarSizePresets));
const leashSizePresetsJs = @json(array_map(fn ($p) => ['size' => $p['size'], 'label' => \App\Support\LeashSizeOptions::label($p)], $leashSizePresets));
const harnessSizePresetsJs = @json(array_map(fn ($p) => ['size' => $p['size'], 'label' => \App\Support\HarnessSizeOptions::label($p)], $harnessSizePresets));
const sweaterSizesJs = @json($sweaterSizes);

function toggleCreateProductSizesBlock(show) {
    const block = document.getElementById('createProductSizesBlock');
    if (block) block.style.display = show ? 'block' : 'none';
}

function renderCreateSizeCheckboxes(mode) {
    const box = document.getElementById('createSizesCheckboxes');
    const hintCollar = document.getElementById('createCollarSizesHint');
    const hintLeash = document.getElementById('createLeashSizesHint');
    const hintHarness = document.getElementById('createHarnessSizesHint');
    if (mode === 'none') {
        toggleCreateProductSizesBlock(false);
        if (box) box.innerHTML = '';
        return;
    }
    toggleCreateProductSizesBlock(true);
    if (!box) return;
    const isCatalog = mode === 'collar' || mode === 'leash' || mode === 'harness';
    const items = mode === 'collar'
        ? collarSizePresetsJs
        : (mode === 'leash'
            ? leashSizePresetsJs
            : (mode === 'harness' ? harnessSizePresetsJs : sweaterSizesJs.map(s => ({ size: s, label: s }))));
    box.innerHTML = items.map(item => `
        <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;font-size:14px;">
            <input type="checkbox" name="sizes[]" value="${item.size}" class="create-size-cb">
            ${isCatalog
                ? `<span style="font-size:13px;line-height:1.35;">${item.label}</span>`
                : `<span style="min-width:32px;height:28px;padding:0 8px;border:1.5px solid #ddd;border-radius:4px;font-size:12px;font-weight:600;display:inline-flex;align-items:center;justify-content:center;">${item.size}</span>`}
        </label>
    `).join('');
    if (hintCollar) hintCollar.style.display = mode === 'collar' ? 'block' : 'none';
    if (hintLeash) hintLeash.style.display = mode === 'leash' ? 'block' : 'none';
    if (hintHarness) hintHarness.style.display = mode === 'harness' ? 'block' : 'none';
    syncCreateCollarPhotoUi();
}

function syncCreateCollarPhotoUi() {
    const select = document.getElementById('createProductCategory');
    const mode = select ? createProductCategorySizeMode(select) : 'sweater';
    const perSize = mode === 'collar' || mode === 'harness';
    const hint = document.getElementById('createPerSizeImgHint');
    if (hint) hint.style.display = perSize ? 'inline' : 'none';
    document.querySelectorAll('.create-color-flat-imgs').forEach(el => {
        el.style.display = perSize ? 'none' : 'block';
    });
    document.querySelectorAll('.create-per-size-imgs-wrap').forEach(el => {
        el.style.display = perSize ? 'block' : 'none';
    });
    document.querySelectorAll('.create-per-size-imgs-collar').forEach(el => {
        el.style.display = mode === 'collar' ? 'block' : 'none';
    });
    document.querySelectorAll('.create-per-size-imgs-harness').forEach(el => {
        el.style.display = mode === 'harness' ? 'block' : 'none';
    });
    if (!perSize) return;
    const active = [...document.querySelectorAll('#createSizesCheckboxes .create-size-cb:checked')].map(cb => cb.value);
    const scope = mode === 'collar' ? '.create-per-size-imgs-collar' : '.create-per-size-imgs-harness';
    document.querySelectorAll(`${scope} .per-size-img-block`).forEach(block => {
        block.style.display = active.includes(block.dataset.sizeCode) ? 'block' : 'none';
    });
}

function categoryHasNoSizes(selectEl) {
    const ids = (selectEl?.dataset.noSizeCategoryIds || '').split(',').filter(Boolean);
    return ids.includes(String(selectEl?.value || ''));
}

function createProductCategorySizeMode(selectEl) {
    if (categoryHasNoSizes(selectEl)) return 'none';
    const val = selectEl?.value;
    const collarId = selectEl?.dataset.collarCategoryId;
    const leashId = selectEl?.dataset.leashCategoryId;
    const harnessId = selectEl?.dataset.harnessCategoryId;
    if (collarId && val === collarId) return 'collar';
    if (leashId && val === leashId) return 'leash';
    if (harnessId && val === harnessId) return 'harness';
    return 'sweater';
}

document.getElementById('createProductCategory')?.addEventListener('change', function () {
    renderCreateSizeCheckboxes(createProductCategorySizeMode(this));
});
document.getElementById('createSizesCheckboxes')?.addEventListener('change', (e) => {
    if (e.target.classList.contains('create-size-cb')) syncCreateCollarPhotoUi();
});
syncCreateCollarPhotoUi();

const _createFilesMap = {}; // slug -> { files: File[], input: HTMLInputElement }

function toggleColorImg(cb) {
    const slug = cb.dataset.color
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-|-$/g, '');
    const box = document.getElementById('colorImg_' + slug);
    if (box) box.style.display = cb.checked ? 'block' : 'none';
    if (!cb.checked && box) {
        const fi = box.querySelector('input[type=file]');
        if (fi) fi.value = '';
        const previews = document.getElementById('createColorPreviews_' + slug);
        if (previews) previews.innerHTML = '';
        delete _createFilesMap[slug];
    }
}

function previewCreateColorImgs(input, slug) {
    if (!_createFilesMap[slug]) _createFilesMap[slug] = { files: [], input };
    Array.from(input.files).forEach(f => _createFilesMap[slug].files.push(f));
    _rebuildCreatePreview(slug);
}

function _rebuildCreatePreview(slug) {
    const state = _createFilesMap[slug];
    if (!state) return;
    const { files, input } = state;
    // Sync input.files via DataTransfer so the form submits all accumulated files
    const dt = new DataTransfer();
    files.forEach(f => dt.items.add(f));
    input.files = dt.files;
    // Rebuild preview UI
    const container = document.getElementById('createColorPreviews_' + slug);
    if (!container) return;
    container.innerHTML = '';
    files.forEach((file, idx) => {
        const reader = new FileReader();
        reader.onload = e => {
            const wrap = document.createElement('div');
            wrap.style.cssText = 'position:relative;display:inline-block;';
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText = 'width:72px;height:72px;object-fit:cover;border-radius:6px;border:1px solid #ddd;';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.innerHTML = '&times;';
            btn.style.cssText = 'position:absolute;top:-7px;right:-7px;background:#e53935;color:#fff;border:none;border-radius:50%;width:20px;height:20px;font-size:11px;cursor:pointer;line-height:1;padding:0;';
            btn.onclick = () => { _createFilesMap[slug].files.splice(idx, 1); _rebuildCreatePreview(slug); };
            wrap.appendChild(img);
            wrap.appendChild(btn);
            container.appendChild(wrap);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endsection

