<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر iStore - تصميم متكامل</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-gray-50" x-data="{ wishlistOpen: false, cartOpen: false }">

    <header class="top-header">
        <div class="container mx-auto px-4 flex flex-col lg:flex-row items-center justify-between gap-3">
            <a href="#" class="store-logo flex items-center gap-2">
                <i class="fas fa-store-alt"></i>
                <span>iStore</span>
            </a>
            <div class="search-wrapper w-full flex items-center relative">
                <i class="fas fa-search text-gray-400 ms-2 absolute right-3"></i>
                <input type="text" placeholder="ما الذي تبحث عنه" class="w-full pr-10">
            </div>

            <div class="flex items-center gap-5 text-white">

                <a href="#" @click.prevent="wishlistOpen = true; window.fetchWishlistItems()" class="hover:text-gray-200 transition-colors relative" title="المفضلة">
                    <i class="far fa-heart text-xl"></i>
                    <span id="wishlist-count" class="absolute -top-2 -left-2 bg-red-500 text-white text-[0.65rem] font-bold px-1.5 py-0.5 rounded-full {{ isset($wishlistCount) && $wishlistCount > 0 ? '' : 'hidden' }}">
                        {{ $wishlistCount ?? 0 }}
                    </span>
                </a>

                <a href="#" @click.prevent="cartOpen = true; window.fetchCartItems()" class="hover:text-gray-200 transition-colors relative" title="السلة">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    <span id="cart-count" class="absolute -top-2 -left-2 bg-amber-500 text-white text-[0.65rem] font-bold px-1.5 py-0.5 rounded-full {{ isset($cartCount) && $cartCount > 0 ? '' : 'hidden' }}">
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>

                <div class="relative" x-data="{ open: false }">
                    @auth
                        <button @click="open = !open" @click.away="open = false" class="text-white hover:text-gray-200 focus:outline-none flex items-center gap-1">
                            <i class="fas fa-user text-xl"></i>
                            <span class="text-xs hidden md:inline">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-[0.6rem]"></i>
                        </button>

                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute left-0 mt-8 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50 text-right font-sans" 
                             style="display: none;">
                            
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                <i class="fas fa-user-cog ms-2 text-gray-400"></i> تعديل بياناتي
                            </a>

                            <hr class="border-gray-100 my-1">

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-right block px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fas fa-sign-out-alt ms-2 text-red-400"></i> تسجيل الخروج
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-white hover:text-gray-200" title="تسجيل الدخول">
                            <i class="fas fa-sign-in-alt text-xl"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <nav class="bottom-nav" id="mainNavbar">
        <div class="container mx-auto px-4">
            <button class="lg:hidden border-0 shadow-none" type="button">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="hidden lg:flex justify-center" id="navbarNav">
                <ul class="flex flex-col lg:flex-row gap-y-2 lg:gap-3">
                    <li class="nav-item"><a class="nav-link" href="#">سماعات</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">أجهزة لوحية و كمبيوتر</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">أجهزة المنزل الذكية</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">الأجهزة الخلوية</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="container mx-auto px-4 py-4 mt-2">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
            @if(isset($banners[0]))
                <div>
                    <div class="banner-card animate-on-scroll relative rounded-2xl overflow-hidden shadow-md" style="height: 300px; background: url('{{ asset('storage/' . $banners[0]->image) }}') center/cover no-repeat;">
                        <div class="absolute inset-0 bg-black/40"></div>
                        <div class="relative h-full w-full flex flex-col items-center justify-center text-white p-4 text-center z-10">
                            <h2 class="font-bold text-2xl drop-shadow-md">{{ $banners[0]->title }}</h2>
                            @if($banners[0]->subtitle)
                                <p class="text-sm text-gray-200 mt-1 drop-shadow-md">{{ $banners[0]->subtitle }}</p>
                            @endif
                            <a href="{{ $banners[0]->link ?? '#' }}" class="inline-block bg-green-600 text-base mt-4 px-4 py-2 rounded text-white font-semibold hover:bg-green-700 transition-all">
                                اطلب الآن
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex flex-col gap-3 justify-between">
                @foreach($banners->slice(1, 2) as $banner)
                    <div class="banner-card animate-on-scroll relative rounded-2xl overflow-hidden h-[144px] shadow-md" style="background: url('{{ asset('storage/' . $banner->image) }}') center/cover no-repeat;">
                        <div class="absolute inset-0 bg-black/30"></div>
                        <div class="relative h-full w-full flex items-center justify-between text-white p-4 z-10">
                            <div>
                                <h4 class="font-bold text-xl mb-2 drop-shadow-md">{!! nl2br(e($banner->title)) !!}</h4>
                                @if($banner->subtitle)
                                    <p class="text-xs text-gray-200 mb-2 drop-shadow-md">{{ $banner->subtitle }}</p>
                                @endif
                                <a href="{{ $banner->link ?? '#' }}" class="inline-block bg-green-600 text-sm px-3 py-1.5 rounded text-white font-semibold hover:bg-green-700 transition-all">
                                    تسوق الآن
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($banners->count() < 2)
                    <div class="bg-gray-100 border-2 border-dashed border-gray-200 rounded-2xl h-[144px] flex items-center justify-center text-gray-400 text-sm">
                        مساحة إعلانية جاهزة للرفع من لوحة التحكم
                    </div>
                @endif
            </div>
        </div>
    </section>
    <section class="container mx-auto px-4 py-4">
        <h3 class="font-bold text-xl mb-4 text-gray-900 text-start animate-on-scroll">مقترحة لك</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($recommendedProducts as $product)
                <div class="card product-card border-0 shadow-sm h-full animate-on-scroll">
                    <div class="card-img-container relative">
                        <div class="favorite-icon add-to-wishlist cursor-pointer" data-id="{{ $product->id }}">
                            <i class="far fa-heart"></i>
                        </div>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        <span class="custom-badge">ضمان وكيل معتمد</span>
                    </div>
                    <div class="card-body text-center flex flex-col">
                        <h6 class="product-title mb-2">{{ $product->name }}</h6>
                        <p class="product-price font-bold mb-3">
                            @if($product->sale_price)
                                <span class="text-decoration-line-through text-gray-400 me-2">${{ number_format($product->price, 2) }}</span>
                                <span class="text-danger">${{ number_format($product->sale_price, 2) }}</span>
                            @else
                                ${{ number_format($product->price, 2) }}
                            @endif
                        </p>
                        <button class="btn btn-add-cart add-to-cart mt-auto w-full" data-id="{{ $product->id }}">
                            <i class="fas fa-shopping-cart ms-1"></i> أضف إلى السلة
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-8">
                    <p class="text-gray-500">لا توجد منتجات مقترحة مضافة حالياً.</p>
                </div>
            @endforelse
        </div>
    </section>
   <hr class="border-t-2 border-[#74b727]/40 mt-8 mb-4">
