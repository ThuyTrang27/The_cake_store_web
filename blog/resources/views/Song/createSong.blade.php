<!DOCTYPE html>
<html>
<head>
    <title>Thêm Bài Hát Mới</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 50px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; max-width: 500px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; width: 100%; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>➕ Thêm Bài Hát Mới</h2>
        <form action="{{ route('Song.store') }}" method="POST">
            @csrf
            <input type="text" name="Name" placeholder="Tên bài hát (vd: Waiting for you)" required>
            <input type="text" name="Artist" placeholder="Ca sĩ (vd: Mono)" required>
            <input type="text" name="Img" placeholder="Link ảnh bìa (URL)" required>
            <input type="text" name="Url" placeholder="Link file nhạc (.mp3 URL)" required>
            <input type="text" name="Times" placeholder="Thời lượng (vd: 04:25)" required>
            <input type="text" name="Genre" placeholder="Thể loại (vd: V-Pop)" required>
            <button type="submit">Lưu Bài Hát</button>
        </form>
        <br>
        <a href="{{ route('Song.showSong') }}">⬅️ Quay lại danh sách</a>
    </div>
</body>
</html>