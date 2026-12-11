@extends('layouts.layout')

@section('meta')
    <title>{{ __('general.contact-metatitle') }}</title>
    <meta name="Description" content="{{ __('general.contact-metadescription') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script type="text/javascript">
        function callbackThen(response){
        	// read HTTP status
            console.log(response.status);
            
            // read Promise object
            response.json().then(function(data){
                console.log(data);
            });
        }
        function callbackCatch(error){
            console.error('Error:', error);
        }   
    </script>    
    @if(config('recaptcha.api_site_key'))
        <script src="https://www.google.com/recaptcha/api.js?render={{ config('recaptcha.api_site_key') }}"></script>
    @endif
  
@endsection
@section('cssstyle')
@endsection
@section('content')
<div class="clear relative block @if (!session('success')) mt-0 ld:mt-100p md:mt-98p @endif">
   <img src="/images/contacto.jpg" loading="lazy" class="relative block w-full object-cover" alt="{{ __('general.contacte-menu') }}">
    <h1 class="absolute top-0 left-0 right-0 bottom-0 flex justify-center items-center font-sans font-normal text-white text-40p leading-49p md:text-50p">{{ __('general.contacte-menu') }}</h1>
    
</div>
    <div class="relative block w-full bg-black py-12 lg:py-100p border-t-orange-soft border-t-4">
        <div class="relative block lg:flex lg:justify-between lg:items-start w-full max-w-1197p mx-auto px-5">
            <div class="w-full lg:w-1/2 lg:pr-30p pr-0">
                <h3 class=" font-handwrite font-bold text-orange-soft text-4xl block text-left mb-4">{{ __('general.contact-text1') }}</h3>
                <h2 class="block font-sans font-semibold text-white text-4xl mb-30p">{{ __('general.contact-text2') }}</h2>
                <p class="block font-sans  font-normal text-base text-grey-soft4 mb-70p">{{ __('general.contact-text3') }}</p>
                <ul class="list-none">
                    <li><a href="tel:+34935194295" class="mb-36p flex justify-start items-center"><i class="block text-center mr-30p w-50p h-50p rounded-full bg-orange-soft icon-Vector-3 text-base leading-50p"></i> <span class="font-sans font-medium text-lg text-white">935 19 42 95</span></a></li>
                    <li><a href="mailto:info@klamrestaurant.com" class="mb-36p flex justify-start items-center"><i class="block text-center mr-30p w-50p h-50p rounded-full bg-orange-soft icon-Vector-4 text-base leading-50p"></i> <span class="font-sans font-medium text-lg text-white">info@klamrestaurant.com</span></a></li>
                    <li><a href="https://www.google.com/maps/dir/41.9233792,2.2577152/klam+bar,Pl.+de+la+Vila,+3,+08272+Sant+Fruit%C3%B3s+de+Bages,+Barcelona/@41.8434567,1.7871891,10z/data=!3m1!4b1!4m9!4m8!1m1!4e1!1m5!1m1!1s0x12a4f9e8cc033755:0xe0ad334ed7831980!2m2!1d1.873651!2d41.7509004" target="_blank" class="mb-36p flex justify-start items-center"><i class="block text-center mr-30p w-50p h-50p rounded-full bg-orange-soft icon-Vector-5 text-base leading-50p"></i> <span class="font-sans font-medium text-lg text-white">Pl. de la Vila, 3, 08272<br>Sant Fruitós de Bages, Barcelona</span></a></li>
                </ul>
            </div>
            <div class="w-full lg:w-1/2 lg:pl-30p pl-0">
               <div class="block relative w-full bg-orange-soft2 py-10 lg:px-70p px-5">
                <p class="block w-full text-center relative text-white font-sans font-normal text-2xl mb-10">{{ __('general.contact34') }}</p>
                <form autocomplete="off" method="post" id="registerForm"
                        action="/{{ LaravelLocalization::getCurrentLocale() }}/send-form">
                    @csrf
                    <input type="text" name="name"  value="{{ old('name') }}" class="w-full block relative bg-transparent h-50p border border-white box-border p-14p font-sans font-normal text-sm leading-none text-black placeholder:text-white outline-black outline-1 outline-offset-0	 mb-15p" placeholder="{{ __('general.contact-text4') }}"/>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full block relative bg-transparent h-50p border border-white box-border p-14p font-sans font-normal text-sm leading-none text-black placeholder:text-white outline-black outline-1 outline-offset-0	  mb-15p" placeholder="{{ __('general.contact-text5') }}"/>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full block relative bg-transparent h-50p border border-white box-border p-14p font-sans font-normal text-sm leading-none text-black placeholder:text-white outline-black outline-1 outline-offset-0	  mb-15p" placeholder="{{ __('general.contact-text6') }}"/>
                    <textarea placeholder="{{ __('general.contact-text65') }}..." class="w-full block relative bg-transparent h-150p border border-white box-border p-14p font-sans font-normal text-sm leading-none text-black placeholder:text-white outline-black outline-1 outline-offset-0	  mb-15p" name="message">{{ old('message') }}</textarea>
                    <label class="relative block w-full mb-11 font-sans font-normal text-sm leading-none text-white"><input type="checkbox" name="accept-pp" class="bg-transparent border border-white box-border mr-3" id="accept-pp" value="1">{{ __('general.contact-text7') }} <a href="#" rel="nofollow">{{ __('general.contact-text8') }}.</a></label>
                    <input type="submit" class="relative max-w-220p mx-auto cursor-pointer hover:bg-transparent hover:text-white w-full block text-center border border-white bg-white py-18p px-20 font-sans font-semibold text-base
                    text-orange-soft mb-15p" value="Enviar">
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
                    <small class="font-sans font-normal text-xs  leading-14p text-white">{!! __('general.contact-text9') !!}<br>{!! __('general.contact-text95') !!}</small>
                </form>

               </div>
            </div>            
        </div>
    </div>
    <div class="relative block w-full  bg-grey-soft6 py-30p">
        <div class="relative flex justify-between items-start w-full max-w-1197p mx-auto px-5">
         <p class="relative block text-center font-sans font-normal text-2xl lg:text-4xl text-white"><span class=" font-semibold">{{ __('general.contact-text10') }}</span> {{ __('general.contact-text11') }} <a href="#" class="text-orange-soft font-semibold underline">{{ __('general.contact-text12') }}</a></p>
</div>
</div>
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2976.5914474368133!2d1.8714623155907322!3d41.7509043813432!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12a4f9e8cc033755%3A0xe0ad334ed7831980!2sKlam%20Restaurant%20-%20Cafeteria!5e0!3m2!1ses!2ses!4v1676456778081!5m2!1ses!2ses" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    
@endsection
@section('scripts')

@endsection