<section class="container mx-auto px-4 py-8 bg-[#74b727]/10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($categories as $category)
            <div class="category-card animate-on-scroll relative min-h-[180px] rounded-2xl overflow-hidden shadow-sm flex items-center justify-between p-6 group">
                
                <div class="absolute inset-0 z-0 transition-transform duration-500 group-hover:scale-105"
                     style="background: url('{{ asset('storage/' . $category->image_path) }}') center/cover no-repeat;">
                </div>

                <div class="absolute inset-0 bg-black/30 z-10"></div>

                <div class="relative z-20 text-white flex flex-col justify-center h-full text-right">
                    <h6 class="font-bold text-lg mb-2 drop-shadow-md">{{ $category->title }}</h6>
                    <a href="#" class="category-link text-white/90 hover:text-white font-semibold text-sm flex items-center gap-1 transition-colors drop-shadow-sm">
                        عرض الجميع <i class="fas fa-chevron-left text-[0.7rem]"></i>
                    </a>
                </div>

            </div>
        @endforeach
    </div>
</section>
    <section class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-center">
            <div class="lg:col-span-2">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($flashSaleProducts as $product)
                        <div class="card product-card border-0 shadow-sm h-full animate-on-scroll">
                            <div class="card-img-container relative">
                                <div class="favorite-icon add-to-wishlist cursor-pointer" data-id="{{ $product->id }}">
                                    <i class="far fa-heart"></i>
                                </div>
                                <span class="discount-badge">خصم</span> 
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                <span class="custom-badge">ضمان وكيل معتمد</span>
                            </div>
                            <div class="card-body text-center flex flex-col">
                                <h6 class="product-title mb-2">{{ $product->name }}</h6>
                                <p class="product-price font-bold mb-3">
                                    @if($product->sale_price)
                                        <span class="text-decoration-line-through text-gray-400 me-2">${{ number_format($product->price, 2) }}</span>
                                        <span class="text-danger">${{ number_format($product->sale_price, 2) }}</span>
                                    @else
                                        ${{ number_format($product->price, 2) }}
                                    @endif
                                </p>
                                <button class="btn btn-add-cart add-to-cart mt-auto w-full" data-id="{{ $product->id }}">
                                    <i class="fas fa-shopping-cart ms-1"></i> أضف إلى السلة
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 text-center py-8">
                            <p class="text-gray-500">لا توجد منتجات فلاش سيل حالياً.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="text-center animate-on-scroll">
                <div class="p-4 flex flex-col items-center justify-center">
                    <div class="mb-3">
                        <span class="inline-block rounded-full text-xl px-4 py-2 text-white font-semibold" style="background-color: var(--main-green);"><i class="fas fa-bolt text-yellow-500 me-2"></i> Flash Sale</span>
                    </div>
                    <h4 class="font-bold text-gray-900 mt-3 mb-4 pb-[10px]" style="border-bottom: 2px dashed var(--main-green);">لحق حالك واطلبها الآن</h4>
                    <button class="btn btn-add-cart w-full text-lg py-2 mt-2">عرض جميع العروض</button>
                </div>
            </div>
        </div>
    </section>
        <section class="container mx-auto px-4 py-5 mt-5 border-t border-gray-200">
 <div class="text-center lg:text-start animate-on-scroll max-w-2xl">
    <h5 class="font-extrabold text-2xl md:text-3xl leading-relaxed tracking-wide bg-gradient-to-r from-gray-800 via-gray-700 to-[#74b727] bg-clip-text text-transparent pb-2">
        منصة تسوق إلكتروني رائدة محلياً توفر مجموعة متنوعة من المنتجات للتسوق بسهولة وأمان.
    </h5>
    <div class="h-1 w-20 bg-[#74b727] rounded-full mx-auto lg:mx-0 mt-2"></div>
