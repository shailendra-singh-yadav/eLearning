@if ($paginator->hasPages())
	
		<nav aria-label="Table navigation" class="w-100">
			<ul class="pagination justify-content-center">
       
			@foreach ($elements as $element)
           
            @if (is_string($element))
                <li class="page-item disabled"><span>{{ $element }}</span></li>
            @endif

			@if (is_array($element))
                @foreach ($element as $page => $url)
					<li class="page-item">
						<a class=" page-link {{ ($paginator->currentPage() == $page) ? ' active' : '' }}" href="{{ $url }}">{{ $page }}</a>
					</li>
                   
                @endforeach
            @endif
        @endforeach
		<li class="{{ ($paginator->currentPage() == $paginator->lastPage()) ? ' disabled' : '' }}  page-item">
			<a class="page-link next" href="{{ $paginator->nextPageUrl() }}">Next</a>
		</li>
	</ul>
	</nav>

@endif 