<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المنتجات - متجر محمد</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h1 { text-align: center; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 14px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #222;
            color: white;
        }

        img {
            width: 65px;
            height: 65px;
            object-fit: cover;
        }

        a, button {
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .add { background: #198754; }
        .edit { background: #0d6efd; }
        .delete { background: #dc3545; }

        .success {
            color: green;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>لوحة إدارة المنتجات</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <a href="{{ route('admin.products.create') }}" class="add">
        إضافة منتج جديد
    </a>

    <table>
        <tr>
            <th>الصورة</th>
            <th>اسم المنتج</th>
            <th>السعر</th>
            <th>المخزون</th>
            <th>الإجراءات</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>
                <img src="{{ $product->image }}" alt="{{ $product->name }}">
            </td>

            <td>{{ $product->name }}</td>

            <td>{{ $product->price }} شيكل</td>

            <td>{{ $product->stock }}</td>

            <td>
                <a href="{{ route('admin.products.edit', $product->id) }}"
                   class="edit">تعديل</a>

                <form action="{{ route('admin.products.destroy', $product->id) }}"
                      method="POST" style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete"
                        onclick="return confirm('هل أنت متأكد من حذف المنتج؟')">
                        حذف
                    </button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>