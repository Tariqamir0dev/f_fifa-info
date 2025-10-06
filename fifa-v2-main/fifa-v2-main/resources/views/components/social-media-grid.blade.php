@php
    $socialMedia = \App\Models\SocialMedia::active()->ordered()->get();
@endphp

@if($socialMedia->count() > 0)
    <div class="space-y-4">
        <h3 class="text-lg font-semibold text-gray-900 saudi-bold text-center">تابعنا على وسائل التواصل</h3>
        <div class="grid grid-cols-4 gap-4">
            @foreach($socialMedia as $media)
                <a href="{{ $media->formatted_url }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="group flex flex-col items-center p-4 rounded-xl transition-all duration-300 hover:scale-105 hover:shadow-lg"
                   style="background: linear-gradient(135deg, {{ $media->color }}20 0%, {{ $media->color }}10 100%); border: 1px solid {{ $media->color }}30">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-3 transition-transform duration-300 group-hover:scale-110" 
                         style="background-color: {{ $media->color }}20; color: {{ $media->color }}">
                        {!! $media->icon_html !!}
                    </div>
                    <span class="text-sm font-medium text-gray-900 saudi-regular text-center">{{ $media->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
@endif
