<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الإعلانات - iStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-6">

    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        
<div class="flex justify-between items-center mb-6">
    
    <div class="flex items-center gap-2">
        <button onclick="toggleModal('addBannerModal')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-sm flex items-center gap-2 transition-all">
            <i class="fas fa-plus"></i> إضافة إعلان جديد
        </button>

        <a href="{{ route('products.index') }}" class="bg-gray-800 hover:bg-gray-900 text-white font-bold px-4 py-2 rounded-xl text-sm flex items-center gap-2 transition-all">
            <i class="fas fa-box-open"></i> لوحة المنتجات
        </a>
    </div>

    <h1 class="text-2xl font-bold text-gray-800">إدارة الإعلانات (iStore)</h1>
</div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-50 border-r-4 border-green-500 rounded-xl text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-xl border border-gray-100">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-gray-800 text-white text-sm">
                        <th class="p-4 rounded-r-xl">الصورة</th>
                        <th class="p-4">العنوان الرئيسي</th>
                        <th class="p-4">النص الفرعي / الزر</th>
                        <th class="p-4 rounded-l-xl text-center">العمليات</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($banners as $banner)
                        <tr class="hover:bg-gray-50/80 transition-all">
                            <td class="p-4">
                                <img src="{{ asset('storage/' . $banner->image)}}" class="w-24 h-14 object-cover rounded-lg border border-gray-100 shadow-sm">
                            </td>
                            <td class="p-4 font-semibold text-gray-800">{{ $banner->title }}</td>
                            <td class="p-4 text-gray-500">{{ $banner->subtitle ?? 'بدون نص فرعي' }}</td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center items-center gap-2">
                                    <button onclick="openEditModal({{ $banner }})" class="bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all">
                                        تعديل
                                    </button>
                                    
                                    <form action="{{ route('banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الإعلان؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-500 hover:bg-rose-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-gray-400">لا توجد إعلانات مرفوعة حالياً.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="addBannerModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl animate-fade-in">
            <h3 class="text-lg font-bold text-gray-800 mb-4 text-right">إضافة إعلان جديد</h3>
            <form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-right">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">العنوان الرئيسي للإعلان</label>
                    <input type="text" name="title" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-sm outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">النص الفرعي (مثال: اطلب الآن)</label>
                    <input type="text" name="subtitle" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-sm outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">صورة الإعلان الخلفية</label>
                    <input type="file" name="image" required class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="w-full bg-emerald-600 text-white p-2.5 rounded-xl font-bold text-sm hover:bg-emerald-700">حفظ الإعلان</button>
                    <button type="button" onclick="toggleModal('addBannerModal')" class="w-full bg-gray-100 text-gray-600 p-2.5 rounded-xl font-bold text-sm hover:bg-gray-200">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editBannerModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-gray-800 mb-4 text-right">تعديل الإعلان</h3>
            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4 text-right">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">العنوان الرئيسي للإعلان</label>
                    <input type="text" name="title" id="edit_title" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-sm outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">النص الفرعي</label>
                    <input type="text" name="subtitle" id="edit_subtitle" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-sm outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">تغيير الصورة (اختياري)</label>
                    <input type="file" name="image" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="w-full bg-cyan-500 text-white p-2.5 rounded-xl font-bold text-sm hover:bg-cyan-600">تحديث البيانات</button>
                    <button type="button" onclick="toggleModal('editBannerModal')" class="w-full bg-gray-100 text-gray-600 p-2.5 rounded-xl font-bold text-sm hover:bg-gray-200">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.toggle('hidden');
        }

        function openEditModal(banner) {
            document.getElementById('edit_title').value = banner.title;
            document.getElementById('edit_subtitle').value = banner.subtitle || '';
            
            document.getElementById('editForm').action = `/admin/banners/${banner.id}`;
            
            toggleModal('editBannerModal');
        }
    </script>
</body>
</html>