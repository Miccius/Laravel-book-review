@props(['rating' => null])

@if ($rating !== null)
<div class="flex space-x-1 text-2xl">
    @for ($i = 1; $i <= 5; $i++)
        @if ($i <=floor($rating))
        <span class="text-yellow-500">★</span>
        @elseif ($i - 0.5 <= $rating)
            <span class="text-yellow-500">☆</span> {{-- could swap with a custom half-star SVG --}}
            @else
            <span class="text-gray-400">★</span> {{-- empty star but same size as full star --}}
            @endif
            @endfor
</div>
@else
<p class="text-gray-500">No rating yet</p>
@endif