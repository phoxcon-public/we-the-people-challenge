@php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
    JS
    : '';
@endphp

<div class="p-8 border-t border-glass-stroke flex justify-between items-center bg-surface-container-low">
    @if ($paginator->hasPages())
        
                     
                        <p class="font-label-md text-xs text-on-surface-variant uppercase tracking-widest">Showing  {{ $paginator->firstItem() }}- {{ $paginator->lastItem() }} of
                            {{ $paginator->total() }}  {{ Str::plural(class_basename($paginator->first())) }} </p>
                        <div class="flex gap-2">
                            <button 
                                wire:click="previousPage('{{ $paginator->getPageName() }}')"
                                x-on:click="{{ $scrollIntoViewJsSnippet }}"
                                dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}.before"
                                class="px-4 py-2 border border-outline-variant bg-surface hover:bg-surface-container-high transition-all font-label-md text-xs uppercase tracking-widest disabled:opacity-50"
                                >Prev</button>
                            <button
                                wire:click="nextPage('{{ $paginator->getPageName() }}')"
                                x-on:click="{{ $scrollIntoViewJsSnippet }}"
                                dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}.after"
                                class="px-4 py-2 border border-primary bg-primary text-on-primary hover:opacity-90 transition-all font-label-md text-xs uppercase tracking-widest">Next</button>
                        </div>

                  
    @endif
</div>
