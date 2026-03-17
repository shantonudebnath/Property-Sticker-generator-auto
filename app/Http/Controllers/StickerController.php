<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StickerController extends Controller
{
    // Show Form
    public function index()
    {
        return view('sticker.form');
    }

    // Handle Preview
    public function preview(Request $request)
    {
        $year  = $request->year;
        $start = (int)$request->start;
        $end   = (int)$request->end;

        $codes = [];

        for ($i = $start; $i <= $end; $i++) {

            $assetNo = str_pad($i, 4, '0', STR_PAD_LEFT);

            $codes[] = $year . '-SD-' . $assetNo;
        }

        return view('sticker.preview', compact('codes'));
    }
}
