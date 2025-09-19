@extends('layouts.app')

@section('content')
<div class="container d-flex flex-column align-items-center justify-content-center" style="min-height: 70vh;">
    <div class="text-center">
        <div style="display: flex; justify-content: center; align-items: center; margin-bottom: 20px;">
            <div style="width: 90px; height: 90px; border-radius: 50%; background: #eaf7ea; display: flex; align-items: center; justify-content: center;">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="12" fill="#eaf7ea"/>
                    <path d="M7 13.5L11 17L17 9.5" stroke="#7ed957" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
        <h2 style="color: #00a3c6; font-weight: 500;">Welcome!</h2>
        <p style="color: #888; margin-bottom: 20px;">Je bent op de homepagina.</p>
        <hr style="margin: 30px 0;">
        <div style="font-size: 1.2rem; margin-bottom: 30px;">
            Gebruiker: <span style="font-weight: bold; color: #666;">Gast</span>
        </div>
        <a href="/showcase" class="btn btn-info" style="color: #fff; font-size: 1.2rem; padding: 10px 40px; border-radius: 7px;">CONTINUE &gt;</a>
    </div>
</div>
@endsection
