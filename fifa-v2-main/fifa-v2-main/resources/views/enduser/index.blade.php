
@extends('enduser.layouts.app')
@section('content')
      <div class="container mx-auto px-2 md:px-4 max-w-4xl">
        <div class="main-card rounded-2xl overflow-hidden">
            
            <!-- Trust Badge -->
            <div class="absolute top-4 left-4 z-20">
                <div class="trust-badge flex items-center gap-2 px-4 py-2 rounded-full text-white text-sm saudi-bold shadow-lg">
                    <svg class="w-5 h-5 trust-check" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span>صفحة موثوقة</span>
                </div>
            </div>
            
                <!-- Dynamic Content Banner -->
                <div class="relative">
                    @if(isset($content) && $content->count() > 0 && $content->first()->hasImage())
                    <a href="https://fyfaa.com/" target="_blank" rel="noopener noreferrer" class="block cursor-pointer">
                            <img src="{{ $content->first()->image_url }}" 
                                 alt="{{ $content->first()->title ?? 'عطارة فيفا - بانر الشركة' }}" 
                                 class="banner-image dynamic-banner"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <div class="absolute inset-0 bg-black/20"></div>
                    </a>
                        
                        <!-- Fallback Banner -->
                        <div style="display: none;" class="relative">
                            <a href="https://fyfaa.com/" target="_blank" rel="noopener noreferrer" class="block cursor-pointer">
                                <img src="{{ asset('assest/banner.jpeg') }}" alt="عطارة فيفا - بانر الشركة" class="banner-image">
                                <div class="absolute inset-0 bg-black/20"></div>
                            </a>
                        </div>
                    @else
                        <!-- Default Banner -->
                        <a href="https://fyfaa.com/" target="_blank" rel="noopener noreferrer" class="block cursor-pointer">
                            <img src="{{ asset('assest/banner.jpeg') }}" alt="عطارة فيفا - بانر الشركة" class="banner-image">
                            <div class="absolute inset-0 bg-black/20"></div>
                        </a>
                    @endif
                
                <!-- Share Button -->
                <div class="absolute top-4 right-4">
                    <div class="relative">
                        <button onclick="fyfaApp.toggleShareMenu()" 
                                aria-label="مشاركة الصفحة"
                                class="group relative flex items-center justify-center w-12 h-12 rounded-full bg-white/90 backdrop-blur-sm border border-white/20 text-[#645448] hover:bg-[#645448] hover:text-white transition-all duration-300 ease-in-out hover:scale-110 active:scale-95 hover:shadow-lg">
                            <!-- Share Icon -->
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"/>
                            </svg>
                        </button>
                        
                        <!-- Share Menu -->
                        <div id="shareMenu" class="absolute top-14 right-0 bg-white rounded-lg shadow-lg border border-gray-200 py-2 min-w-[200px] opacity-0 invisible transition-all duration-300 ease-in-out transform scale-95">
                            <!-- WhatsApp Share -->
                            <a href="https://wa.me/?text=عطارة فيفا - أكثر من 45 عامًا من الخبرة في تقديم أفضل الأعشاب والبهارات%0A" + encodeURIComponent(window.location.href)
                               target="_blank"
                               rel="noopener noreferrer"
                               class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                                <span class="saudi-regular">مشاركة عبر WhatsApp</span>
                            </a>
                            
                            <!-- Facebook Share -->
                            <a href="https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(window.location.href)
                               target="_blank"
                               rel="noopener noreferrer"
                               class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                <span class="saudi-regular">مشاركة عبر Facebook</span>
                            </a>
                            
                            <!-- Twitter Share -->
                            <a href="https://twitter.com/intent/tweet?text=عطارة فيفا - أكثر من 45 عامًا من الخبرة في تقديم أفضل الأعشاب والبهارات&url=" + encodeURIComponent(window.location.href)
                               target="_blank"
                               rel="noopener noreferrer"
                               class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 1200 1227">
                                    <path d="M714.2 519.7L1160 0H1060.7L667.4 450.9 338.3 0H0l460.8 635.6L0 1227h99.3l409-474.8L861.7 1227H1200L714.2 519.7zm-144.7 168l-47.5-65.5L163.3 79.9h146.5l301.5 416.2 47.5 65.5 381.1 525.8H893.3L569.5 687.7z"/>
                                </svg>
                                <span class="saudi-regular">مشاركة عبر Twitter</span>
                            </a>
                            
                            <!-- Instagram Share -->
                            <a href="https://www.instagram.com/atarfifa" 
                               target="_blank"
                               rel="noopener noreferrer"
                               class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-5 h-5 text-pink-500" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                                <span class="saudi-regular">مشاركة عبر Instagram</span>
                            </a>
                            
                            <!-- Snapchat Share -->
                            <a href="https://www.snapchat.com/add/atarfifa" 
                               target="_blank"
                               rel="noopener noreferrer"
                               class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 512 512">
                                    <path d="M256 32c-79 0-144 65-144 144 0 37-15 66-42 75-12 4-19 16-15 28 6 18 26 31 49 33 11 1 19 10 19 21v6c0 9-7 16-16 16h-8c-11 0-20 9-20 20 0 6 2 12 6 16 17 19 42 31 69 34 10 1 18 10 18 20v12c0 9-7 16-16 16h-8c-9 0-16 7-16 16 0 7 4 13 10 15 33 12 68 19 104 19s71-7 104-19c6-2 10-8 10-15 0-9-7-16-16-16h-8c-9 0-16-7-16-16v-12c0-10 8-19 18-20 27-3 52-15 69-34 4-4 6-10 6-16 0-11-9-20-20-20h-8c-9 0-16-7-16-16v-6c0-11 8-20 19-21 23-2 43-15 49-33 4-12-3-24-15-28-27-9-42-38-42-75 0-79-65-144-144-144z"/>
                                </svg>
                                <span class="saudi-regular">مشاركة عبر Snapchat</span>
                            </a>
                            
                            <!-- Copy Link -->
                            <button onclick="fyfaApp.copyToClipboard(window.location.href); fyfaApp.toggleShareMenu();"
                                    class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200 w-full text-right">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <span class="saudi-regular">نسخ الرابط</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Content Container -->
            <div class="p-6 md:p-8">
                
                <!-- Welcome Section -->
                <div class="text-center mb-8 md:mb-12">
                    
                    <h1 class="saudi-bold text-2xl md:text-3xl lg:text-4xl text-primary mb-3 md:mb-4 dynamic-title">
                        @if(isset($content) && $content->count() > 0 && $content->first()->title)
                            {{ $content->first()->title }}
                        @else
                            شركة عطارة فيفا التجارية
                        @endif
                    </h1>
                    <p class="text-base md:text-lg text-gray-600 max-w-3xl mx-auto px-4 leading-relaxed dynamic-description">
                        @if(isset($content) && $content->count() > 0 && $content->first()->description)
                            {{ $content->first()->description }}
                        @else
                            عطارة فيفا - أكثر من 45 عامًا من الخبرة في تقديم أفضل الأعشاب، البهارات، والمنتجات الغذائية. نختار بعناية لنضمن لكم الجودة والتميز، ونفخر بأننا الأفضل في المملكة.
                        @endif
                    </p>
                    
                    <!-- Services from Content Management -->
                    

                    <!-- Trust Indicators -->
                    @if(isset($content) && $content->count())
                        <div class="grid grid-cols-2 md:flex md:flex-row md:flex-wrap justify-center items-center gap-3 md:gap-6 mt-6 md:mt-8">
                            @foreach($content as $item)
                                @foreach([1,2,3,4] as $i)
                                    @php
                                        $service = $item['service'.$i] ?? null;
                                    @endphp
                                    @if($service)
                                        <div class="flex items-center gap-2 
                                            @if($i == 1) bg-green-50 border-green-200 @endif
                                            @if($i == 2) bg-blue-50 border-blue-200 @endif
                                            @if($i == 3) bg-yellow-50 border-yellow-200 @endif
                                            @if($i == 4) bg-purple-50 border-purple-200 @endif
                                            px-3 md:px-4 py-2 rounded-full border">
                                            @if($i == 1)
                                                <!-- Icon for Service 1 -->
                                                <svg class="w-4 h-4 md:w-5 md:h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                            @elseif($i == 2)
                                                <!-- Icon for Service 2 -->
                                                <svg class="w-4 h-4 md:w-5 md:h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                            @elseif($i == 3)
                                                <!-- Icon for Service 3 -->
                                                <svg class="w-4 h-4 md:w-5 md:h-5 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @elseif($i == 4)
                                                <!-- Icon for Service 4 -->
                                                <svg class="w-4 h-4 md:w-5 md:h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                                </svg>
                                            @endif
                                            <span class="text-xs md:text-sm saudi-bold 
                                                @if($i == 1) text-green-700 @endif
                                                @if($i == 2) text-blue-700 @endif
                                                @if($i == 3) text-yellow-700 @endif
                                                @if($i == 4) text-purple-700 @endif
                                            ">
                                                {{ $service }}
                                            </span>
                                        </div>
                                    @endif
                                @endforeach
                                @break
                            @endforeach
                        </div>
                    @endif
                </div>
                
                <!-- Shopping & Apps Section -->
                <div class="mb-8 md:mb-12">
                    <h2 class="section-title saudi-bold text-xl md:text-2xl text-primary mb-4 md:mb-5 text-center">تسوق معنا</h2>
                    
                    <!-- Mobile Layout: 2 Columns Grid -->
                    <div class="block md:hidden">
                        <!-- Row 1: Shopping & App Store -->
                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <!-- Shopping Button -->
                            <a href="https://fyfaa.com/" target="_blank" rel="noopener noreferrer" 
                               class="icon-button flex items-center justify-start gap-2 px-4 py-3 rounded-lg border border-[#645448] text-[#645448] hover:bg-[#a7a26d] hover:text-white transition-colors duration-200 font-medium">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span>تسوق عبر متجرنا</span>
                            </a>
                            
                            <!-- App Store -->
                            <a href="https://apps.apple.com/us/app/%D8%B9%D8%B7%D8%A7%D8%B1%D8%A9-%D9%81%D9%8A%D9%81%D8%A7/id1537365676" target="_blank" rel="noopener noreferrer" 
                               class="icon-button flex items-center justify-start gap-2 px-4 py-3 rounded-lg border border-[#645448] text-[#645448] hover:bg-[#a7a26d] hover:text-white transition-colors duration-200 font-medium">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                                </svg>
                                <span>App Store</span>
                            </a>
                        </div>
                        
                        <!-- Row 2: Google Play & WhatsApp -->
                        <div class="grid grid-cols-2 gap-3">
                            <!-- Google Play -->
                            <a href="https://play.google.com/store/apps/details?id=store.zid.itarahfifa.zstores" target="_blank" rel="noopener noreferrer" 
                               class="icon-button flex items-center justify-start gap-2 px-4 py-3 rounded-lg border border-[#645448] text-[#645448] hover:bg-[#a7a26d] hover:text-white transition-colors duration-200 font-medium">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M3,20.5V3.5C3,2.91 3.34,2.39 3.84,2.15L13.69,12L3.84,21.85C3.34,21.6 3,21.09 3,20.5M16.81,15.12L6.05,21.34L14.54,12.85L16.81,15.12M20.16,10.81C20.5,11.08 20.75,11.5 20.75,12C20.75,12.5 20.53,12.9 20.18,13.18L17.89,14.5L15.39,12L17.89,9.5L20.16,10.81M6.05,2.66L16.81,8.88L14.54,11.15L6.05,2.66Z"/>
                                </svg>
                                <span>Google Play</span>
                            </a>
                            
                            <!-- WhatsApp Order -->
                            <a href="https://wa.me/966555630192" target="_blank" rel="noopener noreferrer" 
                               class="icon-button flex items-center justify-start gap-2 px-4 py-3 rounded-lg border border-[#645448] text-[#645448] hover:bg-[#a7a26d] hover:text-white transition-colors duration-200 font-medium">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                                <span>اطلب واتساب</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Desktop Layout: Single Row -->
                    <div class="hidden md:flex items-center justify-center gap-4 max-w-4xl mx-auto">
                        <!-- Shopping Button -->
                        <a href="https://fyfaa.com/" target="_blank" rel="noopener noreferrer" 
                           class="icon-button flex items-center justify-center gap-2 px-4 py-3 rounded-lg border border-[#645448] text-[#645448] hover:bg-[#a7a26d] hover:text-white transition-colors duration-200 flex-1 max-w-xs font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span>تسوق عبر متجرنا</span>
                        </a>
                        
                        <!-- App Store -->
                        <a href="https://apps.apple.com/us/app/%D8%B9%D8%B7%D8%A7%D8%B1%D8%A9-%D9%81%D9%8A%D9%81%D8%A7/id1537365676" target="_blank" rel="noopener noreferrer" 
                           class="icon-button flex items-center justify-center gap-2 px-4 py-3 rounded-lg border border-[#645448] text-[#645448] hover:bg-[#a7a26d] hover:text-white transition-colors duration-200 flex-1 max-w-xs font-medium">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
                            </svg>
                            <span>App Store</span>
                        </a>
                        
                        <!-- Google Play -->
                        <a href="https://play.google.com/store/apps/details?id=store.zid.itarahfifa.zstores" target="_blank" rel="noopener noreferrer" 
                           class="icon-button flex items-center justify-center gap-2 px-4 py-3 rounded-lg border border-[#645448] text-[#645448] hover:bg-[#a7a26d] hover:text-white transition-colors duration-200 flex-1 max-w-xs font-medium">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3,20.5V3.5C3,2.91 3.34,2.39 3.84,2.15L13.69,12L3.84,21.85C3.34,21.6 3,21.09 3,20.5M16.81,15.12L6.05,21.34L14.54,12.85L16.81,15.12M20.16,10.81C20.5,11.08 20.75,11.5 20.75,12C20.75,12.5 20.53,12.9 20.18,13.18L17.89,14.5L15.39,12L17.89,9.5L20.16,10.81M6.05,2.66L16.81,8.88L14.54,11.15L6.05,2.66Z"/>
                            </svg>
                            <span>Google Play</span>
                        </a>
                        
                        <!-- WhatsApp Order -->
                        <a href="https://wa.me/966555630192" target="_blank" rel="noopener noreferrer" 
                           class="icon-button flex items-center justify-center gap-2 px-4 py-3 rounded-lg border border-[#645448] text-[#645448] hover:bg-[#a7a26d] hover:text-white transition-colors duration-200 flex-1 max-w-xs font-medium">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                            <span>اطلب واتساب</span>
                        </a>
                    </div>
                </div>
                
              
                
                <!-- Social Media Links -->
                <div class="mb-8 md:mb-12">
                    <h2 class="section-title saudi-bold text-xl md:text-2xl text-primary mb-4 md:mb-5 text-center">تابعنا</h2>
                    
                    @if($socialMedia->count() > 0)
                    <div class="grid grid-cols-4 gap-3 max-w-4xl mx-auto">
                            @foreach($socialMedia as $platform)
                                <a href="{{ $platform->formatted_url }}" 
                           target="_blank" 
                           rel="noopener noreferrer"
                                   aria-label="تابعنا على {{ $platform->name }}"
                           class="group relative flex items-center justify-center gap-2 px-4 py-3 rounded-xl border border-[#645448] text-[#645448] hover:bg-gradient-to-r hover:from-[#645448] hover:to-[#a7a26d] hover:text-white transition-all duration-300 ease-in-out hover:scale-105 active:scale-95 hover:shadow-lg">
                            <!-- Background Circle with Gradient -->
                            <div class="absolute inset-0 bg-gradient-to-r from-[#645448]/20 to-[#a7a26d]/20 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                                    <!-- Platform Icon -->
                                    <div class="w-8 h-8 relative z-10 text-[#645448] group-hover:text-white transition-colors duration-300">
                                        @switch(strtolower(trim($platform->name)))
                                            @case('instagram')
                                                 <!-- Instagram Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 relative z-10" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                            
                                                @break
                                            
                                            @case('facebook')
                                                <!-- Facebook Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 relative z-10" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                                                @break
                                            
                                            @case('twitter')
                                            @case('x')
                                                   <!-- Twitter Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 relative z-10" fill="currentColor" viewBox="0 0 1200 1227" aria-hidden="true">
                                <path d="M714.2 519.7L1160 0H1060.7L667.4 450.9 338.3 0H0l460.8 635.6L0 1227h99.3l409-474.8L861.7 1227H1200L714.2 519.7zm-144.7 168l-47.5-65.5L163.3 79.9h146.5l301.5 416.2 47.5 65.5 381.1 525.8H893.3L569.5 687.7z"/>
                            </svg>
                                                @break
                                            
                                            @case('tiktok')
                                                 <!-- TikTok Icon -->
                            <svg class="w-8 h-8 relative z-10" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                            </svg>
                                                @break
                                            
                                            @case('خرائط')
                                            @case('google')
                                              <!-- Google Maps Icon -->
                            <svg class="w-8 h-8 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                                                @break
                                            
                                            @case('snapchat')
                                                   <!-- Snapchat Icon -->
                            <svg class="w-8 h-8 relative z-10" fill="currentColor" viewBox="0 0 512 512">
                                <path d="M256 32c-79 0-144 65-144 144 0 37-15 66-42 75-12 4-19 16-15 28 6 18 26 31 49 33 11 1 19 10 19 21v6c0 9-7 16-16 16h-8c-11 0-20 9-20 20 0 6 2 12 6 16 17 19 42 31 69 34 10 1 18 10 18 20v12c0 9-7 16-16 16h-8c-9 0-16 7-16 16 0 7 4 13 10 15 33 12 68 19 104 19s71-7 104-19c6-2 10-8 10-15 0-9-7-16-16-16h-8c-9 0-16-7-16-16v-12c0-10 8-19 18-20 27-3 52-15 69-34 4-4 6-10 6-16 0-11-9-20-20-20h-8c-9 0-16-7-16-16v-6c0-11 8-20 19-21 23-2 43-15 49-33 4-12-3-24-15-28-27-9-42-38-42-75 0-79-65-144-144-144z"/>
                            </svg>
                                                @break
                                            
                                            @case('youtube')
                                            @case('يوتيوب')
                                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M23.498 6.186a2.998 2.998 0 0 0-2.116-2.123C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.382.563A2.998 2.998 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a2.998 2.998 0 0 0 2.116 2.123C4.5 20.5 12 20.5 12 20.5s7.5 0 9.382-.563a2.998 2.998 0 0 0 2.116-2.123C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.75 15.568V8.432L15.818 12 9.75 15.568z"/>
                                                </svg>
                                                @break
                                            
                                            @case('whatsapp')
                                            @case('واتساب')
                                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                                </svg>
                                                @break
                                            
                                            @case('linkedin')
                                            @case('لينكد إن')
                                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                                </svg>
                                                @break
                                            
                                            @case('telegram')
                                            @case('تيليجرام')
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                                                </svg>
                                                  @break

                                              @case('pinterest')
                                                    <!-- Pinterest Icon -->     
                                                  <svg class="w-8 h-8 relative z-10"
