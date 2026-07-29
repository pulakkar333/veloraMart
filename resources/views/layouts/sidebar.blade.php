<div class="c-sidebar c-sidebar-dark c-sidebar-fixed c-sidebar-lg-show {{ request()->routeIs('app.pos.*') ? 'c-sidebar-minimized' : '' }}" id="sidebar">
    <div class="c-sidebar-brand d-md-down-none">
    <a href="{{ route('home') }}" class="text-decoration-none">
        <div class="c-sidebar-brand-full text-center">
            <span style="
                font-size: 24px;
                font-weight: 700;
                color: #28a745;
                letter-spacing: 1px;
                text-transform: uppercase;
                font-family: 'Poppins', sans-serif;
            ">
                Grocery <span style="color:#ffffff;">Shop</span>
            </span>
        </div>

        <div class="c-sidebar-brand-minimized text-center">
            <span style="
                font-size: 22px;
                font-weight: 700;
                color: #28a745;
                font-family: 'Poppins', sans-serif;
            ">
                GS
            </span>
        </div>
    </a>
</div>
    <ul class="c-sidebar-nav">
        @include('layouts.menu')
        <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
            <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
        </div>
        <div class="ps__rail-y" style="top: 0px; height: 692px; right: 0px;">
            <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 369px;"></div>
        </div>
    </ul>
    <button class="c-sidebar-minimizer c-class-toggler" type="button" data-target="_parent" data-class="c-sidebar-minimized"></button>
</div>
