{{-- Tautan profil dosen sebagai ikon bulat (dengan tooltip). Param: $t (Teacher) --}}
@php
    $links = array_filter([
        $t->profile_url ? ['url' => $t->profile_url, 'icon' => 'fa-user', 'label' => str_contains($t->profile_url, 'sinta') ? 'Profil SINTA' : 'Profil dosen'] : null,
        $t->scholar_url ? ['url' => $t->scholar_url, 'icon' => 'fa-graduation-cap', 'label' => 'Google Scholar'] : null,
        $t->website_url ? ['url' => $t->website_url, 'icon' => 'fa-globe', 'label' => 'Situs web'] : null,
    ]);
@endphp
@if($links)
    <div class="dosen-links">
        @foreach($links as $l)
            <a href="{{ $l['url'] }}" target="_blank" rel="noopener" title="{{ $l['label'] }}" aria-label="{{ $l['label'] }} — {{ $t->name }}"><i class="fa {{ $l['icon'] }}" aria-hidden="true"></i></a>
        @endforeach
    </div>
@endif
