<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\PhotoSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoboothController extends Controller
{
    public function start()
    {
        return view('booth.start');
    }

    public function payment(Request $request)
    {
        if ($request->query('guest') === '1') {
            $request->session()->put('booth_guest', true);
        }

        return view('booth.payment');
    }

    public function createSession(Request $request)
    {
        $request->validate([
            'package_name' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $user = $request->session()->get('booth_user');

        $session = PhotoSession::create([
            'user_id' => $user['id'] ?? null,
            'session_code' => 'KWO-' . strtoupper(Str::random(8)),
            'package_name' => $request->package_name,
            'price' => $request->price,
            'payment_status' => 'paid',
        ]);

        return redirect()->route('booth.capture', $session->session_code);
    }

    public function capture(string $sessionCode)
    {
        $session = PhotoSession::where('session_code', $sessionCode)->firstOrFail();

        return view('booth.capture', compact('session'));
    }

    public function storePhoto(Request $request, string $sessionCode)
    {
        $session = PhotoSession::where('session_code', $sessionCode)->firstOrFail();

        $request->validate([
            'image_base64' => ['required', 'string'],
            'shot_order' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        $dataUri = $request->input('image_base64');
        if (!str_contains($dataUri, ',')) {
            return response()->json(['message' => 'Format gambar tidak valid.'], 422);
        }

        [, $base64Data] = explode(',', $dataUri, 2);
        $binary = base64_decode($base64Data, true);

        if ($binary === false) {
            return response()->json(['message' => 'Gagal memproses gambar.'], 422);
        }

        $filename = 'photobooth/' . $session->session_code . '/shot_' . $request->shot_order . '_' . time() . '.png';
        Storage::disk('public')->put($filename, $binary);

        $photo = Photo::updateOrCreate(
            [
                'photo_session_id' => $session->id,
                'shot_order' => $request->shot_order,
            ],
            [
                'file_path' => $filename,
            ]
        );

        return response()->json([
            'ok' => true,
            'photo_id' => $photo->id,
            'url' => Storage::url($filename),
        ]);
    }

    public function preview(string $sessionCode)
    {
        $session = PhotoSession::with('photos')->where('session_code', $sessionCode)->firstOrFail();

        return view('booth.preview', compact('session'));
    }

    public function saveStrip(Request $request, string $sessionCode)
    {
        $session = PhotoSession::where('session_code', $sessionCode)->firstOrFail();

        $request->validate([
            'strip_base64' => ['required', 'string'],
        ]);

        [, $base64Data] = explode(',', $request->input('strip_base64'), 2);
        $binary = base64_decode($base64Data, true);

        $stripPath = 'photobooth/' . $session->session_code . '/strip_final.png';
        Storage::disk('public')->put($stripPath, $binary);

        $session->update(['strip_path' => $stripPath]);

        return response()->json([
            'ok' => true,
            'redirect_url' => route('booth.result', $session->session_code),
        ]);
    }

    public function result(string $sessionCode)
    {
        $session = PhotoSession::with('photos')->where('session_code', $sessionCode)->firstOrFail();

        return view('booth.result', compact('session'));
    }
}