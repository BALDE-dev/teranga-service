@extends('layouts.app')

@section('title', 'Accueil - Teranga Service')

@section('content')
<!-- 1. HERO SECTION - Responsive -->
<div data-aos="fade-down" style="background: linear-gradient(135deg, #1B3A6B, #1B3A6B 90%); color: white; padding: 80px 20px; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="font-size: clamp(24px, 6vw, 48px); font-weight: bold; margin-bottom: 12px; line-height: 1.2;">
            Vos services à domicile
            <br><span style="color: #3A9E3A;">en toute confiance</span>
        </h1>
        <p style="font-size: clamp(14px, 2vw, 18px); margin-bottom: 20px; color: #D1D5DB; padding: 0 10px;">
            Teranga Service vous connecte avec des professionnels qualifiés pour tous vos besoins à la maison, en quelques clics et en toute sécurité.
        </p>
        
        <!-- Barre de recherche responsive -->
        <div style="display: flex; gap: 8px; max-width: 500px; margin: 0 auto 20px; background: white; border-radius: 50px; padding: 4px; flex-wrap: wrap; justify-content: center;">
            <input type="text" placeholder="🔍 Ménage, Dakar Plateau..." style="flex: 1; min-width: 150px; padding: 10px 16px; border: none; border-radius: 50px; outline: none; font-size: 14px; color: #1B3A6B;">
            <button style="background: #3A9E3A; color: white; padding: 10px 20px; border: none; border-radius: 50px; cursor: pointer; font-weight: 600; font-size: 14px; white-space: nowrap;">Réserver</button>
        </div>
        <!-- Boutons d'action -->
        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a href="#comment-ca-marche" style="background: transparent; border: 2px solid #3A9E3A; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: clamp(12px, 1.5vw, 16px);">Comment ça marche</a>
        </div>
    </div>
</div>
<!-- 2. STATISTIQUES - Responsive (2 colonnes sur mobile, 4 sur desktop) -->
<div data-aos="fade-up" style="padding: 40px 20px; background-color: #F7F7F7;">
    <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 16px; text-align: center;">
        <div style="padding: 8px;">
            <div style="font-size: clamp(24px, 4vw, 32px); color: #3A9E3A;">👥</div>
            <div style="font-size: clamp(18px, 3vw, 24px); font-weight: bold; color: #1B3A6B;">300+</div>
            <div style="color: #6B7280; font-size: clamp(11px, 1.2vw, 14px);">Professionnels</div>
        </div>
        <div style="padding: 8px;">
            <div style="font-size: clamp(24px, 4vw, 32px); color: #3A9E3A;">⭐</div>
            <div style="font-size: clamp(18px, 3vw, 24px); font-weight: bold; color: #1B3A6B;">1500+</div>
            <div style="color: #6B7280; font-size: clamp(11px, 1.2vw, 14px);">Clients satisfaits</div>
        </div>
        <div style="padding: 8px;">
            <div style="font-size: clamp(24px, 4vw, 32px); color: #3A9E3A;">📋</div>
            <div style="font-size: clamp(18px, 3vw, 24px); font-weight: bold; color: #1B3A6B;">2 000+</div>
            <div style="color: #6B7280; font-size: clamp(11px, 1.2vw, 14px);">Services réalisés</div>
        </div>
        <div style="padding: 8px;">
            <div style="font-size: clamp(24px, 4vw, 32px); color: #3A9E3A;">⏰</div>
            <div style="font-size: clamp(18px, 3vw, 24px); font-weight: bold; color: #1B3A6B;">24h/24</div>
            <div style="color: #6B7280; font-size: clamp(11px, 1.2vw, 14px);">Disponibilité</div>
        </div>
    </div>
</div>

