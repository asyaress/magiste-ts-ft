{{-- Judul section seragam: label kecil (opsional) → judul → deskripsi singkat di bawahnya. --}}
<div class="sec-title sec-head text-center">
    @if(!empty($kicker))<div class="sub-title"><h5>{{ $kicker }}</h5></div>@endif
    <h2>{{ $title }}</h2>
    @if(!empty($lead))<p class="sec-lead">{{ $lead }}</p>@endif
</div>
