<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - المنتجات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded shadow-sm">
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>إدارة المنتجات (iStore)</h2>
    
    <div class="d-flex gap-2">
<a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-white font-bold text-sm rounded-lg shadow-sm hover:opacity-90 transition-all flex items-center gap-1.5" style="background-color: #8b5cf6; text-decoration: none !important;">
    <i class="fas fa-users-cog"></i> إدارة المستخدمين
</a>
        <a href="{{ route('categories.index') }}" class="btn btn-warning text-white">
            <i class="fas fa-th-large"></i> إدارة الأقسام
        </a>
        
        <a href="{{ route('banners.index') }}" class="btn btn-primary">
            <i class="fas fa-images"></i> إدارة الإعلانات
        </a>

        <a href="{{ route('products.create') }}" class="btn btn-success">➕ إضافة منتج جديد</a>
    </div>
</div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>الصورة</th>
                    <th>اسم المنتج</th>
                    <th>السعر الأصلي</th>
                    <th>سعر العرض</th>
                    <th>أماكن الظهور</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td><img src="{{ asset('storage/' . $product->image) }}" width="60" class="rounded"></td>
                    <td>{{ $product->name }}</td>
                    <td>${{ $product->price }}</td>
                    <td>{{ $product->sale_price ? '$'.$product->sale_price : '-' }}</td>
                    <td>
                        @if($product->is_recommended) <span class="badge bg-primary">مقترحة لك</span> @endif
                        @if($product->is_bestseller) <span class="badge bg-warning text-dark">الأكثر مبيعاً</span> @endif
                        @if($product->in_flash_sale) <span class="badge bg-danger">Flash Sale</span> @endif
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-info text-white">تعديل</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>