<!-- 3. COMMENT ÇA MARCHE - Responsive -->
<div id="comment-ca-marche" data-aos="fade-up" style="padding: 60px 20px; background-color: #F9FAFB;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h2 style="font-size: clamp(22px, 4vw, 32px); font-weight: bold; text-align: center; color: #1B3A6B; margin-bottom: 8px;">Comment ça marche ?</h2>
        <p style="text-align: center; color: #6B7280; font-size: clamp(13px, 1.5vw, 16px); margin-bottom: 30px;">Trouvez un prestataire qualifié en quelques clics</p>
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px;">
            <!-- Étape 1 -->
            <div data-aos="fade-up" data-aos-delay="0" style="text-align: center; padding: 16px;">
                <div style="background: #3A9E3A; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: white; font-size: 24px; font-weight: bold; position: relative;">
                    1
                    <div style="position: absolute; top: -6px; right: -6px; background: #1B3A6B; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px;">🔍</div>
                </div>
                <h3 style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.5vw, 18px); margin-bottom: 4px;">Choisissez</h3>
                <p style="color: #6B7280; font-size: clamp(12px, 1.2vw, 14px);">Sélectionnez votre service</p>
            </div>

            <!-- Étape 2 -->
            <div data-aos="fade-up" data-aos-delay="100" style="text-align: center; padding: 16px;">
                <div style="background: #3A9E3A; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: white; font-size: 24px; font-weight: bold; position: relative;">
                    2
                    <div style="position: absolute; top: -6px; right: -6px; background: #1B3A6B; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px;">📅</div>
                </div>
                <h3 style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.5vw, 18px); margin-bottom: 4px;">Réservez</h3>
                <p style="color: #6B7280; font-size: clamp(12px, 1.2vw, 14px);">Planifiez votre intervention</p>
            </div>

            <!-- Étape 3 -->
            <div data-aos="fade-up" data-aos-delay="200" style="text-align: center; padding: 16px;">
                <div style="background: #3A9E3A; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: white; font-size: 24px; font-weight: bold; position: relative;">
                    3
                    <div style="position: absolute; top: -6px; right: -6px; background: #1B3A6B; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px;">👨‍🔧</div>
                </div>
                <h3 style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.5vw, 18px); margin-bottom: 4px;">Intervenez</h3>
                <p style="color: #6B7280; font-size: clamp(12px, 1.2vw, 14px);">Nous venons chez vous</p>
            </div>

            <!-- Étape 4 -->
            <div data-aos="fade-up" data-aos-delay="300" style="text-align: center; padding: 16px;">
                <div style="background: #3A9E3A; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: white; font-size: 24px; font-weight: bold; position: relative;">
                    4
                    <div style="position: absolute; top: -6px; right: -6px; background: #1B3A6B; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px;">😊</div>
                </div>
                <h3 style="font-weight: bold; color: #1B3A6B; font-size: clamp(14px, 1.5vw, 18px); margin-bottom: 4px;">Profitez</h3>
                <p style="color: #6B7280; font-size: clamp(12px, 1.2vw, 14px);">Service de qualité</p>
            </div>
        </div>
    </div>
</div>

<!-- 5. TÉMOIGNAGES - Responsive -->
<div data-aos="fade-up" style="padding: 60px 20px; background-color: #F7F7F7;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h2 style="font-size: clamp(22px, 4vw, 32px); font-weight: bold; text-align: center; color: #1B3A6B; margin-bottom: 8px;">Témoignages</h2>
        <p style="text-align: center; color: #6B7280; font-size: clamp(13px, 1.5vw, 16px); margin-bottom: 30px;">Ils nous font confiance</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div class="card" style="padding: 20px; border-top: 4px solid #3A9E3A;">
                <div style="color: #FBBF24; font-size: 16px;">★★★★★</div>
                <p style="margin: 12px 0; color: #4B5563; font-size: clamp(12px, 1.2vw, 14px); font-style: italic;">"Service impeccable ! Je recommande vivement."</p>
                <p style="font-weight: 600; font-size: clamp(12px, 1.2vw, 14px);">— Aissatou D.</p>
            </div>
            <div class="card" style="padding: 20px; border-top: 4px solid #3A9E3A;">
                <div style="color: #FBBF24; font-size: 16px;">★★★★★</div>
                <p style="margin: 12px 0; color: #4B5563; font-size: clamp(12px, 1.2vw, 14px); font-style: italic;">"Excellente expérience, un vrai gain de temps !"</p>
                <p style="font-weight: 600; font-size: clamp(12px, 1.2vw, 14px);">— Fatou M.</p>
            </div>
            <div class="card" style="padding: 20px; border-top: 4px solid #3A9E3A;">
                <div style="color: #FBBF24; font-size: 16px;">★★★★★</div>
                <p style="margin: 12px 0; color: #4B5563; font-size: clamp(12px, 1.2vw, 14px); font-style: italic;">"Service rapide et professionnel. Je recommande !"</p>
                <p style="font-weight: 600; font-size: clamp(12px, 1.2vw, 14px);">— Mamadou F.</p>
            </div>
        </div>
    </div>
