<!-- Mobile Menu  -->
<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><span class="icon fa fa-times-circle"></span></div>

    <nav class="menu-box">
        <div class="nav-logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logots.jpg') }}" alt="S2 Teknik Sipil UNMUL" style="height:56px;width:auto">
            </a>
        </div>
        <div class="menu-outer">
            <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
        </div>
        <!--Social Links-->
        <div class="social-links">
            <ul class="clearfix">
                @foreach(['facebook' => 'facebook-square', 'twitter' => 'twitter-square', 'instagram' => 'instagram', 'youtube' => 'youtube-square', 'linkedin' => 'linkedin-square'] as $net => $ic)
                    @if(!empty($site['sosial'][$net]))
                        <li><a href="{{ $site['sosial'][$net] }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($net) }}"><span class="fa fa-{{ $ic }}"></span></a></li>
                    @endif
                @endforeach
            </ul>
        </div>
    </nav>
</div>
<!-- End Mobile Menu -->
