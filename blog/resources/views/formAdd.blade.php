<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add new product</title>
    <link rel="stylesheet" href="{{ asset('css/formAdd.css') }}">
</head>
<body>    
    <div class="container">       
    
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
            <div class="subHeader">
                <h2>Quản lý phòng</h2>
                <div class="button-group">
                    <a href="{{ route('products.showProducts') }}">
                        <button type="button" class="show">Hiển thị</button>
                    </a>
                    <button type="submit" class="add">Thêm mới phòng</button>
                </div>
            </div>
            <hr>  
            <div class="subBody">
                <div class="form-group">
                    <h4 class="name">Tên phòng:</h4>
                    <input type="text" class="form-control" id="name" placeholder="Tên phòng" name="name">
                </div>
                <div class="form-group">
                    <h4 class="description">Mô tả phòng:</h4>
                    <input type="text" class="form-control" id="description" placeholder="Mô tả phòng" name="description">
                </div>
                <div class="form-group">
                    <h4 class="cost">Giá:</h4>
                    <input type="number" class="form-control" id="price" placeholder="Giá phòng" name="price">
                </div>
                <input type="file" id="image" name="image" hidden>

                <div class="image">
                    <label for="image" class="image-box" id="imageLabel">
                        Chọn hình ảnh
                    </label>
                </div>
                <script>
                    const input = document.getElementById("image");
                    const label = document.getElementById("imageLabel");

                    input.addEventListener("change", function() {
                        if (this.files.length > 0) {
                            label.innerText = this.files[0].name;
                        }
                    });
                </script>
            </div>
        </form>
    </div>

</body>
</html>