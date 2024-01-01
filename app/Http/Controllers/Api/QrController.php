<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class QrController extends Controller
{
    public function generate(Request $request)
    {
        $data = $request->validate([
            'text'   => 'required|string',
            'size'   => 'nullable|integer|between:50,2000',
            'format' => 'nullable|in:png,svg',
            'download' => 'nullable|boolean'
        ]);

        $text = $data['text'];
        $size = $data['size'] ?? 300;
        $format = $data['format'] ?? 'png';

        if ($format === 'svg') {
            $svg = QrCode::size($size)->generate($text); // returns SVG string
            return response($svg, 200)->header('Content-Type', 'image/svg+xml');
        }

        // PNG (binary)
        $png = QrCode::format('png')->size($size)->generate($text);

        // If client asked to download as file:
        if (!empty($data['download'])) {
            return response($png, 200)
                ->header('Content-Type', 'image/png')
                ->header('Content-Disposition', 'attachment; filename="qrcode.png"');
        }


        // $png = QrCode::format('png')->size($size)->generate($text);
        // $filename = 'qrcodes/' . now()->format('Ymd_His') . '_' . substr(md5($text),0,8) . '.png';
        // Storage::put('public/'.$filename, $png);
        // $url = asset('storage/'.$filename);
        // return response()->json(['url' => $url]);


        // Default: return base64 data URI in JSON (easy for APIs)
        $b64 = base64_encode($png);
        return response()->json([
            'data' => 'data:image/png;base64,' . $b64,
            'size' => $size,
            'format' => 'png',
        ]);
    }
}
