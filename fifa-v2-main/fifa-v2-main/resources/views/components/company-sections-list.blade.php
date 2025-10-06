@php
    $companySections = \App\Models\CompanySection::active()->ordered()->get();
@endphp

@if($companySections->count() > 0)
    <div class="company-sections-list">
        <h3 class="text-lg font-semibold text-gray-900 saudi-bold mb-4">أقسام الشركة</h3>
        <div class="space-y-3">
            @foreach($companySections as $section)
                <div class="flex items-center space-x-3 space-x-reverse p-3 bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                    <div class="flex-shrink-0 p-2 rounded-lg" style="background-color: {{ $section->color }}20; color: {{ $section->color }};">
                        {!! $section->icon_html !!}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-medium text-gray-900 saudi-regular truncate">{{ $section->name }}</h4>
                        <p class="text-xs text-gray-500 saudi-regular truncate">{{ $section->short_description }}</p>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="tel:{{ $section->formatted_contact_number }}" 
                           class="inline-flex items-center px-2 py-1 text-xs font-medium text-indigo-600 hover:text-indigo-900 saudi-regular">
                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            {{ $section->contact_number }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