</div>
            <div class="lg:col-span-2">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="feature-box animate-on-scroll">
                        <div class="feature-icon-wrapper"><i class="fas fa-check-circle"></i></div>
                        <h6 class="font-bold mb-1">منتجات أصلية</h6>
                        <a href="#" class="feature-link">تفاصيل أكثر</a>
                    </div>
                    <div class="feature-box animate-on-scroll">
                        <div class="feature-icon-wrapper"><i class="fas fa-shield-alt"></i></div>
                        <h6 class="font-bold mb-1">كفالة سنوية</h6>
                        <a href="#" class="feature-link">تفاصيل أكثر</a>
                    </div>
                    <div class="feature-box animate-on-scroll">
                        <div class="feature-icon-wrapper"><i class="fas fa-lock"></i></div>
                        <h6 class="font-bold mb-1">طرق دفع آمنة</h6>
                        <a href="#" class="feature-link">تفاصيل أكثر</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container mx-auto px-4 py-5">
<div class="flex flex-row justify-between items-center mb-6 pb-2 border-b border-gray-100 animate-on-scroll">
    
    <h3 class="font-extrabold text-gray-950 m-0 text-xl md:text-2xl flex items-center gap-2.5 tracking-wide">
        <span class="w-2 h-7 bg-[#74b727] rounded-full shadow-sm"></span> 
        المنتجات الأفضل مبيعاً
    </h3>
    
    <a href="#" class="no-underline font-bold text-sm md:text-base flex items-center gap-1.5 transition-all duration-300 hover:text-[#639e20] hover:translate-x-[-3px] ml-4 md:ml-6" 
       style="color: var(--main-green, #74b727);">
        عرض الجميع 
        <i class="fas fa-chevron-left text-[0.7rem] transition-transform duration-300"></i>
    </a>

