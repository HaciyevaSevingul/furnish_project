@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex justify-end">
        <div class="hidden sm:flex sm:items-center">
            
            {{-- Məlumat yazısı --}}
            <p class="text-xs text-gray-700 mr-4">
                {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} / {{ $paginator->total() }}
            </p>

            {{-- Düymələr --}}
            <span class="inline-flex shadow-sm rounded-md">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium text-gray-400 bg-white border border-gray-300 rounded-l-md cursor-not-allowed">
                        <svg class="w-4 h-4" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"/></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center px-2 py-1 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-l-md hover:bg-gray-50">
                        <svg class="w-4 h-4" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"/></svg>
                    </a>
                @endif

                {{-- Pages --}}
                @foreach ($elements as $element)
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="inline-flex items-center px-3 py-1 -ml-px text-xs font-medium text-white bg-gray-800 border border-gray-800">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="inline-flex items-center px-3 py-1 -ml-px text-xs font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center px-2 py-1 -ml-px text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-r-md hover:bg-gray-50">
                        <svg class="w-4 h-4" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg>
                    </a>
                @else
                    <span class="inline-flex items-center px-2 py-1 -ml-px text-xs font-medium text-gray-400 bg-white border border-gray-300 rounded-r-md cursor-not-allowed">
                        <svg class="w-4 h-4" width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg>
                    </span>
                @endif
            </span>
        </div>
    </nav>
@endif