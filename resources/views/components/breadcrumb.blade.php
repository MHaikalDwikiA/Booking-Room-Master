@props(['items' => []])
<nav class="flex mb-4" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
        @foreach($items as $label => $url)
            <li class="inline-flex items-center">
                @if(!$loop->last)
                    <a href="{{ $url }}" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-blue-600 transition-colors">
                        {{ $label }}
                    </a>
                    <span class="material-symbols-outlined text-slate-400 mx-1" style="font-size: 16px;">chevron_right</span>
                @else
                    <span class="text-sm font-medium text-slate-800">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
