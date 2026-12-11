@extends('layouts.layout')

@section('meta')
<title>@if(!empty($bulletin->getTranslation('metatitle', LaravelLocalization::getCurrentLocale()))) {{ $bulletin->getTranslation('metatitle', LaravelLocalization::getCurrentLocale()) }} @else {{ $bulletin->getTranslation('name', LaravelLocalization::getCurrentLocale()) }} - Klam @endif</title>
<meta name="description" content="@if (!empty($bulletin->getTranslation('metadescription', LaravelLocalization::getCurrentLocale()))) {{ $bulletin->getTranslation('metadescription', LaravelLocalization::getCurrentLocale()) }} @else {{ substr(strip_tags($bulletin->getTranslation('text', LaravelLocalization::getCurrentLocale())), 0, 150) }} - Klam @endif" />
@endsection
@section('cssstyle')
@endsection
@section('content')
    <div class="relative block w-full m-0 p-0 @if (!session('success')) mt-0 ld:mt-100p md:mt-98p @endif">
        <img src="/images/noticias.jpg" class="relative  block w-full object-cover z-30" alt="Quienes somos">
        <h2
            class="absolute top-0 left-0 right-0 bottom-0 flex justify-center items-center font-sans font-normal text-white text-40p leading-49p md:text-50p z-50">
            {{ __('general.news-news') }}</h2>

    </div>
    <div class="relative block w-full bg-white pt-20 mb-90p">
        <div class="relative block w-full max-w-1197p mx-auto px-5  mb-20">
            <h1 class="font-sans font-semibold text-40p leading-49p md:text-50p md:leading-51p block text-black3 mb-5 text-center mx-auto max-w-full md:max-w-75per">
                {{ $bulletin->getTranslation('name', LaravelLocalization::getCurrentLocale()) }}</h1>
            <small class="font-sans font-normal text-lg text-center block w-full text-black2 relative mb-54p">{{ \Carbon\Carbon::parse($bulletin->published_at)->format('d-m-Y') }}</small>
            <img src="/storage/{{ $bulletin->imagecover }}" class="mx-auto mb-5 lg:mb-100p" alt="{{ $bulletin->getTranslation('name', LaravelLocalization::getCurrentLocale()) }}" loading="lazy">
            <p class=" mb-100p font-sans font-normal text-lg text-center block w-full relative text-black3">{!! $bulletin->getTranslation('text', LaravelLocalization::getCurrentLocale()) !!}</p>
          
        </div>
        
        
    </div>
@endsection
@section('scripts')
@endsection
