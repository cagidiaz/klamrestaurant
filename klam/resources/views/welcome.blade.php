@extends('layouts.layout')

@section('meta')
    <title>{{ __('general.home-metatitle') }}</title>
    <meta name="Description" content="{{ __('general.home-metadescription') }}" />
    <link rel="stylesheet" href="/css/slick.css" />
@endsection
@section('cssstyle')
@endsection
@section('content')
   @php
       $slides = App\Models\Slide::query()->where('status', 1)->orderBy('position', 'asc')->get();
   @endphp
   @if($slides->isNotEmpty())
    <ul class="home-slideshow block mb-16 lg:mb-123p @if (!session('success'))  mt-0 ld:mt-100p md:mt-98p @endif">
        @foreach($slides as $slide)
        <li>
            <figure class="relative bg-black">
               
                <img src="/storage/{{ $slide->image }}" class="relative opacity-60 z-0 w-full h-550p lg:h-auto object-cover " alt="{{ $slide->title }}">
               
                <figcaption
                    class="flex justify-center lg:justify-start max-w-1197p px-5 mx-auto items-center absolute top-0 left-0 right-0 bottom-0 z-50 flex-wrap z-2">
                    <div class="px-2">
                        <p class="relative text-center lg:text-left block w-full font-handwrite font-normal text-4xl text-orange2 mb-7 max-w-full lg:max-w-510p">{{ $slide->subtitle }}</p>
                        <p
                            class="relative text-center lg:text-left block w-full font-sans font-semibold text-3xl lg:text-50p lg:leading-51p text-white mb-18p max-w-full lg:max-w-510p">
                            {{ $slide->title }}</p>
                        <p
                            class="relative hidden lg:block w-full font-sans font-normal text-lg mb-60p text-grey-soft4 max-w-full lg:max-w-510p">
                           {{ $slide->text }}
                        </p>
                        <p class="lg:mt-0 mt-60p lg:text-left text-center"><a href="{{ $slide->link }}"
                                class=" bg-transparent hover:bg-orange2 border-2 border-orange2 py-18p px-70p font-sans font-semibold text-base text-white">{{ $slide->textlink }}</a></p>
                    </div>
                </figcaption>
            </figure>
        </li>
        @endforeach
    </ul>
      
    @else
    <div class="@if (!session('success'))  mt-0 ld:mt-100p md:mt-98p @endif mb-16 lg:mb-123p block"></div>
    @endif
    <div class="relative block w-full bg-white mb-60p  lg:mb-123p">
        <div class="relative block lg:flex lg:items-start lg:justify-between w-full max-w-1197p mx-auto px-5">
            <div class="w-full block lg:w-1/2 pr-0 lg:pr-8">
                <h1 class="font-sans font-semibold text-center lg:text-left text-50p leading-51p block text-black3 mb-9 lg:mb-54p">
                    {!! __('general.home-text7') !!} </h1>
                <p class="relative block font-sans font-normal text-lg mb-6 text-center lg:text-left">{!! __('general.home-text8') !!}</p>
            </div>
            <div class="w-full hidden lg:block lg:w-1/2 pl-0 lg:pl-8 lg:text-left text-center lg:mt-0 mt-6">
                <img src="/images/home1.jpg" loading="lazy" class="block mx-auto " alt="The Authentic Restaurant & Cafe">
            </div>
        </div>
    </div>
    <div class="relative block w-full bg-black2 pt-20 pb-100p">
        <div class="relative block w-full max-w-1197p mx-auto px-5">
            <h3
                class="relative block w-full text-center font-handwrite font-bold text-4xl leading-43p mb-4 text-orange-soft">
                {{ __('general.home-text9') }}</h3>
            <h2 class="relative block w-full text-center font-sans font-semibold text-4xl  px-5 text-white mb-9 lg:mb-20">
                {{ __('general.home-text10') }}</h2>
            <ul class="testimonials-list !flex xxl:mx-0 mx-5">
                <li>
                    <figure>
                        <figcaption>
                            <p
                                class="relative block max-w-840p mx-auto px-5 text-center w-full font-sans font-normal text-lg text-grey-soft4 mb-50p">
                                {{ __('general.home-text11') }}</p>
                            <p class="relative block w-full text-center mb-50p"><i
                                    class="icon-blockquote text-orange-soft text-40p "></i></p>
                            <p
                                class="relative block max-w-840p mx-auto px-5 text-center w-full font-sans font-semibold text-2xl text-white">
                                Giovanni Diaz</p>
                        </figcaption>
                    </figure>
                </li>
                <li>
                    <figure>
                        <figcaption>
                            <p
                                class="relative block max-w-840p mx-auto px-5 text-center w-full font-sans font-normal text-lg text-grey-soft4 mb-50p">
                                {{ __('general.home-text115') }}</p>
                            <p class="relative block w-full text-center mb-50p"><i
                                    class="icon-blockquote text-orange-soft text-40p "></i></p>
                            <p
                                class="relative block max-w-840p mx-auto px-5 text-center w-full font-sans font-semibold text-2xl text-white">
                                Ariadna Creus</p>
                        </figcaption>
                    </figure>
                </li>
            </ul>
        </div>
    </div>
    <div class="relative block w-full mb-0">
        <img src="/images/slide-home2.jpg" loading="lazy" class="relative block w-full h-550p lg:h-auto  object-cover" alt="Image Home">
    </div>
    <div class="relative block w-full bg-grey-soft5 pt-20 pb-100p">
        <div class="relative block w-full max-w-1197p mx-auto px-5">
            <h2 class="relative block w-full text-center font-sans font-semibold text-4xl leading-54p text-black3 mb-4 lg:mb-20">
                {{ __('general.news-news') }}</h2>
            <ul class="news-list flex justify-between items-start">
                @foreach(App\Models\Bulletin::query()->where('status',1)->limit(3)->orderBy('published_at','desc')->get() as $new)
                <li class="@if ($loop->first) w-full lg:w-1/3 px-4 block @else hidden w-1/3 px-4 lg:block @endif">
                    <figure>
                        <a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-new') }}/{{ $new->getTranslation('slug', LaravelLocalization::getCurrentLocale()) }}/"><img src="/storage/{{ $new->imagecover }}" loading="lazy" class="block w-full h-auto aspect-newimage object-cover" alt="{{ $new->getTranslation('name', LaravelLocalization::getCurrentLocale()) }}"></a>
                        <figcaption class=" bg-black4 px-5 py-7 aspect-43">
                            <h3 class="mb-3 block font-sans font-semibold text-22p leading-33p text-white">{{ $new->getTranslation('name', LaravelLocalization::getCurrentLocale()) }}</h3>
                            <p class="block font-sans font-normal text-sm text-grey-soft6"> {!! substr(strip_tags($new->getTranslation('text', LaravelLocalization::getCurrentLocale())), 0, 200) !!}...</p>
                        </figcaption>
                    </figure>
                </li>
                @endforeach
                
                
            </ul>
        </div>
    </div>
    <div class="relative block w-full bg-white py-77p">
        <div class="relative block lg:flex lg:justify-between lg:items-center w-full max-w-1197p mx-auto px-5">
            <p class="block mb-60p lg:mb-0 mr-0 lg:mr-70p font-sans font-normal text-base text-center lg:text-left max-w-full lg:max-w-250p text-grey-soft3">{{ __('general.home-text12') }}</p>
            <div class="relative w-full flex flex-wrap md:flex-nowrap justify-center md:justify-end items-center">
                <img src="/images/gobes.svg" class="pl-5 mb-5 md:mb-0 w-1/2 md:w-1/4" loading="lazy" alt="Gobierno de España">
                <img src="/images/redes.svg" class="pl-5 mb-5 md:mb-0 w-1/2 md:w-1/4" loading="lazy" alt="Red.es">
                <img src="/images/kit-digital.svg" class="pl-5 mb-5 md:mb-0 w-1/2 md:w-1/4" loading="lazy" alt="Kit digital">
                <img src="/images/reu.svg" class="pl-5 w-1/2 mb-5 md:mb-0 md:w-1/4" loading="lazy" alt="Reu">
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script type="text/javascript" src="//code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="//code.jquery.com/jquery-migrate-1.2.1.min.js"></script>

    <script type="text/javascript" src="/js/slick.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.home-slideshow').slick({
                arrows: false,
                dots: true,
            });
            $('.testimonials-list').slick({
                infinite: true,
                arrows: true,
                dots: false,
            });
        });
    </script>
@endsection
