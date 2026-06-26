<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مرحباً بك في iStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: radial-gradient(circle at top right, #f4f5f9 0%, #eef0f6 100%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center items-center p-4">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-gray-100 p-8 text-center transition-all transform hover:scale-[1.01]">
        
        <div class="inline-flex items-center justify-center w-20 h-20 bg-[#74b727]/10 rounded-2xl text-[#74b727] text-4xl mb-6">
            <i class="fas fa-store-alt"></i>
        </div>

        <h1 class="text-3xl font-extrabold text-gray-900 mb-3 tracking-tight">مرحباً بك في <span class="text-[#74b727]">iStore</span></h1>
        <p class="text-gray-500 text-sm leading-relaxed mb-8 px-4">
            بوابتك الذكية لتسوق أحدث الأجهزة الإلكترونية، سماعات الرأس، واكسسوارات الألعاب الأصلية بكفالة معتمدة وأمان تام.
        </p>

        <div class="space-y-4">
            <a href="{{ route('login') }}" class="block w-full bg-[#74b727] hover:bg-[#639e20] text-white font-bold text-base py-4 rounded-2xl transition-all shadow-md shadow-[#74b727]/20 flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt text-sm"></i>
                تسجيل الدخول
            </a>

            <a href="{{ route('register') }}" class="block w-full bg-white border-2 border-[#74b727] text-[#74b727] hover:bg-[#74b727] hover:text-white font-bold text-base py-4 rounded-2xl transition-all flex items-center justify-center gap-2">
                <i class="fas fa-user-plus text-sm"></i>
                إنشاء حساب جديد
            </a>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 flex justify-center gap-6 text-xs text-gray-400 font-medium">
            <span><i class="fas fa-check-circle text-[#74b727] me-1"></i> منتجات أصلية</span>
            <span><i class="fas fa-shield-alt text-[#74b727] me-1"></i> كفالة سنوية</span>
        </div>

    </div>

    <p class="text-gray-400 text-xs mt-6 font-medium">&copy; 2026 متجر iStore. جميع الحقوق محفوظة.</p>

</body>
</html>