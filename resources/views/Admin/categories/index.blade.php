<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الأقسام - iStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-6">

    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-2">
                <button onclick="toggleModal('addCategoryModal')" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-4 py-2 rounded-xl text-sm flex items-center gap-2 transition-all">
                    <i class="fas fa-plus"></i> إضافة قسم جديد
                </button>
                <a href="{{ route('products.index') }}" class="bg-gray-800 hover:bg-gray-900 text-white font-bold px-4 py-2 rounded-xl text-sm flex items-center gap-2 transition-all">
                    <i class="fas fa-box-open"></i> لوحة المنتجات
                </a>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">إدارة أقسام المتجر الرئيسيّة</h1>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-purple-50 border-r-4 border-purple-500 rounded-xl text-sm text-purple-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse($categories as $category)
                <div class="bg-gray-50 border border-gray-100 rounded-2xl p-4 flex flex-col items-center text-center relative group">
                    <img src="{{ asset('storage/' . $category->image_path) }}" class="w-20 h-20 object-contain mb-3 drop-shadow-sm">
                    <h3 class="font-bold text-gray-800 text-base mb-4">{{ $category->title }}</h3>
                    
                    <div class="flex gap-2 w-full mt-auto">
                        <button onclick="openEditModal({{ $category }})" class="w-full bg-cyan-500 hover:bg-cyan-600 text-white py-1.5 rounded-lg text-xs font-bold transition-all">تعديل</button>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="w-full" onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-rose-500 hover:bg-rose-600 text-white py-1.5 rounded-lg text-xs font-bold transition-all">حذف</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-8 text-gray-400 text-sm">لا توجد أقسام مضافة حالياً. قم بإضافة الأقسام الثلاثة لتعرض في الصفحة الرئيسية.</div>
            @endforelse
        </div>
    </div>

    <div id="addCategoryModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-gray-800 mb-4 text-right">إضافة قسم جديد</h3>
            <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-right">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">اسم القسم (مثال: اكسسوارات ألعاب)</label>
                    <input type="text" name="title" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-sm outline-none focus:border-purple-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">أيقونة أو صورة القسم</label>
                    <input type="file" name="image" required class="w-full text-xs text-gray-500 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white p-2.5 rounded-xl font-bold text-sm transition-all">حفظ القسم</button>
                    <button type="button" onclick="toggleModal('addCategoryModal')" class="w-full bg-gray-100 text-gray-600 p-2.5 rounded-xl font-bold text-sm">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editCategoryModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-gray-800 mb-4 text-right">تعديل القسم</h3>
            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4 text-right">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">اسم القسم</label>
                    <input type="text" name="title" id="edit_title" required class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-sm outline-none focus:border-cyan-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">تغيير الصورة (اختياري)</label>
                    <input type="file" name="image" class="w-full text-xs text-gray-500 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100">
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="w-full bg-cyan-500 text-white p-2.5 rounded-xl font-bold text-sm">تحديث</button>
                    <button type="button" onclick="toggleModal('editCategoryModal')" class="w-full bg-gray-100 text-gray-600 p-2.5 rounded-xl font-bold text-sm">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(modalId) {
            document.getElementById(modalId).classList.toggle('hidden');
        }
        function openEditModal(category) {
            document.getElementById('edit_title').value = category.title;
            document.getElementById('editForm').action = `/admin/categories/${category.id}`;
            toggleModal('editCategoryModal');
        }
    </script>
</body>
</html>