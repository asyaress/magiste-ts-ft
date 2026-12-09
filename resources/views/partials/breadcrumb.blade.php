{{-- Param: $title, $parent (opsional: [label, url]), $banner (opsional) --}}
<section class="breadcrumb-area" style="background-image: url('{{ $banner ?? asset('assets/images/breadcrumb/breadcrumb-1.jpg') }}');">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="inner-content">
                    <div class="title mt-20"><h2>{{ $title }}</h2></div>
                    <div class="breadcrumb-menu">
                        <ul>
                            <li><a href="{{ url('/') }}">Beranda</a></li>
                            @isset($parent)
                                <li><span class="fa fa-angle-right"></span></li>
                                <li><a href="{{ $parent[1] }}">{{ $parent[0] }}</a></li>
                            @endisset
                            <li><span class="fa fa-angle-right"></span></li>
                            <li class="active">{{ \Illuminate\Support\Str::limit($title, 60) }} <i class="flaticon-right-arrow-1 arrow1"></i></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
