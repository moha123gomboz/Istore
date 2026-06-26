<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المستخدمين</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-gray-50/50 min-h-screen">

<div class="container mx-auto px-4 py-8 max-w-6xl">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h3 class="text-xl md:text-2xl font-black text-gray-800 flex items-center gap-2.5">
                <i class="fas fa-users-cog text-[#74b727]"></i> إدارة مستخدمي الموقع
            </h3>
            <p class="text-xs md:text-sm text-gray-400 mt-1">استعراض، مراقبة، وحذف الحسابات المسجلة في متجر iStore</p>
        </div>
                            <a href="{{ route('products.index') }}" class="bg-gray-800 hover:bg-gray-900 text-white font-bold px-4 py-2 rounded-xl text-sm flex items-center gap-2 transition-all">
            <i class="fas fa-box-open"></i> لوحة المنتجات
        </a>
        <div class="bg-[#74b727]/10 text-[#639e20] text-sm font-bold px-4 py-2 rounded-xl border border-[#74b727]/20 flex items-center gap-2">
            <i class="fas fa-user-check"></i>
            إجمالي المستخدمين: <span class="text-base font-black">{{ $users->total() }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm font-bold flex items-center gap-2 animate-fade-in">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-6 text-sm font-bold flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-gray-500 text-xs font-bold uppercase tracking-wider">
                        <th class="p-4 pr-6">الاسم والبيانات</th>
                        <th class="p-4">البريد الإلكتروني</th>
                        <th class="p-4">تاريخ التسجيل</th>
                        <th class="p-4 text-center">التحكم</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            
                            <td class="p-4 pr-6 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#74b727] text-white font-black flex items-center justify-center text-sm shadow-sm select-none uppercase shrink-0">
                                    {{ mb_substr($user->name, 0, 1, 'utf-8') }}
                                </div>
                                <div>
                                    <span class="font-bold text-gray-800 block text-sm">{{ $user->name }}</span>
                                    <span class="text-[10px] bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded font-bold mt-0.5 inline-block">ID: {{ $user->id }}</span>
                                </div>
                            </td>
                            
                            <td class="p-4 text-gray-600 font-medium font-sans">
                                {{ $user->email }}
                            </td>
                            
                            <td class="p-4 text-gray-400 text-xs font-semibold">
                                <span class="flex items-center gap-1.5">
                                    <i class="far fa-calendar-alt text-gray-300"></i>
                                    {{ $user->created_at->format('Y-m-d') }}
                                </span>
                            </td>
                            
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center">
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('⚠️ هل أنت متأكد من رغبتك في حذف هذا المستخدم نهائياً؟ لا يمكن التراجع عن هذا الإجراء.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-9 h-9 rounded-xl bg-rose-50 hover:bg-rose-500 text-rose-600 hover:text-white flex items-center justify-center transition-all duration-200 active:scale-95 shadow-sm border border-rose-100/50" title="حذف المستخدم">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-16 text-gray-400 font-medium">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="fas fa-users text-4xl text-gray-200"></i>
                                    <p class="text-sm mt-2">لا يوجد مستخدمين مسجلين حالياً في النظام.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 bg-gray-50 border-t border-gray-100 flex justify-center">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>

</body>
</html>