@php
    $companySections = \App\Models\CompanySection::active()->ordered()->get();
@endphp

@if($companySections->count() > 0)
    <div class="company-sections-grid">
        <h3 class="text-lg font-semibold text-gray-900 saudi-bold mb-4">أقسام الشركة</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($companySections as $section)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200 p-4">
                    <div class="flex items-start space-x-3 space-x-reverse">
                        <div class="flex-shrink-0 p-3 rounded-lg" style="background-color: {{ $section->color }}20; color: {{ $section->color }};">
                            {!! $section->icon_html !!}
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-medium text-gray-900 saudi-regular mb-1">{{ $section->name }}</h4>
                            <p class="text-xs text-gray-500 saudi-regular mb-2 line-clamp-2">{{ $section->description }}</p>
                            <a href="tel:{{ $section->formatted_contact_number }}" 
                               class="inline-flex items-center text-xs font-medium text-indigo-600 hover:text-indigo-900 saudi-regular">
                                <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                {{ $section->contact_number }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
