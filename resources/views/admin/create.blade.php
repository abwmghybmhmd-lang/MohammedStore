<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة منتج - متجر محمد</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }
        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        h2 {
            text-align: center;
            color: #222;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        textarea {
            height: 100px;
        }
        button {
            width: 100%;
            padding: 13px;
            margin-top: 20px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #146c43;
        }
        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #198754;
            text-decoration: none;
        }
        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>إضافة منتج جديد</h2>
    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf
        <label>اسم المنتج</label>
        <input type="text" name="name"
               placeholder="اسم المنتج"
               value="{{ old('name') }}" required>
        <label>وصف المنتج</label>
        <textarea name="description"
                  placeholder="وصف المنتج">{{ old('description') }}</textarea>
        <label>السعر بالشيكل</label>
        <input type="number" name="price"
               placeholder="السعر"
               min="0" step="0.01"
               value="{{ old('price') }}" required>
        <label>رابط صورة المنتج</label>
        <input type="text" name="image"
               placeholder="رابط الصورة"
               value="{{ old('image') }}">
        <label>الكمية في المخزون</label>
        <input type="number" name="stock"
               placeholder="الكمية"
               min="0"
               value="{{ old('stock', 0) }}" required>
        <button type="submit">حفظ المنتج</button>
    </form>
    <a href="{{ route('admin.products') }}" class="back">
        العودة إلى لوحة المنتجات
    </a>
</div>
</body>
</html>