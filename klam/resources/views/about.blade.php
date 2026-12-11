@extends('layouts.layout')

@section('meta')
    <title>{{ __('general.about-metatitle') }}</title>
    <meta name="Description" content="{{ __('general.about-metadescription') }}" />
  
@endsection
@section('cssstyle')
@endsection
@section('content')
<div class="clear relative block @if (!session('success')) mt-0 ld:mt-100p md:mt-98p @endif">
   <img src="/images/quienes-somos.jpg" loading="lazy" class="relative block w-full object-cover" alt="{{ __('general.empresa-menu') }}">
    <h1 class="absolute top-0 left-0 right-0 bottom-0 flex justify-center items-center font-sans font-normal text-white text-40p leading-49p md:text-50p">{{ __('general.empresa-menu') }}</h1>
    
</div>
    <div class="relative block w-full bg-white pt-20 mb-90p">
        <div class="relative block w-full max-w-1197p mx-auto px-5">
            <h2 class="font-sans font-semibold text-40p leading-49p md:text-50p md:leading-51p block text-black3 mb-54p text-center mx-auto max-w-full md:max-w-75per">{{ __('general.about-text1') }}</h2>
            <p class="font-sans font-normal text-lg text-center block w-full relative text-black3">{{ __('general.about-text2') }}</p>
        </div>
    </div>
    <div class="relative block bg-transparent lg:bg-black2 w-full pt-0 lg:pt-115p pb-0 lg:pb-141p mb-90p">
        <div class="hidden relative lg:block w-full max-w-1197p mx-auto px-5">
            <img src="/images/quienes-somos1.jpg" loading="lazy" class="block w-full object-cover max-w-75per" alt="{{ __('general.empresa-menu') }}">
            <div class="absolute -bottom-54p right-0 block w-580p bg-white shadow-about-shadow px-48p py-40p">
                <p class="block relative w-full font-handwrite font-bold text-4xl text-orange-soft mb-14p">{{ __('general.about-text3') }}</p>
                <h3 class="block relative w-full font-sans font-semibold text-black3 text-4xl mb-5">{{ __('general.about-text4') }}</h3>
                <p>{{ __('general.about-text5') }}</p>
            </div>
        </div>
        <div class="lg:hidden block bg-about-mobile-section bg-cover bg-no-repeat bg-center">
            <div class="px-5 py-10 flex justify-center">
                <div class="relative block w-580p bg-white shadow-about-shadow px-48p py-40p">
                    <p class="block relative w-full font-handwrite font-bold text-4xl text-orange-soft mb-14p">{{ __('general.about-text3') }}</p>
                    <h3 class="block relative w-full font-sans font-semibold text-black3 text-4xl mb-5">{{ __('general.about-text4') }}</h3>
                    <p>{{ __('general.about-text5') }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="relative block bg-white w-full mb-90p">
        <div class="relative block lg:flex lg:justify-between lg:items-start w-full max-w-1197p mx-auto px-5">
            <div class="w-full lg:w-1/2 lg:pr-30p pr-0 lg:mb-0 mb-10">
                <h2 class="block relative w-full lg:text-left text-center font-sans font-semibold text-50p leading-51p text-black3 mb-54p">{{ __('general.about-text6') }}</h2>
                <p class="block relative w-full lg:text-left text-center font-sans font-normal text-black3 text-lg">{{ __('general.about-text7') }}</p>
            </div>
            <div class="w-full lg:w-1/2 lg:pl-30p pl-0 lg:text-left text-center">
                <img src="/images/quienes-somos2.jpg" loading="lazy" class="lg:mx-0 mx-auto" alt="Quienes somos2">
            </div>
        </div>
    </div>
@endsection
@section('scripts')
  
@endsection