</div>

<!-- 4. SERVICES - Responsive (1 colonne mobile, 2 tablette, 3 desktop) -->
<div data-aos="fade-up" style="padding: 40px 16px;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h2 style="font-size: clamp(22px, 4vw, 32px); font-weight: bold; text-align: center; color: #1B3A6B; margin-bottom: 8px;">Nos services</h2>
        <p style="text-align: center; color: #6B7280; font-size: clamp(13px, 1.5vw, 16px); margin-bottom: 30px;">Découvrez tous nos services à domicile</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
            <!-- Service 1 -->
            <div class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">⚡</div>
                <h3 style="font-size: clamp(16px, 1.5vw, 20px); font-weight: bold; color: #1B3A6B; margin-bottom: 4px;">Électricité</h3>
                <p style="color: #6B7280; font-size: clamp(12px, 1.2vw, 14px);">Installation, dépannage</p>
            </div>
            <!-- Service 2 -->
            <div class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">🔧</div>
                <h3 style="font-size: clamp(16px, 1.5vw, 20px); font-weight: bold; color: #1B3A6B; margin-bottom: 4px;">Plomberie</h3>
                <p style="color: #6B7280; font-size: clamp(12px, 1.2vw, 14px);">Installation, réparation</p>
            </div>
            <!-- Service 3 -->
            <div class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">🧹</div>
                <h3 style="font-size: clamp(16px, 1.5vw, 20px); font-weight: bold; color: #1B3A6B; margin-bottom: 4px;">Ménage</h3>
                <p style="color: #6B7280; font-size: clamp(12px, 1.2vw, 14px);">Nettoyage complet</p>
            </div>
            <!-- Service 4 -->
            <div class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">🍳</div>
                <h3 style="font-size: clamp(16px, 1.5vw, 20px); font-weight: bold; color: #1B3A6B; margin-bottom: 4px;">Cuisine</h3>
                <p style="color: #6B7280; font-size: clamp(12px, 1.2vw, 14px);">Repas à domicile</p>
            </div>
            <!-- Service 5 -->
            <div class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">❄️</div>
                <h3 style="font-size: clamp(16px, 1.5vw, 20px); font-weight: bold; color: #1B3A6B; margin-bottom: 4px;">Climatisation</h3>
                <p style="color: #6B7280; font-size: clamp(12px, 1.2vw, 14px);">Installation, dépannage</p>
            </div>
            <!-- Service 6 -->
            <div class="card" style="padding: 20px; text-align: center; border-top: 4px solid #3A9E3A;">
                <div style="font-size: clamp(36px, 5vw, 48px); margin-bottom: 12px;">💻</div>
                <h3 style="font-size: clamp(16px, 1.5vw, 20px); font-weight: bold; color: #1B3A6B; margin-bottom: 4px;">Informatique</h3>
                <p style="color: #6B7280; font-size: clamp(12px, 1.2vw, 14px);">Maintenance, assistance</p>
            </div>
        </div>
    </div>
</div>

<!-- 6. CTA FINAL - Responsive -->
<div data-aos="zoom-in" style="padding: 60px 20px; background-color: #1B3A6B; color: white; text-align: center;">
    <div style="max-width: 600px; margin: 0 auto;">
        <h2 style="font-size: clamp(20px, 4vw, 32px); font-weight: bold; margin-bottom: 12px;">Rejoignez notre communauté</h2>
        <p style="font-size: clamp(13px, 1.5vw, 16px); opacity: 0.8; margin-bottom: 20px;">Des milliers de familles nous font déjà confiance.</p>
        <a href="/prestataires" style="background-color: #3A9E3A; color: white; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: clamp(13px, 1.5vw, 16px); display: inline-block;">Réserver un service</a>
    </div>
</div>
@endsection