</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($bestsellerProducts as $product)
                <div class="card product-card border-0 shadow-sm h-full animate-on-scroll">
                    <div class="card-img-container relative">
                        <div class="favorite-icon add-to-wishlist cursor-pointer" data-id="{{ $product->id }}">
                            <i class="far fa-heart"></i>
                        </div>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    </div>
                    <div class="card-body text-center flex flex-col">
                        <h6 class="product-title mb-2">{{ $product->name }}</h6>
                        <p class="product-price font-bold mb-3">
                            @if($product->sale_price)
                                <span class="text-decoration-line-through text-gray-400 me-2">${{ number_format($product->price, 2) }}</span>
                                <span class="text-danger">${{ number_format($product->sale_price, 2) }}</span>
                            @else
                                ${{ number_format($product->price, 2) }}
                            @endif
                        </p>
                        <button class="btn btn-add-cart add-to-cart mt-auto w-full" data-id="{{ $product->id }}">
                            أضف إلى السلة <i class="fas fa-shopping-cart ms-1"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-8">
                    <p class="text-gray-500">لا توجد منتجات مضافة للأكثر مبيعاً.</p>
                </div>
            @endforelse
        </div>
    </section>

<section class="container mx-auto px-4 py-10 my-6 bg-white rounded-3xl border border-gray-100 shadow-sm">
    
    <div class="text-center mb-10">
        <h3 class="text-2xl md:text-3xl font-black text-gray-900 flex items-center justify-center gap-2">
            <i class="fas fa-heart text-red-500 animate-pulse"></i> ماذا يقول عملاؤنا
        </h3>
        <p class="text-gray-400 text-sm mt-2">شاركونا تجاربكم وآراءكم حول منتجاتنا</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <div class="lg:col-span-1 bg-gray-50/60 border border-gray-100 p-6 rounded-2xl shadow-sm">
            <h4 class="font-extrabold text-gray-800 text-base mb-4 flex items-center gap-2">
                <i class="fas fa-pen-alt text-[#74b727]"></i> اكتب تقييمك الآن
            </h4>
            
            <form action="{{ route('reviews.store') }}" method="POST" class="space-y-4" x-data="{ rating: 5, hoverRating: 0 }">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5 mr-1">تقييمك للمتجر</label>
                    <div class="flex flex-row-reverse justify-end items-center gap-1 bg-white p-2.5 rounded-xl border border-gray-200">
                        <input type="hidden" name="rating" :value="rating">
                        <template x-for="star in [1, 2, 3, 4, 5]">
                            <button type="button" 
                                    @click="rating = star" 
                                    @mouseenter="hoverRating = star" 
                                    @mouseleave="hoverRating = 0" 
                                    class="text-xl transition-transform active:scale-95 focus:outline-none">
                                <i class="fas fa-star" 
                                   :class="(hoverRating || rating) >= star ? 'text-yellow-400' : 'text-gray-200'"></i>
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5 mr-1">رأيك أو تعليقك</label>
                    <textarea name="comment" rows="4" required placeholder="اكتب تجربتك هنا بوضوح..." 
                              class="w-full bg-white border border-gray-200 text-sm rounded-xl px-4 py-3 text-right focus:outline-none focus:border-[#74b727] transition-all resize-none"></textarea>
                </div>

                <button type="submit" class="w-full bg-[#74b727] hover:bg-[#639e20] text-white font-bold text-sm py-3 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2 active:scale-[0.98]">
                    <i class="fas fa-paper-plane text-xs"></i> نشر التعليق
                </button>
            </form>
        </div>

        <div class="lg:col-span-2">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
