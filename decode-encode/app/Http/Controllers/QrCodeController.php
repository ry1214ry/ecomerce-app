<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeController extends Controller
{
    public function showForm()
    {
        return view('qr.form');
    }

    public function generate(Request $request)
    {
        $text = $request->input('text');
        $qrCode = QrCode::size(250)->generate($text);
        return view('qr.result', compact('qrCode', 'text'));
    }
}