@php
    $branches = \App\Models\Branch::active()->ordered()->get();
@endphp

@if($branches->count() > 0)
    <div class="space-y-3">
        <h3 class="text-lg font-semibold text-gray-900 saudi-bold">فروعنا</h3>
        <div class="space-y-2">
            @foreach($branches as $branch)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                    <div class="flex items-center space-x-3 space-x-reverse">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 saudi-regular">{{ $branch->name }}</p>
                            <p class="text-xs text-gray-500 saudi-regular">{{ $branch->location }}</p>
                        </div>
                    </div>
                    @if($branch->phone)
                        <a href="tel:{{ $branch->formatted_phone }}" 
                           class="text-sm text-indigo-600 hover:text-indigo-900 saudi-regular">
                            {{ $branch->phone }}
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif
