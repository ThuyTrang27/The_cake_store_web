<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>

    <link rel="stylesheet" href="{{ asset('css/showProduct.css') }}">
</head>
<body>

<div class="container">
    <h1 class="title">Book đi nào. Mãi bên nhau bạn nhé!</h1>
    <p>Top nơi sang chảnh đón hè đã sẵn sàng trên Travelcon. Book đi ngay nè.</p>

    <div class="product-grid">
        @foreach($products as $product)
            <div class="card">
                @if(isset($product['image']))
                    <img src="{{ asset('uploads/' . $product['image']) }}" class="card-img">
                @endif

                <div class="card-body">
                    <h3 class="name">{{ $product['name'] }}</h3>
                    <p class="description">{{ $product['description'] }}</p>
                    <div class="price-grid">
                         <p class="price-label">Giá tiền</p>
                        @if(isset($product['price']) && $product['price'] > 0)
                            <h4 class="price">{{ number_format($product['price']) }} đ</h4>
                        @endif
                    </div>
                   

                    <button class="btn-book">Đặt Ngay ✦</button>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>