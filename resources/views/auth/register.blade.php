<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد - iStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: radial-gradient(circle at top right, #f4f5f9 0%, #eef0f6 100%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center items-center p-4">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-gray-100 p-8">
        
        <div class="text-center mb-6">
            <a href="{{ route('intro') }}" class="inline-flex items-center justify-center w-16 h-16 bg-[#74b727]/10 rounded-2xl text-[#74b727] text-3xl mb-4">
                <i class="fas fa-store-alt"></i>
            </a>
            <h2 class="text-2xl font-bold text-gray-900">انضم إلى <span class="text-[#74b727]">iStore</span></h2>
            <p class="text-gray-400 text-xs mt-1">أنشئ حسابك المجاني واستمتع بتجربة تسوق فريدة ومميزة.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border-r-4 border-red-500 rounded-xl text-sm text-red-600">
                <ul class="list-disc list-inside m-0 p-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-1.5">الاسم الكامل</label>
                <div class="relative flex items-center">
                    <i class="far fa-user absolute right-4 text-gray-400"></i>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus class="w-full bg-gray-50 border-2 border-gray-100 focus:border-[#74b727] text-gray-700 text-sm py-3 px-4 pr-11 rounded-2xl focus:outline-none transition-all" placeholder="أدخل اسمك الثلاثي">
                </div>
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-1.5">البريد الإلكتروني</label>
                <div class="relative flex items-center">
                    <i class="far fa-envelope absolute right-4 text-gray-400"></i>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-gray-50 border-2 border-gray-100 focus:border-[#74b727] text-gray-700 text-sm py-3 px-4 pr-11 rounded-2xl focus:outline-none transition-all" placeholder="name@example.com">
                </div>
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-1.5">كلمة المرور</label>
                <div class="relative flex items-center">
                    <i class="fas fa-lock absolute right-4 text-gray-400"></i>
                    <input type="password" name="password" required class="w-full bg-gray-50 border-2 border-gray-100 focus:border-[#74b727] text-gray-700 text-sm py-3 px-4 pr-11 rounded-2xl focus:outline-none transition-all" placeholder="••••••••">
                </div>
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-1.5">تأكيد كلمة المرور</label>
                <div class="relative flex items-center">
                    <i class="fas fa-shield-alt absolute right-4 text-gray-400"></i>
                    <input type="password" name="password_confirmation" required class="w-full bg-gray-50 border-2 border-gray-100 focus:border-[#74b727] text-gray-700 text-sm py-3 px-4 pr-11 rounded-2xl focus:outline-none transition-all" placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="w-full bg-white border-2 border-[#74b727] text-[#74b727] hover:bg-[#74b727] hover:text-white font-bold text-base py-3.5 rounded-2xl transition-all flex items-center justify-center gap-2 mt-2">
                <i class="fas fa-user-plus text-sm"></i>
                إتمام التسجيل
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-500">
            لديك حساب بالفعل؟ 
            <a href="{{ route('login') }}" class="text-[#74b727] font-bold hover:underline">سجل دخولك من هنا</a>
        </div>

    </div>

</body>
</html>