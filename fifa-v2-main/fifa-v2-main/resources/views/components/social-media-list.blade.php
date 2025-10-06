@php
    $socialMedia = \App\Models\SocialMedia::active()->ordered()->get();
@endphp

@if($socialMedia->count() > 0)
    <div class="space-y-3">
        <h3 class="text-lg font-semibold text-gray-900 saudi-bold">تابعنا على</h3>
        <div class="space-y-2">
            @foreach($socialMedia as $media)
                <a href="{{ $media->formatted_url }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="flex items-center space-x-3 space-x-reverse p-3 rounded-lg transition-all duration-300 hover:shadow-md"
                   style="background-color: {{ $media->color }}10; border-left: 4px solid {{ $media->color }}">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center" 
                         style="background-color: {{ $media->color }}20; color: {{ $media->color }}">
                        {!! $media->icon_html !!}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900 saudi-regular">{{ $media->name }}</p>
                        <p class="text-xs text-gray-500 saudi-regular truncate">{{ $media->url }}</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            @endforeach
        </div>
    </div>
@endif
