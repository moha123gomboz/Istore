<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل المنتج</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
</head>
<body class="bg-light p-4">
    <div class="container col-md-6 bg-white p-4 rounded shadow-sm">
        <h3 class="mb-4">تعديل بيانات المنتج: {{ $product->name }}</h3>
        
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">اسم المنتج</label>
                <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">تغيير الصورة (اتركها فارغة للاحتفاظ بالقديمة)</label>
                <input type="file" name="image" class="form-control">
                <img src="{{ asset('storage/' . $product->image) }}" width="70" class="mt-2 rounded border">
            </div>
            <div class="row">
                <div class="mb-3 col-6">
                    <label class="form-label">السعر الأصلي</label>
                    <input type="number" name="price" value="{{ $product->price }}" step="0.01" class="form-control" required>
                </div>
                <div class="mb-3 col-6">
                    <label class="form-label">سعر العرض</label>
                    <input type="number" name="sale_price" value="{{ $product->sale_price }}" step="0.01" class="form-control">
                </div>
            </div>
            <div class="mb-3 border p-3 rounded bg-light">
                <label class="form-label d-block fw-bold">أماكن ظهور المنتج:</label>
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="is_recommended" class="form-check-input" id="rec" {{ $product->is_recommended ? 'checked' : '' }}>
                    <label class="form-check-label" for="rec">قسم "مقترحة لك"</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="is_bestseller" class="form-check-input" id="best" {{ $product->is_bestseller ? 'checked' : '' }}>
                    <label class="form-check-label" for="best">قسم "الأكثر مبيعاً"</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="in_flash_sale" class="form-check-input" id="flash" {{ $product->in_flash_sale ? 'checked' : '' }}>
                    <label class="form-check-label" for="flash">قسم "Flash Sale"</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">تحديث البيانات</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary w-100 mt-2">إلغاء</a>
        </form>
    </div>
</body>
</html>