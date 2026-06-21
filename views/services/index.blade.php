@extends('layouts.app')

@section('title', 'Nos services - Teranga Service')

@section('content')
<!-- Hero - Responsive -->
<div data-aos="fade-down" style="background: linear-gradient(135deg, #1B3A6B, #1B3A6B 90%); color: white; padding: 80px 20px; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="font-size: clamp(28px, 6vw, 48px); font-weight: bold; margin-bottom: 8px;">Nos services</h1>
        <p style="font-size: clamp(14px, 2vw, 20px); color: #D1D5DB; margin-bottom: 16px;">Découvrez tous nos services à domicile</p>
        
        <!-- Barre de recherche responsive -->
        <div style="display: flex; gap: 8px; max-width: 500px; margin: 16px auto 0; background: white; border-radius: 50px; padding: 4px; flex-wrap: wrap; justify-content: center;">
            <input type="text" placeholder="🔍 Rechercher un service..." style="flex: 1; min-width: 150px; padding: 10px 16px; border: none; border-radius: 50px; outline: none; font-size: 14px; color: #1B3A6B;">
            <button style="background: #3A9E3A; color: white; padding: 10px 20px; border: none; border-radius: 50px; cursor: pointer; font-weight: 600; font-size: 14px; white-space: nowrap;">Rechercher</button>
        </div>
    </div>
</div>

<!-- Liste des services - Responsive -->
<div style="padding: 40px 16px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        
        <!-- En-tête -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 16px;">
            <h2 style="font-size: clamp(18px, 3vw, 24px); font-weight: bold; color: #1B3A6B;">Nos services</h2>
            <a href="#" style="color: #3A9E3A; text-decoration: none; font-size: clamp(13px, 1.2vw, 14px); font-weight: 600;">Voir tout →</a>
        </div>
        
        <!-- Grille services - Responsive -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
            
            <!-- Service 1 -->
            <div data-aos="fade-up" data-aos-delay="0" class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">⚡</div>
                <h3 style="font-size: clamp(18px, 1.5vw, 22px); font-weight: bold; color: #1B3A6B; margin-bottom: 8px;">Électricité</h3>
                <p style="color: #6B7280; font-size: clamp(13px, 1.2vw, 14px); line-height: 1.6;">Installation électrique, dépannage et maintenance. Interventions rapides et garanties.</p>
                <div style="margin-top: 16px;">
                    <span style="color: #3A9E3A; font-size: clamp(18px, 2vw, 24px); font-weight: bold;">5 500 FCFA</span>
                    <span style="color: #6B7280; font-size: 13px;">/intervention</span>
                </div>
                <a href="/prestataires" style="display: inline-block; margin-top: 12px; background-color: #3A9E3A; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 14px;">Réserver</a>
            </div>

            <!-- Service 2 -->
            <div data-aos="fade-up" data-aos-delay="100" class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">🔧</div>
                <h3 style="font-size: clamp(18px, 1.5vw, 22px); font-weight: bold; color: #1B3A6B; margin-bottom: 8px;">Plomberie</h3>
                <p style="color: #6B7280; font-size: clamp(13px, 1.2vw, 14px); line-height: 1.6;">Installation, réparation et entretien de vos équipements sanitaires.</p>
                <div style="margin-top: 16px;">
                    <span style="color: #3A9E3A; font-size: clamp(18px, 2vw, 24px); font-weight: bold;">5 000 FCFA</span>
                    <span style="color: #6B7280; font-size: 13px;">/intervention</span>
                </div>
                <a href="/prestataires" style="display: inline-block; margin-top: 12px; background-color: #3A9E3A; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 14px;">Réserver</a>
            </div>

            <!-- Service 3 -->
            <div data-aos="fade-up" data-aos-delay="200" class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">🧹</div>
                <h3 style="font-size: clamp(18px, 1.5vw, 22px); font-weight: bold; color: #1B3A6B; margin-bottom: 8px;">Ménage</h3>
                <p style="color: #6B7280; font-size: clamp(13px, 1.2vw, 14px); line-height: 1.6;">Nettoyage complet de votre maison ou bureau. Lessive, repassage, vitres.</p>
                <div style="margin-top: 16px;">
                    <span style="color: #3A9E3A; font-size: clamp(18px, 2vw, 24px); font-weight: bold;">3 500 FCFA</span>
                    <span style="color: #6B7280; font-size: 13px;">/heure</span>
                </div>
                <a href="/prestataires" style="display: inline-block; margin-top: 12px; background-color: #3A9E3A; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 14px;">Réserver</a>
            </div>

            <!-- Service 4 -->
            <div data-aos="fade-up" data-aos-delay="0" class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">🍳</div>
                <h3 style="font-size: clamp(18px, 1.5vw, 22px); font-weight: bold; color: #1B3A6B; margin-bottom: 8px;">Cuisine à domicile</h3>
                <p style="color: #6B7280; font-size: clamp(13px, 1.2vw, 14px); line-height: 1.6;">Préparation de repas pour événements et particuliers.</p>
                <div style="margin-top: 16px;">
                    <span style="color: #3A9E3A; font-size: clamp(18px, 2vw, 24px); font-weight: bold;">3 000 FCFA</span>
                    <span style="color: #6B7280; font-size: 13px;">/repas</span>
                </div>
                <a href="/prestataires" style="display: inline-block; margin-top: 12px; background-color: #3A9E3A; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 14px;">Réserver</a>
            </div>

            <!-- Service 5 -->
            <div data-aos="fade-up" data-aos-delay="100" class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">❄️</div>
                <h3 style="font-size: clamp(18px, 1.5vw, 22px); font-weight: bold; color: #1B3A6B; margin-bottom: 8px;">Froid & Climatisation</h3>
                <p style="color: #6B7280; font-size: clamp(13px, 1.2vw, 14px); line-height: 1.6;">Installation et dépannage de climatiseurs et réfrigérateurs.</p>
                <div style="margin-top: 16px;">
                    <span style="color: #3A9E3A; font-size: clamp(18px, 2vw, 24px); font-weight: bold;">4 000 FCFA</span>
                    <span style="color: #6B7280; font-size: 13px;">/intervention</span>
                </div>
                <a href="/prestataires" style="display: inline-block; margin-top: 12px; background-color: #3A9E3A; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 14px;">Réserver</a>
            </div>

            <!-- Service 6 -->
            <div data-aos="fade-up" data-aos-delay="200" class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">💻</div>
                <h3 style="font-size: clamp(18px, 1.5vw, 22px); font-weight: bold; color: #1B3A6B; margin-bottom: 8px;">Informatique</h3>
                <p style="color: #6B7280; font-size: clamp(13px, 1.2vw, 14px); line-height: 1.6;">Maintenance informatique, installation de logiciels et assistance.</p>
                <div style="margin-top: 16px;">
                    <span style="color: #3A9E3A; font-size: clamp(18px, 2vw, 24px); font-weight: bold;">4 500 FCFA</span>
                    <span style="color: #6B7280; font-size: 13px;">/heure</span>
                </div>
                <a href="/prestataires" style="display: inline-block; margin-top: 12px; background-color: #3A9E3A; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 14px;">Réserver</a>
            </div>

        </div>
    </div>
</div>
@endsection