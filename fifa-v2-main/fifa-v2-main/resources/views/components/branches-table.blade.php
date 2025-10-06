@php
    $branches = \App\Models\Branch::active()->ordered()->get();
@endphp

@if($branches->count() > 0)
    <div class="space-y-4">
        <h3 class="text-lg font-semibold text-gray-900 saudi-bold">فروعنا</h3>
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                                الفرع
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                                الموقع
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                                الهاتف
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider saudi-regular">
                                المدير
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($branches as $branch)
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8">
                                            <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="mr-3">
                                            <div class="text-sm font-medium text-gray-900 saudi-regular">{{ $branch->name }}</div>
                                            <div class="text-sm text-gray-500 saudi-regular">{{ $branch->branch_number }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 saudi-regular">{{ $branch->location }}</div>
                                    @if($branch->address)
                                        <div class="text-sm text-gray-500 saudi-regular">{{ \Illuminate\Support\Str::limit($branch->address, 40) }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($branch->phone)
                                        <a href="tel:{{ $branch->formatted_phone }}" 
                                           class="text-sm text-indigo-600 hover:text-indigo-900 saudi-regular">
                                            {{ $branch->phone }}
                                        </a>
                                    @else
                                        <span class="text-sm text-gray-400 saudi-regular">غير محدد</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($branch->manager_name)
                                        <div class="text-sm text-gray-900 saudi-regular">{{ $branch->manager_name }}</div>
                                        @if($branch->manager_phone)
                                            <a href="tel:{{ $branch->formatted_manager_phone }}" 
                                               class="text-sm text-gray-500 hover:text-gray-700 saudi-regular">
                                                {{ $branch->manager_phone }}
                                            </a>
                                        @endif
                                    @else
                                        <span class="text-sm text-gray-400 saudi-regular">غير محدد</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
