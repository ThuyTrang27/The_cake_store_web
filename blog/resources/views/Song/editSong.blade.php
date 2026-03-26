<!DOCTYPE html>
<html>

<head>
    <title>Chỉnh Sửa Bài Hát</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 50px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background: #ffc107;
            color: black;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>✏️ Chỉnh Sửa Bài Hát</h2>
        <form action="{{ route('Song.update', $song['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="Likes" value="{{ $song['Likes'] ?? 0 }}">
            <input type="hidden" name="Year" value="{{ $song['Year'] ?? '' }}">

            <label>Tên bài hát:</label>
            <input type="text" name="Name" value="{{ $song['Name'] ?? '' }}" required>

            <label>Ca sĩ:</label>
            <input type="text" name="Artist" value="{{ $song['Artist'] ?? ''}}" required>

            <label>Link ảnh:</label>
            <input type="text" name="Img" value="{{ $song['Img'] ?? ''}}" required>

            <label>Link nhạc:</label>
            <input type="text" name="Url" value="{{ $song['Url'] ?? ''}}" required>

            <label>Thời lượng:</label>
            <input type="text" name="Times" value="{{ $song['Times'] ?? ''}}" required>

            <label>Thể loại:</label>
            <input type="text" name="Genre" value="{{ $song['Genre'] ?? ''}}" required>

            <button type="submit">Cập Nhật Thay Đổi</button>
        </form>
        <br>
        <a href="{{ route('Song.showSong') }}">⬅️ Hủy bỏ</a>
    </div>
</body>

</html>