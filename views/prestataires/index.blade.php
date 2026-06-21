@extends('layouts.app')

@section('title', 'Prestataires - Teranga Service')

@section('content')
<!-- Hero - Responsive -->
 <div data-aos="fade-down" style="background: linear-gradient(135deg, #1B3A6B, #1B3A6B 90%); color: white; padding: 80px 20px; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="font-size: clamp(24px, 6vw, 48px); font-weight: bold; margin-bottom: 8px;">
            Vos services à domicile <br><span style="color: #3A9E3A;">en toute confiance</span>
        </h1>
        <p style="font-size: clamp(13px, 2vw, 18px); color: #D1D5DB; margin-bottom: 16px;">Teranga Service vous connecte avec des professionnels qualifiés.</p>
        
        <!-- Barre de recherche responsive -->
        <div style="display: flex; gap: 8px; max-width: 500px; margin: 0 auto; background: white; border-radius: 50px; padding: 4px; flex-wrap: wrap; justify-content: center;">
            <input type="text" placeholder="🔍 Ménage, Dakar Plateau..." style="flex: 1; min-width: 150px; padding: 10px 16px; border: none; border-radius: 50px; outline: none; font-size: 14px; color: #1B3A6B;">
            <button style="background: #3A9E3A; color: white; padding: 10px 20px; border: none; border-radius: 50px; cursor: pointer; font-weight: 600; font-size: 14px; white-space: nowrap;">Réserver</button>
        </div>
    </div>
</div>