@forelse($reviews as $review)
    <div class="bg-white border border-gray-100 p-5 rounded-2xl shadow-sm flex flex-col justify-between min-h-[160px] relative hover:shadow-md transition-shadow">
        
        <div class="flex items-center justify-start gap-3 flex-row-reverse text-right">
            
            <div class="w-10 h-10 rounded-full bg-[#74b727] text-white font-black flex items-center justify-center text-sm shadow-sm select-none uppercase shrink-0">
                {{ mb_substr($review->user->name, 0, 1, 'utf-8') }}
            </div>

            <div>
 
                <div class="flex items-center gap-0.5 text-yellow-400 text-xs justify-start">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                    @endfor
                </div>
            </div>

        </div>
        
        <p class="text-gray-700 font-bold text-sm text-center my-4">
            {{ $review->comment }}
        </p>
        
        <div class="flex items-center justify-start gap-1.5 text-gray-400 text-xs mt-auto font-semibold">
            <i class="far fa-calendar-alt text-[#74b727]"></i> 
            {{ $review->created_at->format('Y, M D') }}
        </div>
    </div>
@empty
    <div class="col-span-2 text-center py-12 bg-gray-50/50 rounded-2xl border border-gray-100">
        <p class="text-gray-400 text-sm font-medium">لا توجد تعليقات أو تقييمات حالياً.</p>
    </div>
@endforelse

            </div>
        </div>

    </div>
</section>

    <footer class="bg-[#f4f5f9] text-[#333333] py-16 px-4 font-sans" dir="rtl">
        <div class="container mx-auto max-w-6xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-center text-center md:text-right">
                <div class="flex flex-col items-center md:items-start w-full md:max-w-xs md:mr-auto">
                    <h4 class="font-bold text-lg mb-4 text-[#1a1a1a]">متواجدين دائماً لمساعدتك</h4>
                    <div class="w-full bg-[#f4f5f9] border border-gray-300 rounded-2xl p-8 flex flex-col items-center justify-center min-h-[160px] shadow-sm">
                        <div class="text-[#74b727] text-4xl mb-3">
                            <i class="far fa-envelope"></i>
                        </div>
                        <span class="font-bold text-gray-800 text-base">تواصل معنا</span>
                    </div>
                </div>

                <div class="flex flex-col items-center justify-center w-full max-w-sm mx-auto">
                    <h4 class="font-bold text-lg mb-1 text-[#1a1a1a]">خليك متابع كل جديد</h4>
                    <p class="text-xs text-gray-500 mb-5 font-medium">اشترك في النشرة الإخبارية ولا تفوتك العروض</p>
                    <div class="w-full space-y-3.5">
                        <input type="email" placeholder="أدخل بريدك الالكتروني" class="w-full bg-white border-2 border-[#74b727] text-gray-700 text-center text-sm py-3.5 px-4 rounded-2xl focus:outline-none placeholder-gray-400 font-medium transition-all">
                        <button class="w-full bg-[#74b727] hover:bg-[#639e20] text-white font-bold text-base py-3.5 rounded-2xl transition-colors shadow-sm">
                            اشترك الان
                        </button>
                    </div>
                </div>

                <div class="flex flex-col items-center md:items-start md:pr-12 w-full">
                    <ul class="space-y-3.5 text-right font-bold text-[#4a4a4a] text-base">
                        <li><a href="#" class="hover:text-[#74b727] transition-colors">عن متجرنا</a></li>
                        <li><a href="#" class="hover:text-[#74b727] transition-colors">تواصل معنا</a></li>
                        <li><a href="#" class="hover:text-[#74b727] transition-colors">مقالات</a></li>
                        <li><a href="#" class="hover:text-[#74b727] transition-colors">سياسية التبديل و الارجاع</a></li>
                        <li><a href="#" class="hover:text-[#74b727] transition-colors">الشروط و الاحكام</a></li>
                        <li><a href="#" class="hover:text-[#74b727] transition-colors">سياسية الاستخدام</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

