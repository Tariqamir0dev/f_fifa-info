@php
    $socialMedia = \App\Models\SocialMedia::active()->ordered()->get();
@endphp

@if($socialMedia->count() > 0)
    <div class="flex items-center space-x-4 space-x-reverse">
        @foreach($socialMedia as $media)
            <a href="{{ $media->formatted_url }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="flex items-center justify-center w-10 h-10 rounded-full transition-all duration-300 hover:scale-110 hover:shadow-lg"
               style="background-color: {{ $media->color }}20; color: {{ $media->color }}"
               title="{{ $media->name }}">
                {!! $media->icon_html !!}
            </a>
        @endforeach
    </div>
@endif
