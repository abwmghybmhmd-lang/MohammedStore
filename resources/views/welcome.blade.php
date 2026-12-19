<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر محمد | التسوق الإلكتروني</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Tahoma, Arial, sans-serif;
    }
    body {
        background: #f5f6fa;
        color: #222;
    }
    header {
        background: #172554;
        color: white;
        padding: 22px 8%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    .logo {
        font-size: 27px;
        font-weight: bold;
    }
    nav a {
        color: white;
        text-decoration: none;
        margin: 0 12px;
        font-size: 15px;
    }
    .hero {
        background: linear-gradient(120deg, #1e3a8a, #2563eb);
        color: white;
        text-align: center;
        padding: 85px 20px;
    }
    .hero h1 {
        font-size: 38px;
        margin-bottom: 18px;
    }
    .hero p {
        font-size: 18px;
        margin-bottom: 25px;
    }
    .hero a {
        background: #facc15;
        color: #172554;
        padding: 13px 30px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
    }
    .container {
        padding: 50px 8%;
    }
    .section-title {
        text-align: center;
        margin-bottom: 35px;
        font-size: 28px;
        color: #172554;
    }
    .products {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;
    }
    .product {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 15px #00000012;
        text-align: center;
        padding-bottom: 20px;
        transition: .3s;
    }
    .product:hover {
        transform: translateY(-7px);
    }
    .product img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }
    .product h3 {
        margin: 15px 0 10px;
    }
    .price {
        color: #2563eb;
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 15px;
    }
    .product button {
        background: #172554;
        color: white;
        border: none;
        padding: 11px 22px;
        border-radius: 7px;
        cursor: pointer;
    }
    .product button:hover {
        background: #2563eb;
    }
    .cart {
        text-align: center;
        background: white;
        padding: 25px;
        margin-top: 35px;
        border-radius: 12px;
    }
    footer {
        background: #172554;
        color: white;
        text-align: center;
        padding: 25px;
        margin-top: 50px;
    }
    @media(max-width:600px) {
        header {
            justify-content: center;
            text-align: center;
        }
        .hero h1 {
            font-size: 28px;
        }
    }
</style>
</head>
<body>
<header>
    <div class="logo">🛍️ متجر محمد</div>
<nav>
    <a href="/">الرئيسية</a>
    <a href="#products">المنتجات</a>
    <a href="#cart">سلة المشتريات</a>
    <a href="#contact">تواصل معنا</a>
</nav>
</header>
<section class="hero">
    <h1>مرحباً بك في متجر محمد</h1>
    <p>اكتشف أفضل المنتجات بأفضل الأسعار</p>
    <a href="#products">تسوق الآن</a>
</section>
<div class="container" id="products">
<h2 class="section-title">منتجاتنا المميزة</h2>
<div class="products">
    @forelse($products as $product)
        <div class="product">
            @if($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}">
            @else
                <img src="https://placehold.co/500x400?text=Product" alt="صورة المنتج">
            @endif
            <h3>{{ $product->name }}</h3>
            <p class="price">
                {{ number_format($product->price, 2) }} شيكل
            </p>
            <button
                onclick="addToCart(this)"
                data-name="{{ $product->name }}"
                data-price="{{ $product->price }}">
                أضف للسلة
            </button>
        </div>
    @empty
        <p style="text-align:center; grid-column:1/-1;">
            لا توجد منتجات حالياً.
        </p>
    @endforelse
</div>
<div class="cart" id="cart">
    <h2>🛒 سلة المشتريات</h2>
    <p id="cartItems">لم تضف أي منتجات بعد</p>
    <h3 id="total">المجموع: 0 شيكل</h3>
</div>
</div>
<footer id="contact">
    <h3>متجر محمد الإلكتروني</h3>
    <p>شكراً لزيارتكم متجرنا ❤️</p>
    <p>جميع الحقوق محفوظة © 2026</p>
</footer>
<script>
    let cart = [];
    let total = 0;
    function addToCart(button) {
        let name = button.dataset.name;
        let price = Number(button.dataset.price);
        cart.push({name, price});
        total += price;
        document.getElementById('cartItems').innerHTML =
            cart.map(item =>
                item.name + ' - ' + item.price + ' شيكل'
            ).join('<br>');
        document.getElementById('total').innerText =
            'المجموع: ' + total.toFixed(2) + ' شيكل';
    }
</script>
</body>
</html>