<!-- Filtres - Responsive (1 colonne mobile, 2 tablette, 4 desktop) -->
<div style="padding: 20px 16px; max-width: 1200px; margin: 0 auto;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin-bottom: 20px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-top: 4px solid #3A9E3A;">
        <div>
            <label style="display: block; color: #374151; font-size: 12px; font-weight: 600; margin-bottom: 2px;">📍 Ville</label>
            <input type="text" placeholder="Dakar" style="width: 100%; padding: 6px 10px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 13px;">
        </div>
        <div>
            <label style="display: block; color: #374151; font-size: 12px; font-weight: 600; margin-bottom: 2px;">⭐ Note</label>
            <select style="width: 100%; padding: 6px 10px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 13px;">
                <option>Toutes</option>
                <option>4.5+</option>
                <option>4.0+</option>
            </select>
        </div>
        <div>
            <label style="display: block; color: #374151; font-size: 12px; font-weight: 600; margin-bottom: 2px;">💰 Prix max</label>
            <select style="width: 100%; padding: 6px 10px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 13px;">
                <option>Illimité</option>
                <option>5 000 FCFA</option>
                <option>10 000 FCFA</option>
            </select>
        </div>
        <div>
            <label style="display: block; color: #374151; font-size: 12px; font-weight: 600; margin-bottom: 2px;">📅 Dispo</label>
            <select style="width: 100%; padding: 6px 10px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 13px;">
                <option>Tous</option>
                <option>Aujourd'hui</option>
                <option>Cette semaine</option>
            </select>
        </div>
    </div>

    <!-- Résultats - Responsive -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 16px;">
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <span style="background: #1B3A6B; color: white; padding: 2px 10px; border-radius: 20px; font-size: 11px;">✅ Vérifiés</span>
            <span style="background: #3A9E3A; color: white; padding: 2px 10px; border-radius: 20px; font-size: 11px;">🔒 Sécurisé</span>
        </div>
        <span style="color: #6B7280; font-size: 13px;">24 prestataires</span>
    </div>

    <!-- Grille prestataires - Responsive -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
        
        <!-- Prestataire 1 -->
        <div data-aos="fade-up" data-aos-delay="0" class="card" style="padding: 0; overflow: hidden;">
            <div style="background: linear-gradient(135deg, #1B3A6B, #3A9E3A); padding: 20px; text-align: center; color: white;">
                <div style="font-size: 36px;">👨‍🔧</div>
                <h3 style="font-size: clamp(16px, 1.5vw, 18px); font-weight: bold; margin-top: 4px;">Mamadou Sow</h3>
                <p style="opacity: 0.8; font-size: 13px;">Spécialiste ménage</p>
                <span style="display: inline-block; background: #3A9E3A; padding: 2px 10px; border-radius: 20px; font-size: 10px;">✅ Vérifié</span>
            </div>
            <div style="padding: 12px;">
                <p style="color: #6B7280; font-size: 13px;"><span style="font-weight: bold;">📍</span> Dakar - Plateau</p>
                <p style="color: #6B7280; font-size: 13px;"><span style="font-weight: bold;">⭐</span> 4.9/5 (127 avis)</p>
                <div style="margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: clamp(16px, 2vw, 20px); font-weight: bold; color: #3A9E3A;">5 000 FCFA</span>
                    <span style="color: #6B7280; font-size: 12px;">/heure</span>
                </div>
                <a href="/prestataires/1" style="display: block; margin-top: 10px; background-color: #3A9E3A; color: white; padding: 6px; border-radius: 6px; text-decoration: none; text-align: center; font-size: 13px;">Voir le profil →</a>
            </div>
        </div>

        <!-- Prestataire 2 -->
        <div data-aos="fade-up" data-aos-delay="100" class="card" style="padding: 0; overflow: hidden;">
            <div style="background: linear-gradient(135deg, #1B3A6B, #3A9E3A); padding: 20px; text-align: center; color: white;">
                <div style="font-size: 36px;">👩‍🔧</div>
                <h3 style="font-size: clamp(16px, 1.5vw, 18px); font-weight: bold; margin-top: 4px;">Aminata Sow</h3>
                <p style="opacity: 0.8; font-size: 13px;">Lessive & repassage</p>
                <span style="display: inline-block; background: #3A9E3A; padding: 2px 10px; border-radius: 20px; font-size: 10px;">✅ Vérifié</span>
            </div>
            <div style="padding: 12px;">
                <p style="color: #6B7280; font-size: 13px;"><span style="font-weight: bold;">📍</span> Dakar - Almadies</p>
                <p style="color: #6B7280; font-size: 13px;"><span style="font-weight: bold;">⭐</span> 4.7/5 (89 avis)</p>
                <div style="margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: clamp(16px, 2vw, 20px); font-weight: bold; color: #3A9E3A;">5 000 FCFA</span>
                    <span style="color: #6B7280; font-size: 12px;">/heure</span>
                </div>
                <a href="/prestataires/2" style="display: block; margin-top: 10px; background-color: #3A9E3A; color: white; padding: 6px; border-radius: 6px; text-decoration: none; text-align: center; font-size: 13px;">Voir le profil →</a>
            </div>
        </div>

        <!-- Prestataire 3 -->
        <div data-aos="fade-up" data-aos-delay="200" class="card" style="padding: 0; overflow: hidden;">
            <div style="background: linear-gradient(135deg, #1B3A6B, #3A9E3A); padding: 20px; text-align: center; color: white;">
                <div style="font-size: 36px;">👩‍🍼</div>
                <h3 style="font-size: clamp(16px, 1.5vw, 18px); font-weight: bold; margin-top: 4px;">Kadiatou Barry</h3>
                <p style="opacity: 0.8; font-size: 13px;">Baby-sitting</p>
                <span style="display: inline-block; background: #3A9E3A; padding: 2px 10px; border-radius: 20px; font-size: 10px;">✅ Vérifié</span>
            </div>
            <div style="padding: 12px;">
                <p style="color: #6B7280; font-size: 13px;"><span style="font-weight: bold;">📍</span> Dakar - Médina</p>
                <p style="color: #6B7280; font-size: 13px;"><span style="font-weight: bold;">⭐</span> 4.8/5 (54 avis)</p>
                <div style="margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: clamp(16px, 2vw, 20px); font-weight: bold; color: #3A9E3A;">3 000 FCFA</span>
                    <span style="color: #6B7280; font-size: 12px;">/heure</span>
                </div>
                <a href="/prestataires/3" style="display: block; margin-top: 10px; background-color: #3A9E3A; color: white; padding: 6px; border-radius: 6px; text-decoration: none; text-align: center; font-size: 13px;">Voir le profil →</a>
            </div>
        </div>

    </div>
</div>
@endsection