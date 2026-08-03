<style>
    /* ===== PREMIUM BLACK SIDEBAR ===== */
    .c-sidebar {
        background-color: #0b0b0b !important;
        /* deep black base */
        border-right: 1px solid #1a1a1a !important;
    }

    /* Brand / Logo area */
    .c-sidebar-brand {
        background-color: #0b0b0b !important;
        border-bottom: 1px solid #1a1a1a;
        padding: 1rem 0.75rem;
    }

    /* Main navigation container */
    .c-sidebar-nav {
        background-color: #0b0b0b !important;
    }

    /* All nav links */
    .c-sidebar-nav .c-sidebar-nav-link {
        color: #b0b0b0 !important;
        font-weight: 400;
        transition: background-color 0.25s ease, color 0.25s ease, border-color 0.25s ease;
        border-left: 3px solid transparent;
        padding: 0.75rem 1rem;
    }

    .c-sidebar-nav .c-sidebar-nav-link:hover {
        background-color: #1a1a1a !important;
        color: #ffffff !important;
        border-left-color: #ffffff;
    }

    .c-sidebar-nav .c-sidebar-nav-link.c-active {
        background-color: #1e1e1e !important;
        color: #ffffff !important;
        border-left-color: #ffffff;
        font-weight: 500;
    }

    /* Dropdown toggle */
    .c-sidebar-nav .c-sidebar-nav-dropdown-toggle {
        color: #b0b0b0 !important;
    }
    .c-sidebar-nav .c-sidebar-nav-dropdown-toggle:hover {
        color: #ffffff !important;
    }

    /* Dropdown items container */
    .c-sidebar-nav .c-sidebar-nav-dropdown-items {
        background-color: #0b0b0b !important;
        border-left: 1px solid #1a1a1a;
    }

    /* Sub‑items (indentation) */
    .c-sidebar-nav .c-sidebar-nav-dropdown-items .c-sidebar-nav-link {
        padding-left: 2.5rem !important;
        border-left: 2px solid transparent;
    }
    .c-sidebar-nav .c-sidebar-nav-dropdown-items .c-sidebar-nav-link:hover {
        background-color: #161616 !important;
        border-left-color: #ffffff;
    }
    .c-sidebar-nav .c-sidebar-nav-dropdown-items .c-sidebar-nav-link.c-active {
        background-color: #161616 !important;
        border-left-color: #ffffff;
    }

    /* Icons */
    .c-sidebar-nav .c-sidebar-nav-icon {
        color: #8a8a8a !important;
        transition: color 0.25s ease;
    }
    .c-sidebar-nav .c-sidebar-nav-link:hover .c-sidebar-nav-icon,
    .c-sidebar-nav .c-sidebar-nav-link.c-active .c-sidebar-nav-icon {
        color: #ffffff !important;
    }

    /* Dropdown open state – highlight parent */
    .c-sidebar-nav .c-sidebar-nav-dropdown.c-show > .c-sidebar-nav-dropdown-toggle {
        color: #ffffff !important;
        background-color: #141414 !important;
    }

    /* Scrollbar styling (for the default ps‑scrollbar) */
    .c-sidebar .ps__rail-y {
        background-color: transparent !important;
    }
    .c-sidebar .ps__thumb-y {
        background-color: #333 !important;
        border-radius: 8px !important;
    }
    .c-sidebar .ps__thumb-y:hover {
        background-color: #555 !important;
    }

    /* Minimized mode – keep brand background consistent */
    .c-sidebar-minimized .c-sidebar-brand {
        background-color: #0b0b0b !important;
    }
</style>

<!-- ===== SIDEBAR CONTAINER ===== -->
<div class="c-sidebar c-sidebar-dark c-sidebar-fixed c-sidebar-lg-show {{ request()->routeIs('app.pos.*') ? 'c-sidebar-minimized' : '' }}" id="sidebar">
    <div class="c-sidebar-brand d-md-down-none">
        <a href="{{ route('home') }}" class="text-decoration-none">
            <div class="c-sidebar-brand-full text-center">
                <span style="
                    font-size: 24px;
                    font-weight: 700;
                    color: #168b31;
                    letter-spacing: 1px;
                    text-transform: uppercase;
                    font-family: 'Poppins', sans-serif;
                ">
                    VELORA <span style="color:#ffffff;">STORE</span>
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
        <!-- (Perfect Scrollbar elements remain as they are) -->
        <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
            <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
        </div>
        <div class="ps__rail-y" style="top: 0px; height: 692px; right: 0px;">
            <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 369px;"></div>
        </div>
    </ul>

    <button class="c-sidebar-minimizer c-class-toggler" type="button" data-target="_parent" data-class="c-sidebar-minimized"></button>
</div>
