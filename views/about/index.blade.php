@extends('layouts.app')

@section('title', 'À propos - Teranga Service')

@section('content')
<!-- Hero -->
<div data-aos="fade-down" style="background: linear-gradient(135deg, #1B3A6B, #1B3A6B 90%); color: white; padding: 80px 20px; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="font-size: clamp(28px, 6vw, 48px); font-weight: bold; margin-bottom: 8px;">À propos de nous</h1>
        <p style="font-size: clamp(14px, 2vw, 20px); color: #D1D5DB;">Teranga Service, bien plus qu'un service, un engagement.</p>
    </div>
</div>

<!-- Contenu -->
<div style="padding: 40px 16px; max-width: 1000px; margin: 0 auto;">
    <!-- Introduction -->
    <div data-aos="fade-up" class="card" style="padding: 20px; margin-bottom: 24px; border-top: 4px solid #3A9E3A;">
        <h2 style="font-size: clamp(20px, 2.5vw, 28px); font-weight: bold; color: #1B3A6B; margin-bottom: 12px;">Notre mission</h2>
        <p style="color: #4B5563; line-height: 1.8; font-size: clamp(14px, 1.2vw, 16px);">
            Née au Sénégal, Teranga Service a pour mission de simplifier le quotidien des familles en leur connectant avec des professionnels qualifiés, fiables et passionnés.
        </p>
    </div>

    <!-- Nos valeurs - Responsive -->
    <div data-aos="fade-up" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 24px; margin-bottom: 30px;">
        <div class="card" style="padding: 16px; text-align: center; border-top: 4px solid #3A9E3A;">
            <div style="font-size: clamp(32px, 4vw, 40px); margin-bottom: 8px;">🤝</div>
            <h3 style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.2vw, 16px); margin-bottom: 4px;">Confiance</h3>
            <p style="color: #6B7280; font-size: clamp(12px, 1vw, 14px);">Prestataires vérifiés</p>
        </div>
        <div class="card" style="padding: 16px; text-align: center; border-top: 4px solid #3A9E3A;">
            <div style="font-size: clamp(32px, 4vw, 40px); margin-bottom: 8px;">⭐</div>
            <h3 style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.2vw, 16px); margin-bottom: 4px;">Qualité</h3>
            <p style="color: #6B7280; font-size: clamp(12px, 1vw, 14px);">Services de qualité</p>
        </div>
        <div class="card" style="padding: 16px; text-align: center; border-top: 4px solid #3A9E3A;">
            <div style="font-size: clamp(32px, 4vw, 40px); margin-bottom: 8px;">📍</div>
            <h3 style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.2vw, 16px); margin-bottom: 4px;">Proximité</h3>
            <p style="color: #6B7280; font-size: clamp(12px, 1vw, 14px);">Près de chez vous</p>
        </div>
        <div class="card" style="padding: 16px; text-align: center; border-top: 4px solid #3A9E3A;">
            <div style="font-size: clamp(32px, 4vw, 40px); margin-bottom: 8px;">🏆</div>
            <h3 style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.2vw, 16px); margin-bottom: 4px;">Excellence</h3>
            <p style="color: #6B7280; font-size: clamp(12px, 1vw, 14px);">Engagement qualité</p>
        </div>
    </div>

    <!-- Notre équipe -->
    <div data-aos="fade-up" class="card" style="padding: 20px; border-top: 4px solid #3A9E3A;">
        <h2 style="font-size: clamp(20px, 2.5vw, 28px); font-weight: bold; color: #1B3A6B; text-align: center; margin-bottom: 16px;">Notre équipe</h2>
        <p style="text-align: center; color: #6B7280; font-size: clamp(13px, 1.2vw, 16px); margin-bottom: 20px;">Des personnes engagées pour vous servir</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px;">
            <div style="text-align: center;">
                <div style="font-size: clamp(40px, 5vw, 56px); margin-bottom: 4px;">👨‍🍳</div>
                <p style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.2vw, 16px);">Mamadou Fall</p>
                <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Chef cuisinier</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: clamp(40px, 5vw, 56px); margin-bottom: 4px;">👨‍💼</div>
                <p style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.2vw, 16px);">Ousmane Diop</p>
                <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Responsable Partenariats</p>
            </div>
            <div style="text-align: center;">
                <div style="font-size: clamp(40px, 5vw, 56px); margin-bottom: 4px;">👨‍🔧</div>
                <p style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.2vw, 16px);">Omar Barry</p>
                <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Responsable Techniques</p>
            </div>
        </div>
    </div>
</div>
@endsection