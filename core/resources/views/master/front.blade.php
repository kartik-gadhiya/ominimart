<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    @if (url()->current() == route('front.index'))
        <title>@yield('hometitle')</title>
    @else
        <title>{{ $setting->title }} -@yield('title')</title>
    @endif

    <!-- SEO Meta Tags-->
    @if (url()->current() == route('front.index'))
        <meta name="author" content="GeniusDevs">
        <meta name="distribution" content="web">
        <meta name="description" content="{{ $setting->meta_description }}">
        <meta name="keywords" content="{{ $setting->meta_keywords }}">
        <meta name="image" content="{{ url('/core/public/storage/images/' . $setting->meta_image) }}">
        <meta property="og:title" content="{{ $setting->title }}">
        <meta property="og:description" content="{{ $setting->meta_description }}">
        <meta property="og:image" content="{{ url('/core/public/storage/images/' . $setting->meta_image) }}">
        <meta property="og:image:secure_url"
            content="{{ url('/core/public/storage/images/' . $setting->meta_image) }}" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="627" />
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:site_name" content="{{ $setting->title }}">
        <meta property="og:type" content="website">
    @else
        @yield('meta')
    @endif

    <!-- Mobile Specific Meta Tag-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <!-- Favicon Icons-->
    <link rel="icon" type="image/png" href="{{ url('/core/public/storage/images/' . $setting->favicon) }}">
    <link rel="apple-touch-icon" href="{{ url('/core/public/storage/images/' . $setting->favicon) }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ url('/core/public/storage/images/' . $setting->favicon) }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ url('/core/public/storage/images/' . $setting->favicon) }}">
    <link rel="apple-touch-icon" sizes="167x167" href="{{ url('/core/public/storage/images/' . $setting->favicon) }}">

    <!-- Vendor Styles including: Bootstrap, Font Icons, Plugins, etc.-->
    <link rel="stylesheet" media="screen" href="{{ asset('assets/front/css/plugins.min.css') }}">

    @yield('styleplugins')

    <link id="mainStyles" rel="stylesheet" media="screen" href="{{ asset('assets/front/css/styles.min.css') }}">
    <link id="mainStyles" rel="stylesheet" media="screen" href="{{ asset('assets/front/css/footer.css') }}">

    <link id="mainStyles" rel="stylesheet" media="screen" href="{{ asset('assets/front/css/responsive.css') }}">
    <!-- Color css -->
    <link
        href="{{ asset('assets/front/css/color.php?primary_color=') . str_replace('#', '', $setting->primary_color) }}"
        rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    @yield('css')

    <!-- Modernizr-->
    <script src="{{ asset('assets/front/js/modernizr.min.js') }}"></script>

    @if (DB::table('languages')->where('is_default', 1)->first()->rtl == 1)
        <link rel="stylesheet" href="{{ asset('assets/front/css/rtl.css') }}">
    @endif
    <style>
        {{ $setting->custom_css }}
    </style>
    {{-- Google AdSense Start --}}
    @if ($setting->is_google_adsense == '1')
        {!! $setting->google_adsense !!}
    @endif
    {{-- Google AdSense End --}}

    {{-- Google AnalyTics Start --}}
    @if ($setting->is_google_analytics == '1')
        {!! $setting->google_analytics !!}
    @endif
    {{-- Google AnalyTics End --}}

    {{-- Facebook pixel  Start --}}
    @if ($setting->is_facebook_pixel == '1')
        {!! $setting->facebook_pixel !!}
    @endif
    {{-- Facebook pixel End --}}

</head>
<!-- Body-->

<body
    class="
