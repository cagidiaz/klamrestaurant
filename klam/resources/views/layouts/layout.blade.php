<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&family=Poppins:wght@400;600&display=swap"
        rel="stylesheet">
    @vite('resources/css/app.css')
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon" />
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
    <link rel="apple-touch-icon" sizes="57x57" href="/apple-touch-icon-57x57.png" />
    <link rel="apple-touch-icon" sizes="72x72" href="/apple-touch-icon-72x72.png" />
    <link rel="apple-touch-icon" sizes="76x76" href="/apple-touch-icon-76x76.png" />
    <link rel="apple-touch-icon" sizes="114x114" href="/apple-touch-icon-114x114.png" />
    <link rel="apple-touch-icon" sizes="120x120" href="/apple-touch-icon-120x120.png" />
    <link rel="apple-touch-icon" sizes="144x144" href="/apple-touch-icon-144x144.png" />
    <link rel="apple-touch-icon" sizes="152x152" href="/apple-touch-icon-152x152.png" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon-180x180.png" />

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @yield('meta')
    @yield('cssstyle')

</head>

<body class="antialiased min-w-390p">
    <header x-data="{ showHamburger: false }">
        <!-- Mobile menu-->
        <div class="fixed md:hidden top-0 left-0 z-100 block  w-full bg-grey-soft6 p-5 ">
            <div class="flex justify-between items-center">

                <ul class="flex justify-end list-none">
                    <li class="flex items-center"><a href="https://www.facebook.com/restaurantklam" target="_blank" 
                            class="flex items-center text-black2 hover:text-orange-soft text-2xl pr-4"><i
                                class="icon-Vector-2"></i></a></li>
                    <li class="flex items-center"><a href="https://www.instagram.com/restaurantklam" target="_blank"
                            class="flex items-center text-black2 hover:text-orange-soft text-2xl pr-4"><i
                                class="icon-Vector-1"></i></a></li>
                    <li class="flex items-center"><a href="#"
                            class="flex items-center text-black2 hover:text-orange-soft text-2xl pr-4"><i
                                class="icon-Vector"></i></a></li>
                </ul>
                <button x-on:click="showHamburger=!showHamburger" class="flex items-center"><i
                        class="icon-hamburguer hover:text-orange-soft text-black2 text-4xl"></i></button>
            </div>
            <div x-cloak x-show="showHamburger" @click.away="showHamburger = false">
                <ul class="list-none mt-4">
                    <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/"
                            class="font-sans font-medium  text-xl text-black2 hover:text-orange-soft hover:underline pb-10">{{ __('general.home-menu') }}</a>
                    </li>
                    <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-about') }}"
                            class="font-sans font-medium  text-xl text-black2 hover:text-orange-soft hover:underline pb-10">{{ __('general.empresa-menu') }}</a>
                    </li>
                    <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-menus') }}"
                            class="font-sans font-medium  text-xl text-black2 hover:text-orange-soft hover:underline pb-10">{{ __('general.menu-menu') }}</a>
                    </li>
                    <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-news') }}"
                            class="font-sans font-medium  text-xl text-black2 hover:text-orange-soft hover:underline pb-10">{{ __('general.noticies-menu') }}</a>
                    </li>
                    <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-contact') }}"
                            class="font-sans font-medium  text-xl text-black2 hover:text-orange-soft hover:underline pb-10">{{ __('general.contacte-menu') }}</a>
                    </li>
                </ul>
                <ul class="flex justify-start list-none my-5">
                    <li><a hreflang="ca" href="/ca"
                        class="font-sans font-medium text-xl text-black2 hover:text-orange-soft hover:underline">CAT</a>
                </li>
                <li class="text-black2 font-sans font-medium text-xl px-2"> · </li>
                <li><a hreflang="es" href="/es"
                        class="font-sans font-medium text-xl text-black2 hover:text-orange-soft hover:underline">ESP</a>
                </li>
                </ul>
            </div>
        </div>

        <div class="relative mt-20  block md:hidden w-full bg-background-header py-9 text-center">
            <a href="/"><i class="mx-auto icon-logo text-white text-110p"></i></a>
        </div>
        <!--End mobile menu-->
        
        <!--Start Sticky menu-->
        <div  
            class="w-full hidden md:block top-0 left-0 z-100 bg-background-header fixed">
            <div class="relative flex items-end justify-between w-full max-w-1197p mx-auto px-5 pt-5 pb-14p">
                <a href="/" class="m-0 p-0 flex items-center"><i
                        class="icon-sticky-logo text-64p text-white mr-3"></i></a>
                <ul class="flex justify-center relative h-full items-end">
                    <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/"
                            class="font-sans font-medium text-base text-white hover:text-orange-soft hover:underline pl-10">{{ __('general.home-menu') }}</a>
                    </li>
                    <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-about') }}"
                            class="font-sans font-medium text-base text-white hover:text-orange-soft hover:underline pl-10">{{ __('general.empresa-menu') }}</a>
                    </li>
                    <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-menus') }}"
                            class="font-sans font-medium text-base text-white hover:text-orange-soft hover:underline pl-10">{{ __('general.menu-menu') }}</a>
                    </li>
                    <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-news') }}"
                            class="font-sans font-medium text-base text-white hover:text-orange-soft hover:underline pl-10">{{ __('general.noticies-menu') }}</a>
                    </li>
                    <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-contact') }}"
                            class="font-sans font-medium text-base text-white hover:text-orange-soft hover:underline pl-10">{{ __('general.contacte-menu') }}</a>
                    </li>
                </ul>
                <div>
                <ul class="hidden ld:flex justify-start list-none mb-5">
                    <li><a hreflang="ca" href="/ca"
                            class="font-sans font-medium text-base text-white hover:text-orange-soft hover:underline pl-10">CAT</a>
                    </li>
                    <li class="text-white font-sans font-medium text-base px-2"> · </li>
                    <li><a hreflang="es" href="/es"
                            class="font-sans font-medium text-base text-white hover:text-orange-soft hover:underline">ESP</a>
                    </li>
                </ul>
                <ul class="hidden ld:flex justify-end list-none">
                    <li><a href="https://www.facebook.com/restaurantklam" target="_blank" class="text-grey-soft hover:text-orange-soft text-base pl-4"><i
                                class="icon-Vector-2"></i></a></li>
                    <li><a href="https://www.instagram.com/restaurantklam" target="_blank" class="text-grey-soft hover:text-orange-soft text-base pl-4"><i
                                class="icon-Vector-1"></i></a></li>
                    <li><a href="#" class="text-grey-soft hover:text-orange-soft text-base pl-4"><i
                                class="icon-Vector"></i></a></li>
                </ul>
                </div>
            </div>

        </div>
        <!--End Sticky menu-->
    </header>
    @if (session('success'))
            <div class="relative block w-full bg-green mt-100p">
                        <p class="max-w-1197p mx-auto relative block p-5  ld:text-left text-center w-full font-sans font-normal text-base text-white ">{{ session('success') }}</p>
            </div>
  
    @endif
    @yield('content')
    <footer>
        <div class="relative block  w-full bg-footer-texture mix-blend-multiply bg-center bg-no-repeat bg-cover">
            <div class="bg-black-footer  pt-54p">
                <div
                    class="relative flex items-start justify-center ld:justify-between w-full max-w-1197p mx-auto px-5 border-b border-grey-soft2">
                    <div class="w-full ld:w-1/2 mb-20 text-center ld:text-left">
                        <i class="block mx-auto ld:mx-0 icon-logo text-100p text-white mb-31p"></i>
                        <p
                            class=" max-w-340p ld:mx-0 mx-auto relative ld:text-left text-center w-full mb-50p font-sans font-normal text-base text-grey-soft3 block">
                            {{ __('general.text-layout1') }}</p>
                        <ul class="flex justify-center ld:justify-start list-none ">
                            <li><a href="https://www.facebook.com/restaurantklam" target="_blank"
                                    class="text-grey-soft hover:text-orange-soft text-base pl-7 ld:pl-4"><i
                                        class="icon-Vector-2 text-3xl ld:text-base"></i></a></li>
                            <li><a href="https://www.instagram.com/restaurantklam" target="_blank"
                                    class="text-grey-soft hover:text-orange-soft text-base pl-7 ld:pl-4"><i
                                        class="icon-Vector-1 text-3xl ld:text-base"></i></a></li>
                            <li><a href="#"
                                    class="text-grey-soft hover:text-orange-soft text-base pl-7 ld:pl-4"><i
                                        class="icon-Vector text-3xl ld:text-base"></i></a></li>
                        </ul>
                    </div>
                    <div class="relative w-1/2 mb-20 hidden ld:flex items-center">
                        <div class="relative w-1/2 block">
                            <p class="relative block w-full font-sans font-semibold text-2xl text-white mb-10p">{{ __('general.text-layout2')}}
                            </p>
                            <hr class="block h-2p w-45p bg-orange-soft mb-4">
                            <ul class="list-none block relative w-full">
                                <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/"
                                        class="font-sans font-normal text-base mb-10p text-grey-soft3 hover:text-orange-soft hover:underline">{{ __('general.home-menu') }}</a>
                                </li>
                                <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-about') }}"
                                        class="font-sans font-normal text-base mb-10p text-grey-soft3 hover:text-orange-soft hover:underline">{{ __('general.empresa-menu') }}</a>
                                </li>
                                <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-menus') }}"
                                        class="font-sans font-normal text-base mb-10p text-grey-soft3 hover:text-orange-soft hover:underline">{{ __('general.menu-menu') }}</a>
                                </li>
                                <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-news') }}"
                                        class="font-sans font-normal text-base mb-10p text-grey-soft3 hover:text-orange-soft hover:underline">{{ __('general.noticies-menu') }}</a>
                                </li>
                                <li><a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-contact') }}"
                                        class="font-sans font-normal text-base mb-10p text-grey-soft3 hover:text-orange-soft hover:underline">{{ __('general.contacte-menu') }}</a>
                                </li>
                            </ul>
                        </div>
                        <div class="relative w-1/2 block">
                            <p class="relative block w-full font-sans font-semibold text-2xl text-white mb-10p">
                                {{ __('general.contacte-menu') }}
                            </p>
                            <hr class="block h-2p w-45p bg-orange-soft mb-4">
                            <p class="block w-full font-sans font-normal text-base mb-10p text-grey-soft3  max-w-250p">
                                Pl. de la Vila, 3, 08272 Sant Fruitós de Bages, Barcelona</p>
                            <p class="block font-sans font-normal text-base mb-10p text-grey-soft3 ">
                                <a href="tel:+34935194295" class="hover:text-orange-soft hover:underline">935 19 42 95</a>
                            </p>
                            <p class="block font-sans font-normal text-base mb-10p text-grey-soft3 ">
                                <a href="mailto:info@klamrestaurant.com"
                                    class="hover:text-orange-soft hover:underline">info@klamrestaurant.com</a>
                            </p>

                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="relative block  w-full bg-black py-30p">
            <div class="relative flex items-start justify-center ld:justify-start w-full max-w-1197p mx-auto px-5">
                <p class="font-sans font-normal text-grey-soft3 text-base ld:text-left text-center">© Copyright Klam Restaurant 2023. <span class="ld:inline-block block"> {{ __('general.footer-layout3') }} </span> <a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-privacy') }}" rel="nofollow" class="underline mr-3">{{ __('general.privacy-text1') }}</a> <a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-cookies') }}" rel="nofollow" class="underline">{{ __('general.cookies-text1') }}</a></p>
            </div>
        </div>
    </footer>

    <script type="text/javascript" src="/js/alpine.min.js"></script>
    @yield('scripts')
    <!-- Cookie Consent by TermsFeed https://www.TermsFeed.com -->
<script type="text/javascript" src="https://www.termsfeed.com/public/cookie-consent/4.1.0/cookie-consent.js" charset="UTF-8"></script>
<script type="text/javascript" charset="UTF-8">
document.addEventListener('DOMContentLoaded', function () {
cookieconsent.run({"notice_banner_type":"simple","consent_type":"express","palette":"light","language":"es","page_load_consent_levels":["strictly-necessary"],"notice_banner_reject_button_hide":false,"preferences_center_close_button_hide":false,"page_refresh_confirmation_buttons":false});
});
</script>


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-JM7VPWVX8X"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-JM7VPWVX8X');
</script>

</body>

</html>
