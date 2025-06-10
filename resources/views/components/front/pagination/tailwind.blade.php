@if ($paginator->hasPages())
    <nav class="flex items-center justify-between mt-6" aria-label="Pagination">
        <div class="hidden sm:block text-sm text-gray-700 dark:text-gray-300">
            <span>Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</span>
        </div>
        <div class="flex justify-center sm:justify-end space-x-2">
            <!-- Previous Page Link -->
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 dark:bg-gray-700 dark:text-gray-400 rounded-lg cursor-not-allowed">
                    <i class="fas fa-chevron-left mr-2"></i> Précédent
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-primary dark:bg-primary hover:bg-primary focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 rounded-lg">
                    <i class="fas fa-chevron-left mr-2"></i> Précédent
                </a>
            @endif

            <!-- Page Number Links -->
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 dark:text-gray-400">...</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-accent dark:bg-accent rounded-lg">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            <!-- Next Page Link -->
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-primary dark:bg-primary hover:bg-primary focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 rounded-lg">
                    Suivant <i class="fas fa-chevron-right ml-2"></i>
                </a>
            @else
                <span class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-100 dark:bg-gray-700 dark:text-gray-400 rounded-lg cursor-not-allowed">
                    Suivant <i class="fas fa-chevron-right ml-2"></i>
                </span>
            @endif
        </div>
    </nav>
@endif