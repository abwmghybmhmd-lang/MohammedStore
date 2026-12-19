<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل المنتج - متجر محمد</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 20px;
            background: #0d6efd;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>تعديل المنتج</h2>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>اسم المنتج</label>
        <input type="text" name="name" value="{{ $product->name }}" required>

        <label>وصف المنتج</label>
        <textarea name="description">{{ $product->description }}</textarea>

        <label>السعر بالشيكل</label>
        <input type="number" name="price" value="{{ $product->price }}" min="0" step="0.01" required>

        <label>رابط الصورة</label>
        <input type="text" name="image" value="{{ $product->image }}">

        <label>الكمية في المخزون</label>
        <input type="number" name="stock" value="{{ $product->stock }}" min="0" required>

        <button type="submit">حفظ التعديلات</button>

    </form>

</div>

</body>
</html>