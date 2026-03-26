<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SongController extends Controller
{
    // Đảm bảo URL này khớp chính xác với Resource Name trên MockAPI của bạn (chữ hoa/thường)
    const API_URL = "https://68e491038e116898997c170f.mockapi.io/Song";

    public function getSongs()
    {
        $response = Http::get(self::API_URL);
        $songs = $response->json();

        // Nếu API trả về lỗi hoặc trống, gán mảng rỗng để tránh lỗi foreach ở View
        if ($response->failed()) {
            $songs = [];
        }

        return view('Song.showSong', compact('songs'));
    }

    public function create()
    {
        return view('Song.createSong');
    }

    public function store(Request $request)
    {
        $response = Http::post(self::API_URL, [
            'Name'   => $request->Name,
            'Artist' => $request->Artist,
            'Url'    => $request->Url,
            'Img'    => $request->Img,
            'Times'  => $request->Times,
            'Genre'  => $request->Genre,
            'Likes'  => 0, // MockAPI thường thích kiểu số (Number)
            'Year'   => (int)date('Y'),
            'Count'  => 0,
            'Date'   => date('d/m/Y'),
        ]);

        if ($response->successful()) {
            return redirect()->route('Song.showSong')->with('success', 'Thêm bài hát thành công!');
        }

        return back()->with('error', 'Không thể thêm bài hát. Lỗi: ' . $response->status());
    }

    public function edit($id)
    {
        $response = Http::get(self::API_URL . '/' . $id);

        if ($response->failed()) {
            return redirect()->route('Song.showSong')->with('error', 'Không tìm thấy bài hát');
        }

        $song = $response->json();
        return view('Song.editSong', compact('song'));
    }

    public function update(Request $request, $id)
    {
        // Sử dụng PUT hoặc PATCH để cập nhật
        $response = Http::put(self::API_URL . '/' . $id, [
            'Name'   => $request->Name,
            'Artist' => $request->Artist,
            'Url'    => $request->Url,
            'Img'    => $request->Img,
            'Times'  => $request->Times,
            'Genre'  => $request->Genre,
            // Giữ lại các giá trị cũ nếu không sửa, ép kiểu số để khớp MockAPI
            'Likes'  => (int)($request->Likes ?? 0),
            'Year'   => (int)($request->Year ?? date('Y')),
        ]);

        if ($response->successful()) {
            return redirect()->route('Song.showSong')->with('success', 'Cập nhật thành công!');
        }

        return back()->with('error', 'Cập nhật thất bại!');
    }

    public function destroy($id)
    {
        $response = Http::delete(self::API_URL . '/' . $id);

        if ($response->successful()) {
            return redirect()->route('Song.showSong')->with('success', 'Đã xóa bài hát!');
        }

        return redirect()->route('Song.showSong')->with('error', 'Xóa thất bại!');
    }
}