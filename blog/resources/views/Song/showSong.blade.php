<!DOCTYPE html>
<html>
<head>
    <title>Danh sách bài hát - Trò chơi kỳ thú</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4; /* Đổi nền xám nhạt để nổi bật các card bài hát */
            color: #333;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        /* Nút thêm mới trên cùng */
        .add-btn {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 12px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 20px;
            transition: 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .add-btn:hover {
            background: #218838;
            transform: scale(1.05);
        }

        .song-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); /* Tự động xuống hàng nếu màn hình nhỏ */
            gap: 25px;
        }

        .song {
            background: white;
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            transition: 0.3s;
            border: 1px solid #ddd;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .song:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .song img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }

        .song h3 {
            margin: 15px 0 5px;
            font-size: 18px;
            color: #222;
        }

        .song p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }

        /* Group các nút điều khiển */
        .action-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 15px 0;
        }

        .btn {
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 13px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }

        .btn-edit {
            background: #ffc107;
            color: #000;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn:hover {
            opacity: 0.8;
        }

        audio {
            width: 100%;
            height: 35px;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<h2>🎵 DANH SÁCH BÀI HÁT</h2>

<div style="text-align: center;">
    <a href="songs/create" class="add-btn">➕ Thêm bài hát mới</a>
</div>

<div class="song-container">

@foreach($songs as $song)

    <div class="song">
        <img src="{{ $song['Img'] }}" alt="Song Cover">

        <h3>{{ $song['Name'] }}</h3>

        <p><strong>Ca sĩ:</strong> {{ $song['Artist'] }}</p>
        <p>{{ $song['Genre'] }} • {{ $song['Times'] }}</p>
        <p>❤️ {{ $song['Likes'] }}</p>

        <div class="action-group">
            <a href="{{ route('Song.edit', $song['id']) }}" class="btn btn-edit">✏️ Sửa</a>

            <form action="{{ route('Song.destroy', $song['id']) }}" method="POST" onsubmit="return confirm('Bạn có muốn xóa bài hát này khỏi trò chơi không?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">🗑️ Xóa</button>
            </form>
        </div>

        <audio controls>
            <source src="{{ $song['Url'] }}" type="audio/mpeg">
        </audio>
    </div>

@endforeach

</div>

</body>
</html>