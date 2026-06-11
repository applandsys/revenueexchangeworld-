@extends('layouts.dashboard')

@section('content')
    <div class="container">

        <div class="business-card">

            <div class="card-top">

                <!-- Replace image URL -->
                <img src="{{ asset('images/imtiaz.jpg') }}" style="width: 200px" class="logo">

            </div>

            <div class="card-body-custom">

                <h2>Imtiaz Hossain Nihal</h2>

                <div class="designation">
                    DIRECTOR
                </div>

                <div class="info-box">
                    <i class="bi bi-telephone-fill"></i>
                    <span>+8801707912405</span>
                </div>

                <div class="info-box">
                    <i class="bi bi-envelope-fill"></i>
                    <span>imtiaz@revenueexchangeworld.com</span>
                </div>

                <div class="socials">

                    <a href="#"><i class="bi bi-facebook"></i></a>

                    <a href="#"><i class="bi bi-linkedin"></i></a>

                    <a href="#"><i class="bi bi-whatsapp"></i></a>

                    <a href="#"><i class="bi bi-globe"></i></a>

                </div>

            </div>

        </div>

        <div style="background:#fff;padding:15px;display:inline-block;border-radius:10px">
            <img src="{{ route('qr.generate') }}" alt="QR Code">
        </div>

    </div>
@endsection
