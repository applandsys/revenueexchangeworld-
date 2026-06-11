<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
class QrCodeController extends Controller
{
    public function generate()
    {
        $text = "Imtiaz Hossain Nihal
            DIRECTOR
            +8801707912405
            imtiaz@revenueexchangeworld.com";

        return QrCode::format('png')
            ->size(300)
            ->errorCorrection('H')
            ->merge(public_path('/images/imtian.jpg'), 0.25, true) // your image in public/
            ->margin(2)
            ->generate($text);
    }

}