fill="currentColor" viewBox="0 0 24 24">
                                                      <path d="M12 0C5.373 0 0 5.372 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738.098.119.112.224.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12 0-6.628-5.373-12-12-12z"/>
                                                  </svg>
                                                  @break

                                              @case('threads')
                                                    <!-- Threads Icon -->     
                                                  <svg class="w-8 h-8 relative z-10"
fill="currentColor" viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg">
                                                      <path d="M141.537 88.9883C140.71 88.5919 139.87 88.2104 139.019 87.8451C137.537 60.5382 122.616 44.905 97.5619 44.745C97.4484 44.7443 97.3355 44.7443 97.222 44.7443C82.2364 44.7443 69.7731 51.1409 62.102 62.7807L75.881 72.2328C81.6116 63.5383 90.6052 61.6848 97.2286 61.6848C97.3051 61.6848 97.3819 61.6848 97.4576 61.6855C105.707 61.7381 111.932 64.1366 115.961 68.814C118.893 72.2193 120.854 76.925 121.825 82.8638C114.511 81.6207 106.601 81.2385 98.145 81.7233C74.3247 83.0954 59.0111 96.9879 60.0396 116.292C60.5615 126.084 65.4397 134.508 73.775 140.011C80.8224 144.663 89.899 146.938 99.3323 146.423C111.79 145.74 121.563 140.987 128.381 132.296C133.559 125.696 136.834 117.143 138.28 106.366C144.217 109.949 148.617 114.664 151.047 120.332C155.179 129.967 155.42 145.8 142.501 158.708C131.182 170.016 117.576 174.908 97.0135 175.059C74.2042 174.89 56.9538 167.575 45.7381 153.317C35.2355 139.966 29.8077 120.682 29.6052 96C29.8077 71.3178 35.2355 52.0336 45.7381 38.6827C56.9538 24.4249 74.2039 17.11 97.0132 16.9405C119.988 17.1113 137.539 24.4614 149.184 38.788C154.894 45.8136 159.199 54.6488 162.037 64.9503L178.184 60.6422C174.744 47.9622 169.331 37.0357 161.965 27.974C147.036 9.60668 125.202 0.195148 97.0695 0H96.9569C68.8816 0.19447 47.2921 9.6418 32.7883 28.0793C19.8819 44.4864 13.2244 67.3157 13.0007 95.9325L13 96L13.0007 96.0675C13.2244 124.684 19.8819 147.514 32.7883 163.921C47.2921 182.358 68.8816 191.806 96.9569 192H97.0695C122.03 191.827 139.624 185.292 154.118 170.811C173.081 151.866 172.51 128.119 166.26 113.541C161.776 103.087 153.227 94.5962 141.537 88.9883ZM98.4405 129.507C88.0005 130.095 77.1544 125.409 76.6196 115.372C76.2232 107.93 81.9158 99.626 99.0812 98.6368C101.047 98.5234 102.976 98.468 104.871 98.468C111.106 98.468 116.939 99.0737 122.242 100.233C120.264 124.935 108.662 128.946 98.4405 129.507Z"/>
                                                  </svg>
                                                  @break

                                              @case('reddit')
                                                    <!-- Reddit Icon -->     
                                                  <svg class="w-8 h-8 relative z-10"
