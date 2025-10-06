@php
    $companySections = \App\Models\CompanySection::active()->ordered()->get();
@endphp

@if($companySections->count() > 0)
    <div class="company-sections-simple">
        <h3 class="text-lg font-semibold text-gray-900 saudi-bold mb-4">أقسام الشركة</h3>
        <div class="flex flex-wrap gap-2">
            @foreach($companySections as $section)
                <div class="inline-flex items-center space-x-2 space-x-reverse px-3 py-2 bg-white rounded-full shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                    <div class="w-4 h-4 rounded-full" style="background-color: {{ $section->color }};"></div>
                    <span class="text-sm font-medium text-gray-900 saudi-regular">{{ $section->name }}</span>
                    <a href="tel:{{ $section->formatted_contact_number }}" 
                       class="text-xs text-indigo-600 hover:text-indigo-900 saudi-regular">
                        {{ $section->contact_number }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endif
