@extends('layouts.layout')

@section('meta')
    <title>{{ __('general.news-metatitle') }}</title>
    <meta name="Description" content="{{ __('general.news-metadescription') }}" />
@endsection
@section('cssstyle')
@endsection
@section('content')
    <div class="relative block w-full m-0 p-0 @if (!session('success')) mt-0 ld:mt-100p md:mt-98p @endif">
        <img src="/images/noticias.jpg" class="relative block w-full object-cover z-30" alt="Quienes somos">
        <h1
            class="absolute top-0 left-0 right-0 bottom-0 flex justify-center items-center font-sans font-normal text-white text-40p leading-49p md:text-50p z-50">
            {{ __('general.news-news') }}</h1>

    </div>
    <div class="relative block w-full bg-white pt-20 mb-90p">
        <div class="relative block w-full max-w-1197p mx-auto px-5  mb-20">
            <h2 class="font-sans font-semibold text-40p leading-49p md:text-50p md:leading-51p block text-black3 mb-54p text-center mx-auto max-w-full md:max-w-75per">{{ __('general.news-text1')}}</h2>
            <p class=" mb-100p font-sans font-normal text-lg text-center block w-full relative text-black3">{{  __('general.news-text2') }}</p>
            <hr class="block w-full relative border-t border-t-black3">
        </div>

    @if($bulletins->count() >0)
    <div class="relative md:justify-between md:items-start md:flex-wrap block md:flex w-full max-w-1440p mx-auto px-5">
    @foreach($bulletins as $new)
        <div class="w-full md:w-1/2 lg:w-1/3  px-0 md:px-3 lg:px-6 mb-34p">
                <h3 class="block mb-18p font-sans font-semibold text-28p leading-42p text-black2">{{ $new->getTranslation('name', LaravelLocalization::getCurrentLocale()) }}</h3>
                <a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-new') }}/{{ $new->getTranslation('slug', LaravelLocalization::getCurrentLocale()) }}/"><img src="/storage/{{ $new->imagecover }}"
                loading="lazy" class="block object-cover aspect-43 w-full relative transform transition duration-500 z-10 mb-5"
                    alt="{{ $new->getTranslation('name', LaravelLocalization::getCurrentLocale()) }}"></a>
                    <small class="font-sans font-normal text-lg block w-full text-black2 relative mb-5">{{ \Carbon\Carbon::parse($new->published_at)->format('d-m-Y') }}</small>

                <p class="font-sans font-normal text-base text-black2 mb-35p">
                    {!! substr(strip_tags($new->getTranslation('text', LaravelLocalization::getCurrentLocale())), 0, 200) !!}...</p>
                <a href="/{{ LaravelLocalization::getCurrentLocale() }}/{{ __('general.route-new') }}/{{ $new->getTranslation('slug', LaravelLocalization::getCurrentLocale()) }}/"
                    class="flex p-3 max-w-170p  justify-center items-center border-2 border-brown2 hover:bg-brown3 hover:border-brown hover:text-white bg-transparent mb-6">{{ __('general.news-text3')}} <i class="hover:text-white ml-3 icon-east_FILL0_wght400_GRAD0_opsz48"></i></a>
                <hr class="relative block border-b border-b-black4 mb-34p">
        </div>
    @endforeach
    </div>
        
            
            
          
        @endif  
        {{ $bulletins->links() }}
        
        
    </div>
@endsection
@section('scripts')
@endsection