fill="currentColor" viewBox="0 0 24 24">
                                                      <path d="M12 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0zm5.01 4.744c.688 0 1.25.561 1.25 1.249a1.25 1.25 0 0 1-2.498.056l-2.597-.547-.8 3.747c1.824.07 3.48.632 4.674 1.488.308-.309.73-.491 1.207-.491.968 0 1.754.786 1.754 1.754 0 .716-.435 1.333-1.01 1.614a3.111 3.111 0 0 1 .042.52c0 2.694-3.13 4.87-7.004 4.87-3.874 0-7.004-2.176-7.004-4.87 0-.183.015-.366.043-.534A1.748 1.748 0 0 1 4.028 12c0-.968.786-1.754 1.754-1.754.463 0 .898.196 1.207.49 1.207-.883 2.878-1.43 4.744-1.487l.885-4.182a.342.342 0 0 1 .14-.197.35.35 0 0 1 .238-.042l2.906.617a1.214 1.214 0 0 1 1.108-.701zM9.25 12C8.561 12 8 12.562 8 13.25c0 .687.561 1.248 1.25 1.248.687 0 1.248-.561 1.248-1.249 0-.688-.561-1.249-1.249-1.249zm5.5 0c-.687 0-1.248.561-1.248 1.25 0 .687.561 1.248 1.249 1.248.688 0 1.249-.561 1.249-1.249 0-.687-.562-1.249-1.25-1.249zm-5.466 3.99a.327.327 0 0 0-.231.094.33.33 0 0 0 0 .463c.842.842 2.484.913 2.961.913.477 0 2.105-.056 2.961-.913a.361.361 0 0 0 .029-.463.33.33 0 0 0-.464 0c-.547.533-1.684.73-2.512.73-.828 0-1.979-.196-2.512-.73a.326.326 0 0 0-.232-.095z"/>
                                                  </svg>
                                                  @break

                                              @default
                                                <!-- أيقونة افتراضية -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                                </svg>
                                        @endswitch
                            </div>
                            
                            <!-- Text Label -->
                                    <span class="text-sm saudi-regular relative z-10 hidden sm:inline">{{ $platform->name }}</span>
                            
                            <!-- Tooltip -->
                            <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-all duration-300 bg-[#645448] text-[#a7a26d] px-3 py-1 text-xs rounded-lg whitespace-nowrap pointer-events-none">
                                        تابعنا على {{ $platform->name }}
                                <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-[#645448]"></div>
                            </div>
                        </a>
                            @endforeach
                            </div>
                    @else
                        <div class="text-center text-gray-500 saudi-regular">
                            <p>لا توجد منصات تواصل اجتماعي متاحة حالياً</p>
                            </div>
                    @endif
                </div>
                
                <!-- Branches Section -->
                <div class="mb-8 md:mb-12">
                    <h2 class="section-title saudi-bold text-xl md:text-2xl text-primary mb-4 md:mb-5 text-center">فروعنا</h2>
                    
                    @if($branches->count() > 0)
                    <!-- Branch Trust Indicator -->
                    <div class="flex justify-center mb-8 px-4">
                        <div class="w-full max-w-md bg-[#f9f9f9] border border-gray-200 rounded-lg px-6 py-3 shadow-sm">
                            <div class="text-center">
                                <p class="text-gray-700 saudi-regular leading-relaxed flex items-center justify-center gap-2">
                                    <span class="text-2xl font-bold text-gray-800">{{ $branches->count() }}</span>
                                    <span class="text-base">فروع موزعة في أنحاء المملكة</span>
                                </p>
                            </div>
                        </div>
                    </div>
                        
                        <!-- Branches Cards with Company Design Style -->
                        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($branches as $branch)
                                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                                    <button class="w-full p-4 text-right flex items-center justify-between hover:bg-gray-50 transition-colors duration-200"
                                            onclick="fyfaApp.toggleDepartment('branch-{{ $branch->id }}')"
                                            id="branch-{{ $branch->id }}-btn">
                                        <div class="flex items-center gap-3 flex-1">
                                            <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center flex-shrink-0">
                                                <div class="w-4 h-4 text-white">
                                                    <!-- Branch Icon -->
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="flex-1 text-right">
                                                <h3 class="saudi-bold text-base text-primary">{{ $branch->name }}</h3>
                                                @if(!empty($branch->location) && trim($branch->location) !== '')
                                                    <p class="text-xs text-gray-600 saudi-regular">{{ $branch->location }}</p>
                                                @else
                                                    <p class="text-xs text-gray-600 saudi-regular">فرع عطارة فيفا</p>
                                                @endif
                                            </div>
                                        </div>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-300 flex-shrink-0" 
                                             id="branch-{{ $branch->id }}-icon"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    
                                    <div class="department-content hidden" id="branch-{{ $branch->id }}-content">
                                        <div class="px-4 md:px-6 pb-4 md:pb-6 space-y-3">
                                            <div class="flex flex-col gap-2">
                                                <!-- زر الاتصال - Only show if phone exists -->
                                                @if(!empty($branch->phone) && trim($branch->phone) !== '')
                                                    <a href="tel:{{ $branch->formatted_phone }}" 
                                                       class="w-full bg-primary text-white px-4 py-3 rounded-lg text-center font-medium hover:bg-primary/90 transition-colors duration-200 flex items-center justify-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                        </svg>
                                                        <span>اتصال</span>
                                                    </a>
                                                @endif
                                                
                                                <!-- زر الواتساب -->
                                                @if(!empty($branch->whatsapp_phone) && trim($branch->whatsapp_phone) !== '')
                                                    @php
                                                        // تنسيق رقم الواتساب (بدون +)
                                                        $phone = preg_replace('/[^0-9]/', '', $branch->whatsapp_phone);
                                                        if (strlen($phone) == 10 && substr($phone, 0, 1) == '5') {
                                                            $whatsappNumber = '966' . $phone;
                                                        } elseif (strlen($phone) == 12 && substr($phone, 0, 3) == '966') {
                                                            $whatsappNumber = $phone;
                                                        } else {
                                                            $whatsappNumber = $phone;
                                                        }
                                                    @endphp
                                                    <a href="https://wa.me/{{ $whatsappNumber }}" 
                                                       target="_blank"
                                                       rel="noopener noreferrer"
                                                       class="w-full bg-green-500 text-white px-4 py-3 rounded-lg text-center font-medium hover:bg-green-600 transition-colors duration-200 flex items-center justify-center gap-2">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                                        </svg>
                                                        <span>واتساب</span>
                                                    </a>
                                                @endif
                                                
                                                <!-- زر الاتجاهات - Only show if location exists -->
                                                @if(!empty($branch->location) && trim($branch->location) !== '')
                                                    <button onclick="openDirections('{{ $branch->location }}')" 
                                                            class="w-full text-white px-4 py-3 rounded-lg text-center font-medium transition-colors duration-200 flex items-center justify-center gap-2" style="background-color: #a4a46b;">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        </svg>
                                                        <span>الاتجاهات</span>
                                                    </button>
                                                @endif
                                                
                                                <!-- Show message if no actions available -->
                                                @if(empty($branch->phone) && empty($branch->whatsapp_phone) && empty($branch->location))
                                                    <div class="text-center text-gray-500 saudi-regular text-sm py-2">
                                                        لا توجد معلومات اتصال متاحة
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-gray-500 saudi-regular">
                            <p>لا توجد فروع متاحة حالياً</p>
                        </div>
                    @endif
                </div>
                
                <!-- Additional Information Section -->
                <div class="mb-6 md:mb-8 bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl p-6 md:p-8 border border-gray-200">
                    <h2 class="section-title saudi-bold text-xl md:text-2xl text-primary mb-4 md:mb-5 text-center">معلومات إضافية</h2>
                    
                    <p class="text-sm md:text-base text-gray-600 text-center mb-6 md:mb-8 px-4">
                        موجودين لخدمتكم والاجابة على استفساراتك بافضل شكل
                    </p>
                    
                    <!-- Contact Buttons -->
                    <!-- Mobile Layout: 2 Columns Grid -->
                    <div class="block md:hidden mb-8">
                        <div class="grid grid-cols-2 gap-3">
                            <!-- WhatsApp Contact -->
                            <a href="https://wa.me/966555630192" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               aria-label="تواصل معنا عبر WhatsApp"
                               class="group relative flex items-center justify-start gap-2 px-3 py-3 rounded-xl border border-[#645448] text-[#645448] hover:bg-gradient-to-r hover:from-[#645448] hover:to-[#a7a26d] hover:text-white transition-all duration-300 ease-in-out hover:scale-105 active:scale-95 hover:shadow-lg">
                                <!-- Background Circle with Gradient -->
                                <div class="absolute inset-0 bg-gradient-to-r from-[#645448]/20 to-[#a7a26d]/20 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                
                                <!-- WhatsApp Icon -->
                                <svg class="w-6 h-6 flex-shrink-0 relative z-10" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                                
                                <!-- Text Label -->
                                <span class="text-sm saudi-bold relative z-10">تواصل معنا</span>
                            </a>
                            
                            <!-- Direct Call -->
                            <a href="tel:8002440226" 
                               aria-label="اتصل بنا مباشرة"
                               class="group relative flex items-center justify-start gap-2 px-3 py-3 rounded-xl border border-[#645448] text-[#645448] hover:bg-gradient-to-r hover:from-[#645448] hover:to-[#a7a26d] hover:text-white transition-all duration-300 ease-in-out hover:scale-105 active:scale-95 hover:shadow-lg">
                                <!-- Background Circle with Gradient -->
                                <div class="absolute inset-0 bg-gradient-to-r from-[#645448]/20 to-[#a7a26d]/20 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                
                                <!-- Phone Icon -->
                                <svg class="w-6 h-6 flex-shrink-0 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                
                                <!-- Text Label -->
                                <span class="text-sm saudi-bold relative z-10">اتصال مباشر</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Desktop Layout: 2 Columns Centered -->
                    <div class="hidden md:flex items-center justify-center gap-4 max-w-2xl mx-auto mb-8">
                        <!-- WhatsApp Contact -->
                        <a href="https://wa.me/966555630192" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           aria-label="تواصل معنا عبر WhatsApp"
                           class="group relative flex items-center justify-center gap-3 px-6 py-4 rounded-xl border border-[#645448] text-[#645448] hover:bg-gradient-to-r hover:from-[#645448] hover:to-[#a7a26d] hover:text-white transition-all duration-300 ease-in-out hover:scale-105 active:scale-95 hover:shadow-lg flex-1">
                            <!-- Background Circle with Gradient -->
                            <div class="absolute inset-0 bg-gradient-to-r from-[#645448]/20 to-[#a7a26d]/20 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            <!-- WhatsApp Icon -->
                            <svg class="w-6 h-6 relative z-10" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                            
                            <!-- Text Label -->
                            <span class="text-base saudi-bold relative z-10">تواصل معنا</span>
                            
                            <!-- Tooltip -->
                            <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-all duration-300 bg-[#645448] text-[#a7a26d] px-3 py-1 text-xs rounded-lg whitespace-nowrap pointer-events-none">
                                تواصل معنا عبر WhatsApp
                                <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-[#645448]"></div>
                            </div>
                        </a>
                        
                        <!-- Direct Call -->
                        <a href="tel:8002440226" 
                           aria-label="اتصل بنا مباشرة"
                           class="group relative flex items-center justify-center gap-3 px-6 py-4 rounded-xl border border-[#645448] text-[#645448] hover:bg-gradient-to-r hover:from-[#645448] hover:to-[#a7a26d] hover:text-white transition-all duration-300 ease-in-out hover:scale-105 active:scale-95 hover:shadow-lg flex-1">
                            <!-- Background Circle with Gradient -->
                            <div class="absolute inset-0 bg-gradient-to-r from-[#645448]/20 to-[#a7a26d]/20 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            <!-- Phone Icon -->
                            <svg class="w-6 h-6 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            
                            <!-- Text Label -->
                            <span class="text-base saudi-bold relative z-10">اتصال مباشر</span>
                            
                            <!-- Tooltip -->
                            <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-all duration-300 bg-[#645448] text-[#a7a26d] px-3 py-1 text-xs rounded-lg whitespace-nowrap pointer-events-none">
                                اتصل بنا مباشرة
                                <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-[#645448]"></div>
                            </div>
                        </a>
                    </div>
                    
                    <!-- Company Departments -->
                    @if($companySections->count() > 0)
                    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($companySections as $section)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <button class="w-full p-4 text-right flex items-center justify-between hover:bg-gray-50 transition-colors duration-200"
                                            onclick="fyfaApp.toggleDepartment('section-{{ $section->id }}')"
                                            id="section-{{ $section->id }}-btn">
                                <div class="flex items-center gap-3 flex-1">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0" style="background-color: {{ $section->color }};">
                                                <div class="w-4 h-4 text-white">
                                                    @switch(strtolower(trim($section->name)))
                                                        @case('المبيعات')
                                                        @case('sales')
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M7 4V2C7 1.45 7.45 1 8 1H16C16.55 1 17 1.45 17 2V4H20C20.55 4 21 4.45 21 5S20.55 6 20 6H19V19C19 20.1 18.1 21 17 21H7C5.9 21 5 20.1 5 19V6H4C3.45 6 3 5.55 3 5S3.45 4 4 4H7ZM9 3V4H15V3H9ZM7 6V19H17V6H7Z"/>
                                                                <path d="M9 8V17H11V8H9ZM13 8V17H15V8H13Z"/>
                                                            </svg>
                                                            @break
                                                        
                                                        @case('خدمة العملاء')
                                                        @case('customer service')
                                                        @case('customer support')
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9V7L15 1H5C3.89 1 3 1.89 3 3V21C3 22.11 3.89 23 5 23H19C20.11 23 21 22.11 21 21V9M19 9H14V4H5V21H19V9Z"/>
                                                                <path d="M12 12C13.66 12 15 13.34 15 15S13.66 18 12 18 9 16.66 9 15 10.34 12 12 12M12 10C9.79 10 8 11.79 8 14S9.79 18 12 18 16 16.21 16 14 14.21 10 12 10Z"/>
                                                            </svg>
                                                            @break
                                                        
                                                        @case('التسويق')
                                                        @case('marketing')
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M12 2L13.09 8.26L22 9L13.09 9.74L12 16L10.91 9.74L2 9L10.91 8.26L12 2Z"/>
                                                                <path d="M19 15L20.09 18.26L24 19L20.09 19.74L19 23L17.91 19.74L14 19L17.91 18.26L19 15Z"/>
                                                                <path d="M5 11L6.09 13.26L9 14L6.09 14.74L5 17L3.91 14.74L1 14L3.91 13.26L5 11Z"/>
                                                            </svg>
                                                            @break
                                                        
                                                        @case('المالية')
                                                        @case('finance')
                                                        @case('المحاسبة')
                                                        @case('accounting')
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M11.8 10.9C9.53 10.31 8.8 9.7 8.8 8.75C8.8 7.66 9.81 6.9 11.5 6.9C13.28 6.9 13.94 7.75 14 9H16.21C16.14 7.33 15.31 5.7 13.5 5.19V3H10.5V5.16C8.86 5.58 7.3 6.84 7.3 8.77C7.3 11.08 9.1 12.23 11.8 12.9C14.28 13.5 14.7 14.38 14.7 15.31C14.7 16 14.2 17.1 12.5 17.1C10.66 17.1 9.91 16.18 9.86 15H7.61C7.67 16.85 9.08 18.42 11.5 18.83V21H14.5V18.85C16.85 18.5 18.2 16.62 18.2 15.3C18.2 12.46 15.73 11.5 11.8 10.9Z"/>
                                                            </svg>
                                                            @break
                                                        
                                                        @case('الموارد البشرية')
                                                        @case('hr')
                                                        @case('human resources')
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M16 4C18.2 4 20 5.8 20 8S18.2 12 16 12 12 10.2 12 8 13.8 4 16 4M16 14C20.4 14 24 15.8 24 18V20H8V18C8 15.8 11.6 14 16 14M8 4C10.2 4 12 5.8 12 8S10.2 12 8 12 4 10.2 4 8 5.8 4 8 4M8 14C12.4 14 16 15.8 16 18V20H0V18C0 15.8 3.6 14 8 14Z"/>
                                                            </svg>
                                                            @break
                                                        
                                                        @case('التقنية')
                                                        @case('it')
                                                        @case('technology')
                                                        @case('تقنية المعلومات')
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M12,6A6,6 0 0,0 6,12A6,6 0 0,0 12,18A6,6 0 0,0 18,12A6,6 0 0,0 12,6M12,8A4,4 0 0,1 16,12A4,4 0 0,1 12,16A4,4 0 0,1 8,12A4,4 0 0,1 12,8Z"/>
                                                            </svg>
                                                            @break
                                                        
                                                        @case('العمليات')
                                                        @case('operations')
                                                        @case('الإنتاج')
                                                        @case('production')
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M12,2A10,10 0 0,1 22,12A10,10 0 0,1 12,22A10,10 0 0,1 2,12A10,10 0 0,1 12,2M12,4A8,8 0 0,0 4,12A8,8 0 0,0 12,20A8,8 0 0,0 20,12A8,8 0 0,0 12,4M12,6A6,6 0 0,1 18,12A6,6 0 0,1 12,18A6,6 0 0,1 6,12A6,6 0 0,1 12,6M12,8A4,4 0 0,0 8,12A4,4 0 0,0 12,16A4,4 0 0,0 16,12A4,4 0 0,0 12,8Z"/>
                                                            </svg>
                                                            @break
                                                        
                                                        @case('الجودة')
                                                        @case('quality')
                                                        @case('مراقبة الجودة')
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M9,20.42L2.79,14.21L5.62,11.38L9,14.77L18.88,4.88L21.71,7.71L9,20.42Z"/>
                                                            </svg>
                                                            @break
                                                        
                                                        @case('المشتريات')
                                                        @case('procurement')
                                                        @case('التوريد')
                                                        @case('supply')
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M7,4V2A1,1 0 0,1 8,1H16A1,1 0 0,1 17,2V4H20A1,1 0 0,1 21,5V9A1,1 0 0,1 20,10H19V19A2,2 0 0,1 17,21H7A2,2 0 0,1 5,19V10H4A1,1 0 0,1 3,9V5A1,1 0 0,1 4,4H7M9,3V4H15V3H9M7,6V8H17V6H7M7,10V19H17V10H7Z"/>
                                                            </svg>
                                                  @break

                                              @case('pinterest')
                                                    <!-- Pinterest Icon -->     
                                                  <svg class="w-8 h-8 relative z-10"
fill="currentColor" viewBox="0 0 24 24">
                                                      <path d="M12 0C5.373 0 0 5.372 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738.098.119.112.224.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.631-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12 0-6.628-5.373-12-12-12z"/>
                                                  </svg>
                                                  @break

                                              @case('threads')
                                                    <!-- Threads Icon -->     
                                                  <svg class="w-8 h-8 relative z-10"
fill="currentColor" viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg">
                                                      <path d="M141.537 88.9883C140.71 88.5919 139.87 88.2104 139.019 87.8451C137.537 60.5382 122.616 44.905 97.5619 44.745C97.4484 44.7443 97.3355 44.7443 97.222 44.7443C82.2364 44.7443 69.7731 51.1409 62.102 62.7807L75.881 72.2328C81.6116 63.5383 90.6052 61.6848 97.2286 61.6848C97.3051 61.6848 97.3819 61.6848 97.4576 61.6855C105.707 61.7381 111.932 64.1366 115.961 68.814C118.893 72.2193 120.854 76.925 121.825 82.8638C114.511 81.6207 106.601 81.2385 98.145 81.7233C74.3247 83.0954 59.0111 96.9879 60.0396 116.292C60.5615 126.084 65.4397 134.508 73.775 140.011C80.8224 144.663 89.899 146.938 99.3323 146.423C111.79 145.74 121.563 140.987 128.381 132.296C133.559 125.696 136.834 117.143 138.28 106.366C144.217 109.949 148.617 114.664 151.047 120.332C155.179 129.967 155.42 145.8 142.501 158.708C131.182 170.016 117.576 174.908 97.0135 175.059C74.2042 174.89 56.9538 167.575 45.7381 153.317C35.2355 139.966 29.8077 120.682 29.6052 96C29.8077 71.3178 35.2355 52.0336 45.7381 38.6827C56.9538 24.4249 74.2039 17.11 97.0132 16.9405C119.988 17.1113 137.539 24.4614 149.184 38.788C154.894 45.8136 159.199 54.6488 162.037 64.9503L178.184 60.6422C174.744 47.9622 169.331 37.0357 161.965 27.974C147.036 9.60668 125.202 0.195148 97.0695 0H96.9569C68.8816 0.19447 47.2921 9.6418 32.7883 28.0793C19.8819 44.4864 13.2244 67.3157 13.0007 95.9325L13 96L13.0007 96.0675C13.2244 124.684 19.8819 147.514 32.7883 163.921C47.2921 182.358 68.8816 191.806 96.9569 192H97.0695C122.03 191.827 139.624 185.292 154.118 170.811C173.081 151.866 172.51 128.119 166.26 113.541C161.776 103.087 153.227 94.5962 141.537 88.9883ZM98.4405 129.507C88.0005 130.095 77.1544 125.409 76.6196 115.372C76.2232 107.93 81.9158 99.626 99.0812 98.6368C101.047 98.5234 102.976 98.468 104.871 98.468C111.106 98.468 116.939 99.0737 122.242 100.233C120.264 124.935 108.662 128.946 98.4405 129.507Z"/>
                                                  </svg>
                                                  @break

                                              @case('reddit')
                                                    <!-- Reddit Icon -->     
                                                  <svg class="w-8 h-8 relative z-10"
fill="currentColor" viewBox="0 0 24 24">
                                                      <path d="M12 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0zm5.01 4.744c.688 0 1.25.561 1.25 1.249a1.25 1.25 0 0 1-2.498.056l-2.597-.547-.8 3.747c1.824.07 3.48.632 4.674 1.488.308-.309.73-.491 1.207-.491.968 0 1.754.786 1.754 1.754 0 .716-.435 1.333-1.01 1.614a3.111 3.111 0 0 1 .042.52c0 2.694-3.13 4.87-7.004 4.87-3.874 0-7.004-2.176-7.004-4.87 0-.183.015-.366.043-.534A1.748 1.748 0 0 1 4.028 12c0-.968.786-1.754 1.754-1.754.463 0 .898.196 1.207.49 1.207-.883 2.878-1.43 4.744-1.487l.885-4.182a.342.342 0 0 1 .14-.197.35.35 0 0 1 .238-.042l2.906.617a1.214 1.214 0 0 1 1.108-.701zM9.25 12C8.561 12 8 12.562 8 13.25c0 .687.561 1.248 1.25 1.248.687 0 1.248-.561 1.248-1.249 0-.688-.561-1.249-1.249-1.249zm5.5 0c-.687 0-1.248.561-1.248 1.25 0 .687.561 1.248 1.249 1.248.688 0 1.249-.561 1.249-1.249 0-.687-.562-1.249-1.25-1.249zm-5.466 3.99a.327.327 0 0 0-.231.094.33.33 0 0 0 0 .463c.842.842 2.484.913 2.961.913.477 0 2.105-.056 2.961-.913a.361.361 0 0 0 .029-.463.33.33 0 0 0-.464 0c-.547.533-1.684.73-2.512.73-.828 0-1.979-.196-2.512-.73a.326.326 0 0 0-.232-.095z"/>
                                                  </svg>
                                                  @break

                                              @default
                                                            <!-- أيقونة افتراضية -->
                                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M12,2A10,10 0 0,1 22,12A10,10 0 0,1 12,22A10,10 0 0,1 2,12A10,10 0 0,1 12,2M12,4A8,8 0 0,0 4,12A8,8 0 0,0 12,20A8,8 0 0,0 20,12A8,8 0 0,0 12,4M12,6A6,6 0 0,1 18,12A6,6 0 0,1 12,18A6,6 0 0,1 6,12A6,6 0 0,1 12,6M12,8A4,4 0 0,0 8,12A4,4 0 0,0 12,16A4,4 0 0,0 16,12A4,4 0 0,0 12,8Z"/>
                                                            </svg>
                                                    @endswitch
                            </div>
                                    </div>
                                    <div class="flex-1 text-right">
                                                <h3 class="saudi-bold text-base text-primary">{{ $section->name }}</h3>
                                                <p class="text-xs text-gray-600 saudi-regular">{{ $section->short_description }}</p>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-300 flex-shrink-0" 
                                             id="section-{{ $section->id }}-icon"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            
                                    <div class="department-content hidden" id="section-{{ $section->id }}-content">
                                <div class="px-4 md:px-6 pb-4 md:pb-6 space-y-3">
                                    <div class="flex flex-col gap-2">
                                                <!-- زر الاتصال -->
                                                @if($section->formatted_contact_number)
                                                <a href="tel:{{ $section->formatted_contact_number }}" 
                                           class="w-full bg-primary text-white px-4 py-3 rounded-lg text-center font-medium hover:bg-primary/90 transition-colors duration-200 flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            <span>اتصال</span>
                                        </a>
                                                @endif
                                        
                                                <!-- زر الواتساب -->
                                                @if($section->formatted_whatsapp_phone)
                                                    @php
                                                        // تنسيق رقم الواتساب (بدون +)
                                                        $phone = preg_replace('/[^0-9]/', '', $section->whatsapp_phone);
                                                        if (strlen($phone) == 10 && substr($phone, 0, 1) == '5') {
                                                            $whatsappNumber = '966' . $phone;
                                                        } elseif (strlen($phone) == 12 && substr($phone, 0, 3) == '966') {
                                                            $whatsappNumber = $phone;
                                                        } else {
                                                            $whatsappNumber = $phone;
                                                        }
                                                    @endphp
                                                    <a href="https://wa.me/{{ $whatsappNumber }}" 
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="w-full bg-green-500 text-white px-4 py-3 rounded-lg text-center font-medium hover:bg-green-600 transition-colors duration-200 flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                            </svg>
                                            <span>واتساب</span>
                                        </a>
                                                @endif
                                                
                                                <!-- زر الموقع -->
                                                @if($section->formatted_url)
                                                    <a href="{{ $section->formatted_url }}" 
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="w-full text-white px-4 py-3 rounded-lg text-center font-medium transition-colors duration-200 flex items-center justify-center gap-2" style="background-color: #a4a46b;">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                            <span>{{ $section->url_button_text ?? 'الموقع' }}</span>
                                        </a>
                                                @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                            @endforeach
                                    </div>
                    @else
                        <div class="text-center text-gray-500 saudi-regular">
                            <p>لا توجد أقسام متاحة حالياً</p>
                                    </div>
                    @endif
                </div>
                
                
                <!-- Footer -->
                <div class="border-t border-gray-200 pt-6 md:pt-8 text-center">
                     <div class="flex flex-col md:flex-row items-center justify-center gap-2 md:gap-4 mb-3">
                        <p class="text-xs md:text-sm text-gray-500 saudi-regular">
                            تصميم وبرمجة فريق عطارة فيفا —
                        </p>
                        <a href="https://wa.me/966535858440" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="footer-link inline-flex items-center gap-2 px-3 py-1.5 bg-primary/10 text-primary border border-primary/20 rounded-lg hover:bg-primary hover:text-white active:bg-secondary active:text-white transition-all duration-300 text-sm saudi-bold hover:scale-105 active:scale-95 hover:shadow-md">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                            فريق عطارة فيفا 
                        </a>
                    </div>
                    
                    <!-- Admin Panel Link -->
             
                    
                    <p class="text-xs text-gray-400 saudi-regular mt-4">
                        جميع الحقوق محفوظة © 2025
                    </p>
                </div>
                
            </div>
        </div>
    </div>

    <!-- Custom Styles for Branch Cards -->
    <style>
        .branch-card {
            transition: all 0.3s ease;
            min-height: 80px;
        }
        
        .branch-header:hover {
            background-color: #f9fafb;
        }
        
        .branch-actions {
            animation: slideDown 0.3s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .branch-arrow {
            transition: transform 0.3s ease;
        }
        
        /* Button hover effects */
        .branch-actions button,
        .branch-actions a {
            transition: all 0.2s ease;
        }
        
        .branch-actions button:hover,
        .branch-actions a:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .branch-actions button:active,
        .branch-actions a:active {
            transform: translateY(0);
        }
        
        /* Card hover effect */
        .branch-card:hover {
            transform: translateY(-2px);
        }
        
        /* Custom button colors */
        .whatsapp-button {
    background-color: #25D366; /* اللون الأخضر الرسمي لواتساب */
    color: white;
    transition: background-color 0.2s;
}

.whatsapp-button:hover {
    background-color: #1ebe57; /* أخضر أغمق عند Hover */
}

        
        .call-button {
            background-color: #52473c;
        }

        .call-button:hover {
            background-color: #8b8b5a;
        }
        
        .directions-button {
            background-color: #8b8b5a;
        }
        
        .call-button:hover,
        .directions-button:hover {
            background-color: #52473c;
        }
    </style>

    <!-- JavaScript for Branch Cards -->
    <script>
        // Global variable to track currently open branch
        let currentlyOpenBranch = null;

        function toggleBranch(branchId) {
            const actions = document.getElementById('actions-' + branchId);
            const arrow = document.getElementById('arrow-' + branchId);
            
            if (!actions) return; // Safety check
            
            // If this branch is already open, close it (toggle behavior)
            if (currentlyOpenBranch === branchId) {
                actions.classList.add('hidden');
                arrow.style.transform = 'rotate(0deg)';
                currentlyOpenBranch = null;
                return;
            }
            
            // Close all other open branches first (but not the current one)
            closeOtherBranches(branchId);
            
            // Open the clicked branch
            actions.classList.remove('hidden');
            arrow.style.transform = 'rotate(90deg)';
            currentlyOpenBranch = branchId;
        }

        function closeAllBranches() {
            const allActions = document.querySelectorAll('.branch-actions');
            const allArrows = document.querySelectorAll('.branch-arrow');
            
            allActions.forEach(action => action.classList.add('hidden'));
            allArrows.forEach(arrow => arrow.style.transform = 'rotate(0deg)');
            currentlyOpenBranch = null;
        }

        function closeOtherBranches(excludeBranchId) {
            const allActions = document.querySelectorAll('.branch-actions');
            const allArrows = document.querySelectorAll('.branch-arrow');
            
            allActions.forEach(action => {
                const actionId = action.id.replace('actions-', '');
                if (actionId !== excludeBranchId.toString()) {
                    action.classList.add('hidden');
                }
            });
            
            allArrows.forEach(arrow => {
                const arrowId = arrow.id.replace('arrow-', '');
                if (arrowId !== excludeBranchId.toString()) {
                    arrow.style.transform = 'rotate(0deg)';
                }
            });
            
            // Update currentlyOpenBranch if it was closed
            if (currentlyOpenBranch !== excludeBranchId) {
                currentlyOpenBranch = null;
            }
        }

        function openDirections(location) {
            if (!location || location.trim() === '') {
                alert('لا توجد معلومات موقع متاحة');
                return;
            }
            
            // Create a Google Maps search URL
            const encodedLocation = encodeURIComponent(location);
            const mapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodedLocation}`;
            
            // Open in new tab
            window.open(mapsUrl, '_blank');
        }

        // Close all expanded branches when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.branch-card')) {
                closeAllBranches();
            }
        });

        // Function to handle dynamic branch additions (for future use)
        function initializeBranchAccordion() {
            // This function can be called when new branches are added dynamically
            // It will ensure the accordion behavior works for new elements
            const branchHeaders = document.querySelectorAll('.branch-header');
            branchHeaders.forEach(header => {
                // Remove any existing click listeners to avoid duplicates
                header.removeEventListener('click', handleBranchClick);
                // Add new click listener
                header.addEventListener('click', handleBranchClick);
            });
        }

        function handleBranchClick(event) {
            const branchCard = event.currentTarget.closest('.branch-card');
            if (branchCard) {
                const branchId = branchCard.querySelector('[id^="actions-"]')?.id.replace('actions-', '');
                if (branchId) {
                    toggleBranch(branchId);
                }
            }
        }

        // Initialize accordion behavior when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            initializeBranchAccordion();
        });

        // Global function to add new branch dynamically (for future use)
        function addNewBranch(branchData) {
            // This function can be called when new branches are added via AJAX
            // It will create the HTML structure and initialize the accordion behavior
            
            const branchesContainer = document.querySelector('.grid.grid-cols-1.md\\:grid-cols-2.lg\\:grid-cols-3.gap-3');
            if (!branchesContainer) return;
            
            const branchHtml = createBranchHtml(branchData);
            branchesContainer.insertAdjacentHTML('beforeend', branchHtml);
            
            // Re-initialize accordion behavior for the new branch
            initializeBranchAccordion();
        }

        function createBranchHtml(branch) {
            const hasPhone = branch.phone && branch.phone.trim() !== '';
            const hasWhatsapp = branch.whatsapp_phone && branch.whatsapp_phone.trim() !== '';
            const hasLocation = branch.location && branch.location.trim() !== '';
            
            let buttonsHtml = '';
            
            if (hasPhone) {
                buttonsHtml += `
                    <a href="tel:${branch.formatted_phone || branch.phone}" 
                       class="w-full flex items-center justify-center gap-1.5 px-3 py-2 text-white rounded-lg transition-colors duration-200 call-button">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span class="saudi-regular text-xs">اتصال</span>
                    </a>
                `;
            }
            
            if (hasWhatsapp) {
                buttonsHtml += `
                    <a href="https://wa.me/${branch.whatsapp_phone.replace(/[+\s-]/g, '')}" 
                       target="_blank"
                       class="w-full flex items-center justify-center gap-1.5 px-3 py-2 text-white rounded-lg transition-colors duration-200 whatsapp-button">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                        </svg>
                        <span class="saudi-regular text-xs">واتساب</span>
                    </a>
                `;
            }
            
            if (hasLocation) {
                buttonsHtml += `
                    <button onclick="openDirections('${branch.location}')" 
                            class="w-full flex items-center justify-center gap-1.5 px-3 py-2 text-white rounded-lg transition-colors duration-200 directions-button">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span class="saudi-regular text-xs">الاتجاهات</span>
                    </button>
                `;
            }
            
            if (!hasPhone && !hasWhatsapp && !hasLocation) {
                buttonsHtml = `
                    <div class="text-center text-gray-500 saudi-regular text-xs py-2">
                        لا توجد معلومات اتصال متاحة
                    </div>
                `;
            }
            
            return `
                <div class="branch-card bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300">
                    <div class="branch-header flex items-center justify-between p-3 cursor-pointer hover:bg-gray-50 transition-colors duration-200" 
                         onclick="toggleBranch(${branch.id})">
                        <div class="flex items-center gap-2">
                            <div class="w-2.5 h-2.5 bg-[#645448] rounded-full"></div>
                            <div>
                                <h3 class="saudi-bold text-sm text-[#645448]">${branch.name}</h3>
                                <p class="text-xs text-gray-600 saudi-regular">${branch.location || ''}</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-[#645448] transition-transform duration-200 branch-arrow" 
                             id="arrow-${branch.id}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                    
                    <div class="branch-actions hidden p-3 pt-0" id="actions-${branch.id}">
                        <div class="flex flex-col gap-1.5">
                            ${buttonsHtml}
                        </div>
                    </div>
                </div>
            `;
        }
    </script>
@endsection