@if ($setting->theme == 'theme1') body_theme1
@elseif($setting->theme == 'theme2')
body_theme2
@elseif($setting->theme == 'theme3')
body_theme3
@elseif($setting->theme == 'theme4')
body_theme4 @endif
">
    @if ($setting->is_loader == 1)
        <!-- Preloader Start -->
        @if ($setting->is_loader == 1)
            <div id="preloader">
                <img src="{{ url('/core/public/storage/images/' . $setting->loader) }}" alt="{{ __('Loading...') }}">
            </div>
        @endif

        <!-- Preloader endif -->
    @endif

    <!-- Header-->

    <header class="site-header navbar-sticky">
        <div class="menu-top-area">
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <div class="t-m-s-a">
                            <a class="track-order-link" href="{{ route('front.order.track') }}"><i class="icon-map-pin"></i>{{ __('Track Order') }}</a>
                            <a class="track-order-link compare-mobile d-lg-none" href="{{ route('fornt.compare.index') }}">{{ __('Compare') }}</a>
                        </div>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="t-m-s-a">
                            <a class="track-order-link">{{ __('mfussion.com - venture of takeit2day.com, perfume people since 2014.') }}</a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="right-area">
                            <a class="track-order-link wishlist-mobile d-inline-block d-lg-none" href="{{ route('user.wishlist.index') }}"><i class="icon-heart"></i>{{ __('Wishlist') }}</a>
                            {{-- <div class="t-h-dropdown ">
                                <a class="main-link" href="#">{{ __('Language') }}<i
                                        class="icon-chevron-down"></i></a>
                                <div class="t-h-dropdown-menu">
                                    @foreach (DB::table('languages')->whereType('Website')->get() as $language)
                                        <a class="{{ Session::get('language') == $language->id ? 'active' : ($language->is_default == 1 && !Session::has('language') ? 'active' : '') }}"
                                            href="{{ route('front.language.setup', $language->id) }}"><i
                                                class="icon-chevron-right pr-2"></i>{{ $language->language }}</a>
                                    @endforeach
                                </div>
                            </div> --}}


                            <div class="t-h-dropdown ">
                                <a class="main-link" href="#">{{ __('Currency') }}<i
                                        class="icon-chevron-down"></i></a>
                                <div class="t-h-dropdown-menu">
                                    @foreach (DB::table('currencies')->get() as $currency)
                                        <a class="{{ Session::get('currency') == $currency->id ? 'active' : ($currency->is_default == 1 && !Session::has('currency') ? 'active' : '') }}"
                                            href="{{ route('front.currency.setup', $currency->id) }}"><i
                                                class="icon-chevron-right pr-2"></i>{{ $currency->name }}</a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="login-register ">
                                @if (!Auth::user())
                                    <a class="track-order-link mr-0" href="{{ route('user.login') }}">
                                        {{ __('Login') }}
                                    </a>
                                @else
                                    <div class="t-h-dropdown">
                                        <div class="main-link">
                                            <i class="icon-user pr-2"></i> <span
                                                class="text-label">{{ Auth::user()->first_name }}</span>
                                        </div>
                                        <div class="t-h-dropdown-menu">
                                            <a href="{{ route('user.dashboard') }}"><i
                                                    class="icon-chevron-right pr-2"></i>{{ __('Dashboard') }}</a>
                                            <a href="{{ route('user.logout') }}"><i
                                                    class="icon-chevron-right pr-2"></i>{{ __('Logout') }}</a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar-->
        <div class="topbar">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between">
                            <!-- Logo-->
                            <div class="site-branding"><a class="site-logo align-self-center"
                                    href="{{ route('front.index') }}"><img
                                        src="{{ url('/core/public/storage/images/' . $setting->logo) }}"
                                        alt="{{ $setting->title }}"></a></div>
                            <!-- Search / Categories-->
                            <div class="search-box-wrap d-none d-lg-block d-flex">
                                <div class="search-box-inner align-self-center">
                                    <div class="search-box d-flex">
                                        {{-- <select name="category" id="category_select" class="categoris">
                                            <option value="">{{ __('All') }}</option>
                                            @foreach (DB::table('categories')->whereStatus(1)->get() as $category)
                                                <option value="{{ $category->slug }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select> --}}
                                        <form class="input-group" id="header_search_form"
                                            action="{{ route('front.catalog') }}" method="get">
                                            <input type="hidden" name="category" value=""
                                                id="search__category">
                                            <span class="input-group-btn">
                                                <button type="submit"><i class="icon-search"></i></button>
                                            </span>
                                            <input class="form-control" type="text"
                                                data-target="{{ route('front.search.suggest') }}"
                                                id="__product__search" name="search"
                                                placeholder="{{ __('Search by product name') }}">
                                            <div class="serch-result d-none">
                                                {{-- search result --}}
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <span class="d-block d-lg-none close-m-serch"><i class="icon-x"></i></span>
                            </div>
                            <!-- Toolbar-->
                            <div class="toolbar d-flex">

                                <div class="toolbar-item close-m-serch visible-on-mobile"><a href="#">
                                        <div>
                                            <i class="icon-search"></i>
                                        </div>
                                    </a>
                                </div>
                                <div class="toolbar-item visible-on-mobile mobile-menu-toggle"><a href="#">
                                        <div><i class="icon-menu"></i><span
                                                class="text-label">{{ __('Menu') }}</span></div>
                                    </a>
                                </div>

                                <div class="toolbar-item hidden-on-mobile"><a
                                        href="{{ route('fornt.compare.index') }}">
                                        <div><span class="compare-icon"><i class="icon-repeat"></i><span
                                                    class="count-label compare_count">{{ Session::has('compare') ? count(Session::get('compare')) : '0' }}</span></span><span
                                                class="text-label">{{ __('Compare') }}</span></div>
                                    </a>
                                </div>
                                @if (Auth::check())
                                    <div class="toolbar-item hidden-on-mobile"><a
                                            href="{{ route('user.wishlist.index') }}">
                                            <div><span class="compare-icon"><i class="icon-heart"></i><span
                                                        class="count-label wishlist_count">{{ Auth::user()->wishlists->count() }}</span></span><span
                                                    class="text-label">{{ __('Wishlist') }}</span></div>
                                        </a>
                                    </div>
                                @else
                                    <div class="toolbar-item hidden-on-mobile"><a
                                            href="{{ route('user.wishlist.index') }}">
                                            <div><span class="compare-icon"><i class="icon-heart"></i></span><span
                                                    class="text-label">{{ __('Wishlist') }}</span></div>
                                        </a>
                                    </div>
                                @endif
                                <div class="toolbar-item"><a href="{{ route('front.cart') }}">
                                        <div><span class="cart-icon"><i class="icon-shopping-cart"></i><span
                                                    class="count-label cart_count">{{ Session::has('cart') ? count(Session::get('cart')) : '0' }}
                                                </span></span><span class="text-label">{{ __('Cart') }}</span>
                                        </div>
                                    </a>
                                    <div class="toolbar-dropdown cart-dropdown widget-cart  cart_view_header"
                                        id="header_cart_load" data-target="{{ route('front.header.cart') }}">
                                        @include('includes.header_cart')
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile Menu-->
                            <div class="mobile-menu">
                                <!-- Slideable (Mobile) Menu-->
                                <div class="mm-heading-area">
                                    <h4>{{ __('Navigation') }}</h4>
                                    <div class="toolbar-item visible-on-mobile mobile-menu-toggle mm-t-two">
                                        <a href="#">
                                            <div> <i class="icon-x"></i></div>
                                        </a>
                                    </div>
                                </div>
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item" role="presentation99">
                                        <span class="active" id="mmenu-tab" data-bs-toggle="tab"
                                            data-bs-target="#mmenu" role="tab" aria-controls="mmenu"
                                            aria-selected="true">{{ __('Menu') }}</span>
                                    </li>
                                    <li class="nav-item" role="presentation99">
                                        <span class="" id="mcat-tab" data-bs-toggle="tab"
                                            data-bs-target="#mcat" role="tab" aria-controls="mcat"
                                            aria-selected="false">{{ __('Category') }}</span>
                                    </li>

                                </ul>
                                <div class="tab-content p-0">
                                    <div class="tab-pane fade show active" id="mmenu" role="tabpanel"
                                        aria-labelledby="mmenu-tab">
                                        <nav class="slideable-menu">
                                            <ul>
                                                <li class="{{ request()->routeIs('front.index') ? 'active' : '' }}"><a
                                                        href="{{ route('front.index') }}"><i
                                                            class="icon-chevron-right"></i>{{ __('Home') }}</a>
                                                </li>
                                                @if ($setting->is_shop == 1)
                                                    <li
                                                        class="{{ request()->routeIs('front.catalog*') ? 'active' : '' }}">
                                                        <a href="{{ route('front.catalog') }}"><i
                                                                class="icon-chevron-right"></i>{{ __('Shop') }}</a>
                                                    </li>
                                                @endif
                                                @if ($setting->is_campaign == 1)
                                                    <li
                                                        class="{{ request()->routeIs('front.campaign') ? 'active' : '' }}">
                                                        <a href="{{ route('front.campaign') }}"><i
                                                                class="icon-chevron-right"></i>{{ __('Campaign') }}</a>
                                                    </li>
                                                @endif
                                                @if ($setting->is_brands == 1)
                                                    <li
                                                        class="{{ request()->routeIs('front.brand') ? 'active' : '' }}">
                                                        <a href="{{ route('front.brand') }}"><i
                                                                class="icon-chevron-right"></i>{{ __('Brand') }}</a>
                                                    </li>
                                                @endif

                                                @if ($setting->is_blog == 1)
                                                    <li
                                                        class="{{ request()->routeIs('front.blog*') ? 'active' : '' }}">
                                                        <a href="{{ route('front.blog') }}"><i
                                                                class="icon-chevron-right"></i>{{ __('Blog') }}</a>
                                                    </li>
                                                @endif
                                                <li class="t-h-dropdown">
                                                    <a class="" href="#"><i
                                                            class="icon-chevron-right"></i>{{ __('Pages') }} <i
                                                            class="icon-chevron-down"></i></a>
                                                    <div class="t-h-dropdown-menu">
                                                        @if ($setting->is_faq == 1)
                                                            <a class="{{ request()->routeIs('front.faq*') ? 'active' : '' }}"
                                                                href="{{ route('front.faq') }}"><i
                                                                    class="icon-chevron-right pr-2"></i>{{ __('Faq') }}</a>
                                                        @endif
                                                        @foreach (DB::table('pages')->wherePos(0)->orwhere('pos', 2)->get() as $page)
                                                            <a class="{{ request()->url() == route('front.page', $page->slug) ? 'active' : '' }} "
                                                                href="{{ route('front.page', $page->slug) }}"><i
                                                                    class="icon-chevron-right pr-2"></i>{{ $page->title }}</a>
                                                        @endforeach
                                                    </div>
                                                </li>

                                                @if ($setting->is_contact == 1)
                                                    <li
                                                        class="{{ request()->routeIs('front.contact') ? 'active' : '' }}">
                                                        <a href="{{ route('front.contact') }}"><i
                                                                class="icon-chevron-right"></i>{{ __('Contact') }}</a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </nav>
                                    </div>
                                    <div class="tab-pane fade" id="mcat" role="tabpanel"
                                        aria-labelledby="mcat-tab">
                                        <nav class="slideable-menu">
                                            @include('includes.mobile-category')

                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Navbar-->
        <div class="navbar">
            <div class="container">
                <div class="row g-3 w-100">
                    @if ($setting->is_show_category == 1)
                        <div class="col-lg-3">
                            @include('includes.categories')
                        </div>
                    @endif
                    <div class="col-lg-9 d-flex justify-content-between">
                        <div class="nav-inner">
                            @include('master.inc.site-menu')
                        </div>
                        @php
                            $free_shipping = DB::table('shipping_services')
                                ->whereStatus(1)
                                ->whereIsCondition(1)
                                ->first();
                        @endphp

                    </div>
                </div>
            </div>
        </div>

    </header>
    <!-- Page Content-->
    @yield('content')

    <!--    announcement banner section start   -->
    <a class="announcement-banner" href="#announcement-modal"></a>
    <div id="announcement-modal" class="mfp-hide white-popup">
        @if ($setting->announcement_type == 'newletter')
            <div class="announcement-with-content">
                <div class="left-area">
                    <img src="{{ url('/core/public/storage/images/' . $setting->announcement) }}" alt="">
                </div>
                <div class="right-area">
                    <h3 class="">{{ $setting->announcement_title }}</h3>
                    <p>{{ $setting->announcement_details }}</p>
                    <form class="subscriber-form" action="{{ route('front.subscriber.submit') }}" method="post">
                        @csrf
                        <div class="input-group">
                            <input class="form-control" type="email" name="email"
                                placeholder="{{ __('Your e-mail') }}">
                            <span class="input-group-addon"><i class="icon-mail"></i></span>
                        </div>
                        <div aria-hidden="true">
                            <input type="hidden" name="b_c7103e2c981361a6639545bd5_1194bb7544" tabindex="-1">
                        </div>

                        <button class="btn btn-primary btn-block mt-2" type="submit">
                            <span>{{ __('Subscribe') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ $setting->announcement_link }}">
                <img src="{{ url('/core/public/storage/images/' . $setting->announcement) }}" alt="">
            </a>
        @endif


    </div>
    <!--    announcement banner section end   -->

    <!-- Site Footer old with laravel blade-->
    {{-- <footer class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <!-- Contact Info-->
                    <section class="widget widget-light-skin">
                        <h3 class="widget-title">{{ __('Get In Touch') }}</h3>
                        <p class="mb-1"><strong>{{ __('Address') }}: </strong> {{ $setting->footer_address }}</p>
                        <p class="mb-1"><strong>{{ __('Phone') }}: </strong> {{ $setting->footer_phone }}</p>
                        <p class="mb-1"><strong>{{ __('Email') }}: </strong> {{ $setting->footer_email }}</p>
                        <ul class="list-unstyled text-sm">
                            <li><span class=""><strong>{{ $setting->working_days_from_to }}:
                                    </strong></span>{{ $setting->friday_start }} - {{ $setting->friday_end }}</li>
                        </ul>
                        @php
                            $links = json_decode($setting->social_link, true)['links'];
                            $icons = json_decode($setting->social_link, true)['icons'];

                        @endphp
                        <div class="footer-social-links">
                            @foreach ($links as $link_key => $link)
                                <a href="{{ $link }}"><span><i
                                            class="{{ $icons[$link_key] }}"></i></span></a>
                            @endforeach
                        </div>
                    </section>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <!-- Customer Info-->
                    <div class="widget widget-links widget-light-skin">
                        <h3 class="widget-title">{{ __('Usefull Links') }}</h3>
                        <ul>
                            @if ($setting->is_faq == 1)
                                <li>
                                    <a class="" href="{{ route('front.faq') }}">{{ __('Faq') }}</a>
                                </li>
                            @endif
                            @foreach (DB::table('pages')->wherePos(2)->orwhere('pos', 1)->get() as $page)
                                <li><a href="{{ route('front.page', $page->slug) }}">{{ $page->title }}</a></li>
                            @endforeach

                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <!-- Subscription-->
                    <section class="widget">
                        <h3 class="widget-title">{{ __('Newsletter') }}</h3>
                        <form class="row subscriber-form" action="{{ route('front.subscriber.submit') }}"
                            method="post">
                            @csrf
                            <div class="col-sm-12">
                                <div class="input-group">
                                    <input class="form-control" type="email" name="email"
                                        placeholder="{{ __('Your e-mail') }}">
                                    <span class="input-group-addon"><i class="icon-mail"></i></span>
                                </div>
                                <div aria-hidden="true">
                                    <input type="hidden" name="b_c7103e2c981361a6639545bd5_1194bb7544"
                                        tabindex="-1">
                                </div>

                            </div>
                            <div class="col-sm-12">
                                <button class="btn btn-primary btn-block mt-2" type="submit">
                                    <span>{{ __('Subscribe') }}</span>
                                </button>
                            </div>
                            <div class="col-lg-12">
                                <p class="text-sm opacity-80 pt-2">
                                    {{ __('Subscribe to our Newsletter to receive early discount offers, latest news, sales and promo information.') }}
                                </p>
                            </div>
                        </form>
                        <div class="pt-3"><img class="d-block gateway_image"
                                src="{{ $setting->footer_gateway_img ? url('/core/public/storage/images/' . $setting->footer_gateway_img) : asset('system/resources/assets/images/placeholder.png') }}">
                        </div>
                    </section>
                </div>
            </div>
            <!-- Copyright-->
            <p class="footer-copyright"> {{ $setting->copy_right }}</p>
        </div>
    </footer> --}}
    <!-- Dynamic Footer with Laravel Blade -->
    {{-- <footer class="c-foot-main">
        <!-- Header Section -->
        <div class="c-foot-header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4 col-md-12 text-start">
                        <div class="c-foot-contact-item">
                            <div class="c-foot-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <p class="c-foot-contact-text">{{ __('Toll Free Customer Care') }}</p>
                                <p class="c-foot-contact-value">{{ $setting->footer_phone ?? '+91-7621000010' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="c-foot-logo">
                            @if($setting->logo)
                                <img src="{{ url('/core/public/storage/images/' . $setting->logo) }}" alt="{{ $setting->title }}" class="c-foot-logo-img">
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 text-end">
                        <div class="c-foot-contact-item">
                            <div class="c-foot-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <p class="c-foot-contact-text">{{ __('Need Live Support?') }}</p>
                                <p class="c-foot-contact-value">{{ $setting->footer_email ?? 'support@mfussion.com' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="c-foot-content">
            <div class="container">
                <div class="c-foot-divider">
                    <div class="c-foot-star c-foot-star-left">✦</div>
                    <hr class="c-foot-line" />
                    <div class="c-foot-star c-foot-star-right">✦</div>
                </div>
                <div class="row">
                    <!-- Address and Social Media -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        @if(!empty($setting->footer_map_embed_link))
                            <div class="c-foot-map" style="width: 300px; height: 200px; overflow: hidden;">
                                <div style="width: 100%; height: 100%;">
                                    {!! $setting->footer_map_embed_link !!}
                                </div>
                            </div>
                        @endif
                        <div class="c-foot-address">
                            <i class="fas fa-map-marker-alt c-foot-address-icon"></i>
                            <p class="c-foot-address-text">{{ $setting->footer_address ?? '83-Idlewood Ct., South San Francisco, California 94080' }}</p>
                        </div>
                        
                        <h5 class="c-foot-social-title">{{ __('FOLLOW US') }}</h5>
                        <div class="c-foot-social-icons">
                            @if(isset($setting->social_link))
                                @php
                                    $social_data = json_decode($setting->social_link, true);
                                    $links = $social_data['links'] ?? [];
                                    $icons = $social_data['icons'] ?? [];
                                @endphp
                                @foreach ($links as $link_key => $link)
                                    @if($link)
                                        <a href="{{ $link }}" class="c-foot-social-icon" target="_blank" rel="noopener">
                                            <i class="{{ $icons[$link_key] ?? 'fab fa-globe' }}"></i>
                                        </a>
                                    @endif
                                @endforeach
                            @else
                                <!-- Default social icons if no data available -->
                                <a href="#" class="c-foot-social-icon">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="c-foot-social-icon">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="c-foot-social-icon">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            @endif
                        </div>
                        
                        @if($setting->working_days_from_to && $setting->friday_start && $setting->friday_end)
                            <div class="c-foot-hours mt-3">
                                <h6 class="c-foot-hours-title">{{ __('Working Hours') }}</h6>
                                <p class="c-foot-hours-text">
                                    <strong>{{ $setting->working_days_from_to }}:</strong><br>
                                    {{ $setting->friday_start }} - {{ $setting->friday_end }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-2 col-md-6 mb-4">
                        <h5 class="c-foot-section-title">{{ __('QUICK LINKS') }}</h5>
                        <ul class="c-foot-links">
                            <li><a href="#">{{ __('Home') }}</a></li>
                            <li><a href="#">{{ __('Shop') }}</a></li>
                            <li><a href="#">{{ __('Blog') }}</a></li>
                            @if ($setting->is_faq == 1)
                                <li><a href="{{ route('front.faq') }}">{{ __('FAQ') }}</a></li>
                            @endif
                            <li><a href="#">{{ __('Contact') }}</a></li>
                        </ul>
                    </div>

                    <!-- Useful Links -->
                    <div class="col-lg-3 col-md-6 mb-4">
                        <!-- <h5 class="c-foot-section-title">{{ __('USEFUL LINKS') }}</h5> -->
                        <h5 class="c-foot-section-title">{{ __('') }}</h5>
                        <ul class="c-foot-links">
                            @foreach (DB::table('pages')->where('pos', 2)->orWhere('pos', 1)->get() as $page)
                                <li><a href="{{ route('front.page', $page->slug) }}">{{ $page->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Newsletter -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <h5 class="c-foot-section-title">{{ __('NEWSLETTER') }}</h5>
                        <p class="c-foot-newsletter-desc">
                            {{ __('Subscribe to our Newsletter to receive early discount offers, latest news, sales and promo information.') }}
                        </p>
                        
                        <form class="c-foot-newsletter-form" action="{{ route('front.subscriber.submit') }}" method="post">
                            @csrf
                            <div class="c-foot-input-group">
                                <input type="email" name="email" class="form-control c-foot-newsletter-input" 
                                    placeholder="{{ __('Enter your email address') }}" required>
                                <button type="submit" class="c-foot-submit-btn">
                                    <span>{{ __('Submit') }}</span>
                                </button>
                            </div>
                            <div aria-hidden="true">
                                <input type="hidden" name="b_c7103e2c981361a6639545bd5_1194bb7544" tabindex="-1">
                            </div>
                        </form>
                        
                        <!-- Payment Icons -->
                        <div class="c-foot-payment-section">
                            <h6 class="c-foot-payment-title">{{ __('We Accept') }}</h6>
                            <div class="c-foot-payment-icons">
                                @if($setting->footer_gateway_img)
                                    <img src="{{ url('/core/public/storage/images/' . $setting->footer_gateway_img) }}" 
                                        alt="{{ __('Payment Methods') }}" class="c-foot-payment-methods">
                                @else
                                    <!-- Default payment icons -->
                                    <img src="/placeholder.svg?height=30&width=50&text=VISA" alt="Visa" class="c-foot-payment-icon">
                                    <img src="/placeholder.svg?height=30&width=50&text=MC" alt="Mastercard" class="c-foot-payment-icon">
                                    <img src="/placeholder.svg?height=30&width=50&text=AMEX" alt="American Express" class="c-foot-payment-icon">
                                    <img src="/placeholder.svg?height=30&width=50&text=DISC" alt="Discover" class="c-foot-payment-icon">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="c-foot-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-12 text-center">
                        <p class="c-foot-copyright">
                            {{ $setting->copy_right ?? 'Copyright © ' . date('Y') . '. All rights reserved.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer> --}}
    <footer class="footer pt-4 pb-2">
    <div class="container">

        <!-- Header Row -->
        <div class="row text-center text-md-start align-items-center mb-3">
            <div class="col-md-4 mb-3">
                <div class="icon-boxx">
                <i class="bi bi-telephone-fill"></i>
                <div>
                    <small class="d-block">{{ __('Toll Free Customer Care') }}</small>
                    <strong>{{ $setting->footer_phone ?? '+91-7621000010' }}</strong>
                </div>
                </div>
            </div>
            <div class="col-md-4 text-center mb-3">
                <div class="logo">
                    <a href="{{ url('/') }}">
                        {{-- M<span>fussion</span> --}}
                        @if($setting->logo)
                            <img src="{{ url('/core/public/storage/images/' . $setting->logo) }}" alt="{{ $setting->title }}" class="c-foot-logo-img">
                        @endif
                    </a>
                </div>
            </div>
            <div class="col-md-4 text-md-end mb-3">
                <div class="icon-boxx justify-content-md-end">
                <i class="bi bi-envelope-fill"></i>
                <div>
                    <small class="d-block">{{ __('Need Live Support?') }}</small>
                    <strong>{{ $setting->footer_email ?? 'support@mfussion.com' }}</strong>
                </div>
                </div>
            </div>
        </div>

        <!-- Decorative Divider -->
        <div class="divider"></div>

        <!-- Middle Row -->
        <div class="row mt-4 text-center text-md-start">
        <div class="col-md-4 mb-4">
            {{-- <img src="{{ $setting->footer_map_embed_link ? asset('/core/public/storage/images/' . $setting->footer_map_embed_link) : 'https://via.placeholder.com/260x150.png?text=Map+Location' }}" class="img-fluid rounded mb-2" alt="Map"> --}}
             <div>
                {!! $setting->footer_map_embed_link !!}
            </div>
            <p><i class="bi bi-geo-alt-fill me-2"></i>{!! nl2br(e($setting->footer_address ?? '83-Idlewood Ct., South San Francisco, California 94080')) !!}</p>
            <div class="mt-3">
            <h6>{{ __('FOLLOW US') }}</h6>
            @php
                $social = json_decode($setting->social_link ?? '{}', true);
                $links = $social['links'] ?? [];
                $icons = $social['icons'] ?? [];
            @endphp
            @foreach($links as $index => $link)
                <a href="{{ $link }}" class="me-2"><i class="{{ $icons[$index] ?? 'bi bi-globe' }} fs-5"></i></a>
            @endforeach
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <h6 class="fw-bold">{{ __('QUICK LINKS') }}</h6>
            <div class="row">
            <div class="col-6">
                <ul class="list-unstyled">
                <li><a href="{{ url('/') }}">{{ __('Home') }}</a></li>
                {{-- <li><a href="{{ route('front.faq') }}">{{ __('FAQ') }}</a></li> --}}
                <li><a href="{{ route('front.catalog') }}">{{ __('Shop') }}</a></li>
                <li><a href="{{ route('front.blog') }}">{{ __('Blog') }}</a></li>
                <li><a href="{{ route('front.contact') }}">{{ __('Contact') }}</a></li>
                </ul>
            </div>
            <div class="col-6">
                <ul class="list-unstyled">
                @foreach(DB::table('pages')->whereIn('pos', [1, 2])->get() as $page)
                    <li><a href="{{ route('front.page', $page->slug) }}">{{ $page->title }}</a></li>
                @endforeach
                </ul>
            </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <h6 class="fw-bold">{{ __('NEWSLETTER') }}</h6>
            <form class="mb-3" method="POST" action="{{ route('front.subscriber.submit') }}">
            @csrf
            <input type="email" name="email" class="form-control mb-2" placeholder="{{ __('Enter your email address') }}" required>
            <button class="submit-btn" type="submit">{{ __('Submit') }}</button>
            </form>
            <div class="d-flex flex-wrap gap-2">
            @if($setting->footer_gateway_img)
                <img src="{{ asset('/core/public/storage/images/' . $setting->footer_gateway_img) }}" alt="Payment Methods" class="img-fluid">
            @endif
            </div>
        </div>
        </div>

        <!-- Bottom Note -->
        <div class="text-center mt-4 bottom-note">
        {!! $setting->copy_right ?? 'Copyright ©️ 2025. Mfussion.com, All rights reserved,
        Venture of Takeit2day.com, Powered by Himex Infotech.' !!}
        </div>
    </div>
    </footer>



    <!-- Back To Top Button-->
    <a class="scroll-to-top-btn" href="#">
        <i class="icon-chevron-up"></i>
    </a>
    <!-- Backdrop-->
    <div class="site-backdrop"></div>

    <!-- Cookie alert dialog  -->
    @if ($setting->is_cookie == 1)
        @include('cookie-consent::index')
    @endif
    <!-- Cookie alert dialog  -->


    @php
        $mainbs = [];
        $mainbs['is_announcement'] = $setting->is_announcement;
        $mainbs['announcement_delay'] = $setting->announcement_delay;
        $mainbs['overlay'] = $setting->overlay;
        $mainbs = json_encode($mainbs);
    @endphp

    <script>
        var mainbs = {!! $mainbs !!};
        var decimal_separator = '{!! $setting->decimal_separator !!}';
        var thousand_separator = '{!! $setting->thousand_separator !!}';
    </script>

    <script>
        let language = {
            Days: '{{ __('Days') }}',
            Hrs: '{{ __('Hrs') }}',
            Min: '{{ __('Min') }}',
            Sec: '{{ __('Sec') }}',
        }
    </script>



    <!-- JavaScript (jQuery) libraries, plugins and custom scripts-->
    <script type="text/javascript" src="{{ asset('assets/front/js/plugins.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/back/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}">
    </script>
    <script type="text/javascript" src="{{ asset('assets/front/js/scripts.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/front/js/lazy.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/front/js/lazy.plugin.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/front/js/myscript.js') }}"></script>
    @yield('script')

    @if ($setting->is_facebook_messenger == '1')
        <!-- Messenger Chat Plugin Code -->
        <div id="fb-root"></div>

        <!-- Your Chat Plugin code -->
        <div id="fb-customer-chat" class="fb-customerchat">
        </div>

        <script>
            var chatbox = document.getElementById('fb-customer-chat');
            chatbox.setAttribute("page_id", "{{ $setting->facebook_messenger }}");
            chatbox.setAttribute("attribution", "biz_inbox");
            window.fbAsyncInit = function() {
                FB.init({
                    xfbml: true,
                    version: 'v11.0'
                });
            };

            (function(d, s, id) {
                var js, fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s);
                js.id = id;
                js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
                fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));
        </script>
    @endif



    <script type="text/javascript">
        let mainurl = '{{ route('front.index') }}';

        let view_extra_index = 0;
        // Notifications
        function SuccessNotification(title) {
            $.notify({
                title: ` <strong>${title}</strong>`,
                message: '',
                icon: 'fas fa-check-circle'
            }, {
                element: 'body',
                position: null,
                type: "success",
                allow_dismiss: true,
                newest_on_top: false,
                showProgressbar: false,
                placement: {
                    from: "top",
                    align: "right"
                },
                offset: 20,
                spacing: 10,
                z_index: 1031,
                delay: 5000,
                timer: 1000,
                url_target: '_blank',
                mouse_over: null,
                animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                },
                onShow: null,
                onShown: null,
                onClose: null,
                onClosed: null,
                icon_type: 'class'
            });
        }

        function DangerNotification(title) {
            $.notify({
                // options
                title: ` <strong>${title}</strong>`,
                message: '',
                icon: 'fas fa-exclamation-triangle'
            }, {
                // settings
                element: 'body',
                position: null,
                type: "danger",
                allow_dismiss: true,
                newest_on_top: false,
                showProgressbar: false,
                placement: {
                    from: "top",
                    align: "right"
                },
                offset: 20,
                spacing: 10,
                z_index: 1031,
                delay: 5000,
                timer: 1000,
                url_target: '_blank',
                mouse_over: null,
                animate: {
                    enter: 'animated fadeInDown',
                    exit: 'animated fadeOutUp'
                },
                onShow: null,
                onShown: null,
                onClose: null,
                onClosed: null,
                icon_type: 'class'
            });
        }
        // Notifications Ends
    </script>

    @if (Session::has('error'))
        <script>
            $(document).ready(function() {
                DangerNotification('{{ Session::get('error') }}')
            })
        </script>
    @endif
    @if (Session::has('success'))
        <script>
            $(document).ready(function() {
                SuccessNotification('{{ Session::get('success') }}');
            })
        </script>
    @endif

</body>

</html>
