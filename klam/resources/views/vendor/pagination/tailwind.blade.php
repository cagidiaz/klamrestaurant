@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between">


        <div class="flex-1 flex items-center justify-between">
            <div class="relative block w-full max-w-1197p mx-auto px-5 my-34p">
                <ul class="pagination-news flex flex-wrap justify-center items-start">
                    @foreach ($elements as $element)
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="mx-3" aria-current="page"><a href="#"
                                            class=" w-8 h-8 lg:w-50p lg:h-50p flex justify-center  items-center bg-grey-soft6 font-sans font-semibold text-lg lg:text-28p text-white">{{ $page }}</a>
                                    </li>
                                @else
                                    <li class="mx-3"><a href="{{ $url }}"
                                            class=" w-8 h-8 lg:w-50p lg:h-50p flex justify-center hover:text-orange-soft items-center bg-grey-soft7 font-sans font-semibold text-lg lg:text-28p text-grey-soft6">
                                            {{ $page }}</a></li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach


                </ul>
            </div>
        </div>
    </nav>
@endif
