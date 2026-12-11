@extends('layouts.layout')

@section('meta')
    <title>{{ __('general.menu-metatitle') }}</title>
    <meta name="Description" content="{{ __('general.menu-description') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script type="text/javascript">
        function callbackThen(response) {
            // read HTTP status
            console.log(response.status);

            // read Promise object
            response.json().then(function(data) {
                console.log(data);
            });
        }

        function callbackCatch(error) {
            console.error('Error:', error);
        }
    </script>
    {!! htmlScriptTagJsApi([
        'action' => 'homepage',
        'callback_then' => 'callbackThen',
        'callback_catch' => 'callbackCatch',
    ]) !!}
@endsection
@section('cssstyle')
@endsection
@section('content')
    <div class="relative block w-full m-0 p-0 @if (!session('success')) mt-0 ld:mt-100p md:mt-98p @endif">
        <img src="/images/fotomenu.jpg" class="relative block w-full object-cover z-30" alt="Quienes somos">
        <h1
            class="absolute top-0 left-0 right-0 bottom-0 flex justify-center items-center font-sans font-normal text-white text-40p leading-49p md:text-50p z-50">
            {{ __('general.menu-menu') }}</h1>

    </div>
    <div class="relative block w-full bg-white pt-20 mb-90p">
        <div class="relative block w-full max-w-1197p mx-auto px-5">
            <h2
                class="font-sans font-semibold text-40p leading-49p md:text-50p md:leading-51p block text-black3 mb-54p text-center mx-auto max-w-full md:max-w-75per">
                {{ __('general.menu-text1') }}</h2>
            <p class=" mb-100p font-sans font-normal text-lg text-center block w-full relative text-black3">{!! __('general.menu-text2') !!}</p>
        </div>
        <div class="relative block w-full max-w-1197p mx-auto px-5">
            @if($menus->count()>0)
            <ul class="menu-list relative w-full lg:flex  lg:flex-wrap lg:justify-between block content-start">
                @foreach($menus as $menu)
                <li class="lg:w-1/2 p-7 aspect-43">
                    <figure class="relative">
                        <a href="#" class="relative block overflow-hidden" target="_blank" rel="nofollow"><img
                                class="block object-cover aspect-43 w-full relative transform transition duration-500 z-10 "
                                src="/storage/{{ $menu->imagecover}}" loading="lazy" alt="{{ $menu->getTranslation('name', LaravelLocalization::getCurrentLocale()) }}"></a>
                        <figcaption
                            class="absolute z-10 py-3 top-0 bottom-0 content-center flex-wrap left-0 right-0 flex flex-col justify-center items-center">
                            <h3
                                class="relative block mb-6 w-full font-sans font-bold text-white text-2xl  sm:text-40p sm:leading-60p text-center">
                                {{ $menu->getTranslation('name', LaravelLocalization::getCurrentLocale()) }}</h3>
                            <a href="/storage/{{ $menu->getTranslation('attachment', LaravelLocalization::getCurrentLocale()) }}" target="_blank"
                                class="mx-auto text-center hover:bg-orange-soft cursor-pointer bg-white p-14p w-200p font-sans font-normal text-base text-black3">{{ __('general.menu-text3')}}</a>
                        </figcaption>
                    </figure>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>
    <div class="relative block w-full bg-orange-soft py-100p border-t-orange-soft border-t-4">
        <div class="relative block lg:flex lg:justify-between lg:items-start w-full max-w-1197p mx-auto px-5">
            <div class="w-full lg:w-1/2 lg:pr-30p pr-0">
                <h3 class=" font-handwrite font-bold text-brown text-4xl block text-left mb-4">{{ __('general.contact-text1') }}</h3>
                <h2 class="block font-sans font-semibold text-white text-4xl mb-30p">{{ __('general.contact-text2') }}</h2>
                <p class="block font-sans  font-normal text-base text-white mb-70p">{{__('general.contact-text3')}}</p>
                <ul class="list-none">
                    <li><a href="tel:+34935194295" class="mb-36p flex justify-start items-center"><i
                                class="text-white block text-center mr-30p w-50p h-50p rounded-full bg-brown icon-Vector-3 text-base leading-50p"></i>
                            <span class="font-sans font-medium text-lg text-white">935 19 42 95</span></a></li>
                    <li><a href="mailto:info@klamrestaurant.com" class="mb-36p flex justify-start items-center"><i
                                class="text-white block text-center mr-30p w-50p h-50p rounded-full bg-brown icon-Vector-4 text-base leading-50p"></i>
                            <span class="font-sans font-medium text-lg text-white">info@klamrestaurant.com</span></a></li>
                    <li><a href="https://www.google.com/maps/dir/41.9233792,2.2577152/klam+bar,Pl.+de+la+Vila,+3,+08272+Sant+Fruit%C3%B3s+de+Bages,+Barcelona/@41.8434567,1.7871891,10z/data=!3m1!4b1!4m9!4m8!1m1!4e1!1m5!1m1!1s0x12a4f9e8cc033755:0xe0ad334ed7831980!2m2!1d1.873651!2d41.7509004" target="_blank" class="mb-36p flex justify-start items-center"><i
                                class="text-white block text-center mr-30p w-50p h-50p rounded-full bg-brown icon-Vector-5 text-base leading-50p"></i>
                            <span class="font-sans font-medium text-lg text-white">Pl. de la Vila, 3, 08272<br>Sant Fruitós
                                de Bages, Barcelona</span></a></li>
                </ul>
            </div>
            <div class="w-full lg:w-1/2 lg:pl-30p pl-0">
                <div class="block relative w-full bg-brown py-10 lg:px-70p px-5">
                    <p class="block w-full text-center relative text-white font-sans font-normal text-2xl mb-10">{{ __('general.contact34') }}
                    </p>
                    <form autocomplete="off" method="post" id="registerForm"
                        action="/{{ LaravelLocalization::getCurrentLocale() }}/send-form">
                        @csrf
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full block relative bg-white2 h-50p border border-white box-border p-14p font-sans font-normal text-sm leading-none text-black placeholder:text-white outline-black outline-1 outline-offset-0	 mb-15p"
                            placeholder="{{ __('general.contact-text4') }}" />
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full block relative bg-white2 h-50p border border-white box-border p-14p font-sans font-normal text-sm leading-none text-black placeholder:text-white outline-black outline-1 outline-offset-0	  mb-15p"
                            placeholder="{{ __('general.contact-text5') }}" />
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="w-full block relative bg-white2 h-50p border border-white box-border p-14p font-sans font-normal text-sm leading-none text-black placeholder:text-white outline-black outline-1 outline-offset-0	  mb-15p"
                            placeholder="{{ __('general.contact-text6') }}" />
                        <textarea placeholder="{{ __('general.contact-text65') }}..."
                            class="w-full block relative bg-white2 h-150p border border-white box-border p-14p font-sans font-normal text-sm leading-none text-black placeholder:text-white outline-black outline-1 outline-offset-0	  mb-15p"
                            name="message">{{ old('message') }}</textarea>
                        <label
                            class="relative block w-full mb-11 font-sans font-normal text-sm leading-none text-white"><input
                                type="checkbox" name="accept-pp" class="bg-white2 border border-white box-border mr-3"
                                id="accept-pp" value="1">{{ __('general.contact-text7') }} <a href="#"
                                rel="nofollow">{{ __('general.contact-text8') }}</a></label>
                        <input type="submit"
                            class="relative max-w-220p mx-auto cursor-pointer hover:bg-white2 hover:text-white w-full block text-center border border-white bg-white py-18p px-20 font-sans font-semibold text-base
                    text-orange-soft mb-15p"
                            value="Enviar">

                            @if ($errors->any())
                            <div class="relative block w-full  bg-red mx-auto my-4">
                                <ul class="list-none relative block p-5  ">
                                    @foreach ($errors->all() as $error)
                                        <li
                                            class="ld:text-left text-center w-full font-sans font-normal text-sm text-white">
                                            {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <small class="font-sans font-normal text-xs leading-14p text-white">{{ __('general.contact-text9') }}<br>{!! __('general.contact-text95') !!}</small>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
@endsection