<div x-show="wishlistOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
    <div class="fixed inset-0 bg-black/60" @click="wishlistOpen = false"></div>
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl p-6 border border-gray-100" x-show="wishlistOpen">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <i class="fas fa-heart text-red-500"></i> قائمة المفضلة
            </h3>
            <div class="flex items-center gap-3">
                <button onclick="clearWishlist()" class="text-xs text-red-500 hover:text-red-700 font-bold transition-colors">
                    <i class="fas fa-trash-alt ms-1"></i> تفريغ القائمة
                </button>
                <button @click="wishlistOpen = false" class="text-gray-400 hover:text-gray-600 p-1">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div id="wishlist-modal-items" class="py-4 space-y-4 max-h-[60vh] overflow-y-auto">
            <p class="text-center text-gray-400 text-sm py-4">قائمة المفضلة فارغة حالياً.</p>
        </div>
    </div>
</div>

<div x-show="cartOpen" class="fixed inset-0 z-50 overflow-hidden" style="display: none;">
    <div class="absolute inset-0 bg-black/55" @click="cartOpen = false"></div>
    <div class="absolute inset-y-0 left-0 max-w-full flex">
        <div class="w-screen max-w-md bg-white shadow-2xl flex flex-col h-full rounded-r-2xl"
             x-show="cartOpen"
             x-transition:enter="transform transition ease-in-out duration-300"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0">
            
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-shopping-basket text-[#74b727]"></i> سلة المشتريات
                </h2>
                <div class="flex items-center gap-3">
                    <button onclick="clearCart()" class="text-xs text-red-500 hover:text-red-700 font-bold transition-colors">
                        <i class="fas fa-trash-alt ms-1"></i> تفريغ السلة
                    </button>
                    <button @click="cartOpen = false" class="text-gray-400 hover:text-gray-600 p-1">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <div id="cart-drawer-items" class="flex-1 overflow-y-auto p-5 space-y-4">
                <p class="text-gray-500 text-center py-8 text-sm">السلة فارغة حالياً.</p>
            </div>

            <div class="p-5 border-t border-gray-100 bg-gray-50 space-y-3 rounded-b-2xl">
                <div class="flex justify-between font-bold text-gray-800 mb-2">
                    <span>المجموع الإجمالي:</span>
                    <span id="cart-total-price">$0.00</span>
                </div>
                <a href="#" class="block w-full bg-[#74b727] hover:bg-[#639e20] text-white text-center font-bold py-3.5 rounded-xl shadow-sm text-sm">
                    إتمام عملية الشراء <i class="fas fa-credit-card mr-1 text-xs"></i>
                </a>
            </div>
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const productId = this.getAttribute('data-id');

                    axios.post('/cart/add', { product_id: productId })
                        .then(response => {
                            const cartCountElement = document.getElementById('cart-count');
                            cartCountElement.innerText = response.data.cart_count;
                            cartCountElement.classList.remove('hidden');

                            const originalContent = this.innerHTML;
                            this.innerHTML = '<i class="fas fa-check"></i> مضاف!';
                            setTimeout(() => { this.innerHTML = originalContent; }, 1500);

                            if(document.body.__x.$data.cartOpen) { window.fetchCartItems(); }
                        })
                        .catch(error => { console.error('حدث خطأ أثناء الإضافة للسلة:', error); });
                });
            });

            document.querySelectorAll('.add-to-wishlist').forEach(divButton => {
                divButton.addEventListener('click', function (e) {
                    e.preventDefault();
                    const productId = this.getAttribute('data-id');
                    const icon = this.querySelector('i');

                    axios.post('/wishlist/toggle', { product_id: productId })
                        .then(response => {
                            const wishlistCountElement = document.getElementById('wishlist-count');
                            wishlistCountElement.innerText = response.data.wishlist_count;
                            wishlistCountElement.classList.remove('hidden');

                            if (response.data.is_added) {
                                icon.classList.replace('far', 'fas');
                                icon.classList.add('text-red-500');
                            } else {
                                icon.classList.replace('fas', 'far');
                                icon.classList.remove('text-red-500');
                            }

                            if(document.body.__x.$data.wishlistOpen) { window.fetchWishlistItems(); }
                        })
                        .catch(error => { console.error('حدث خطأ أثناء تحديث المفضلة:', error); });
                });
            });

            window.fetchCartItems = function() {
                const container = document.getElementById('cart-drawer-items');
                const totalElement = document.getElementById('cart-total-price');
                
                axios.get('/cart/items')
                    .then(response => {
                        const items = response.data.items;
                        if (!items || Object.keys(items).length === 0) {
                            container.innerHTML = '<p class="text-gray-500 text-center py-8 text-sm">السلة فارغة حالياً.</p>';
                            totalElement.innerText = '$0.00';
                            return;
                        }

                        let html = '';
                        let total = 0;
                        for (let id in items) {
                            let item = items[id];
                            total += parseFloat(item.price) * item.quantity;
                            html += `
                                <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-xl border border-gray-100">
                                    <img src="/storage/${item.image}" class="w-12 h-12 object-contain bg-white rounded-lg p-1">
                                    <div class="flex-grow text-right">
                                        <h4 class="text-xs font-bold text-gray-800 line-clamp-1">${item.name}</h4>
                                        <p class="text-xs text-gray-500 mt-1">${item.quantity} × $${parseFloat(item.price).toFixed(2)}</p>
                                    </div>
                                </div>
                            `;
                        }
                        container.innerHTML = html;
                        totalElement.innerText = '$' + total.toFixed(2);
                    });
            }

            window.fetchWishlistItems = function() {
                const container = document.getElementById('wishlist-modal-items');
                
                axios.get('/wishlist/items')
                    .then(response => {
                        const items = response.data.items;
                        if (!items || items.length === 0) {
                            container.innerHTML = '<p class="text-center text-gray-400 text-sm py-4">قائمة المفضلة فارغة حالياً.</p>';
                            return;
                        }

                        let html = '';
                        items.forEach(item => {
                            html += `
                                <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-xl border border-gray-100">
                                    <img src="/storage/${item.image}" class="w-12 h-12 object-contain bg-white rounded-lg p-1">
                                    <div class="flex-grow text-right">
                                        <h4 class="text-xs font-bold text-gray-800">${item.name}</h4>
                                        <p class="text-xs text-[#74b727] font-semibold mt-0.5">$${parseFloat(item.price).toFixed(2)}</p>
                                    </div>
                                    <span class="text-xs text-red-500 font-bold"><i class="fas fa-heart"></i> مضاف</span>
                                </div>
                            `;
                        });
                        container.innerHTML = html;
                    });
            }
        });
window.clearCart = function() {
    if(confirm('هل أنت متأكد من رغبتك في تفريغ السلة؟')) {
        axios.post('/cart/clear')
            .then(response => {
                const cartCountElement = document.getElementById('cart-count');
                cartCountElement.innerText = '0';
                cartCountElement.classList.add('hidden');
                
                window.fetchCartItems();
            });
    }
}

window.clearWishlist = function() {
    if(confirm('هل أنت متأكد من رغبتك في تفريغ المفضلة؟')) {
        axios.post('/wishlist/clear')
            .then(response => {
                const wishlistCountElement = document.getElementById('wishlist-count');
                wishlistCountElement.innerText = '0';
                wishlistCountElement.classList.add('hidden');
                
                document.querySelectorAll('.add-to-wishlist i').forEach(icon => {
                    icon.classList.replace('fas', 'far');
                    icon.classList.remove('text-red-500');
                });

                window.fetchWishlistItems();
            });
    }
}
    </script>
</body>
</html>