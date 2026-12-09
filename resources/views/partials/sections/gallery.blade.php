<!--Start Gallery Area-->
<section class="gallery-area" id="{{ $section->slug }}">
    <div class="container">
        @include('partials.sec-head', ['kicker' => 'Galeri', 'title' => $section->title, 'lead' => $section->subtitle])

        @php
            $galleryCats = $section->items->filter(fn ($i) => $i->category_label)->unique('filter_key')->pluck('category_label', 'filter_key');
        @endphp
        @if(!empty($listing) && $galleryCats->count() > 1)
            <ul class="post-filter gallery-filter" aria-label="Filter kategori galeri">
                <li class="active" data-filter="*"><button type="button" class="filter-text">Semua</button></li>
                @foreach($galleryCats as $key => $label)
                    <li data-filter=".{{ $key }}"><button type="button" class="filter-text">{{ $label }}</button></li>
                @endforeach
            </ul>
        @endif

        <div class="row masonary-layout filter-layout">
            @forelse($section->items as $item)
                <div class="{{ $item->col_classes }} {{ $item->filter_key }}">
                    <div class="single-gallery-item">
                        <div class="img-holder">
                            <img loading="lazy" decoding="async" src="{{ $item->image_url }}" alt="{{ $item->image_alt ?? $item->title }}">
                            <div class="overlay-button">
                                <a href="{{ $item->overlay_url }}" class="lightbox-image" data-fancybox="galeri" data-caption="{{ $item->title }}">
                                    <span class="{{ $item->icon_class }} {{ $item->icon_color_class }}"></span>
                                </a>
                            </div>
                        </div>
                        <div class="title-holder">
                            @if($item->category_label)
                                <p>{{ $item->category_label }}</p>
                            @endif
                            <h3>{{ $item->title }}</h3>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">Belum ada item galeri.</p>
                </div>
            @endforelse
        </div>

        @if(empty($listing) && $section->button_text && $section->button_url)
            <div class="row">
                <div class="col-xl-12">
                    <div class="gallery_viewmore_button text-center">
                        <a class="btn-one" href="{{ $section->button_url }}">
                            <span class="txt">
                                {{ $section->button_text }}
                                <i class="flaticon-right-arrow-1 arrow1"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
<!--End Gallery Area-->
