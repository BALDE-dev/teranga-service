@extends('layouts.app')

@section('title', 'Profil du prestataire - Teranga Service')

@section('content')
<!-- Hero - Responsive -->
<div data-aos="fade-down" style="background: linear-gradient(135deg, #1B3A6B, #3A9E3A); color: white; padding: 30px 16px; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="font-size: clamp(48px, 8vw, 64px); margin-bottom: 4px;">👨‍🔧</div>
        <h1 style="font-size: clamp(24px, 4vw, 36px); font-weight: bold;">Mamadou Sow</h1>
        <p style="font-size: clamp(14px, 1.5vw, 18px); opacity: 0.9;">Spécialiste ménage et entretien - Plateau, Dakar</p>
        <div style="display: flex; justify-content: center; gap: 10px; margin-top: 10px; flex-wrap: wrap;">
            <span style="background: #FBBF24; color: #78350F; padding: 4px 10px; border-radius: 20px; font-size: clamp(11px, 1vw, 13px);">⭐ 4.9 (127 avis)</span>
            <span style="background: rgba(255,255,255,0.2); padding: 4px 10px; border-radius: 20px; font-size: clamp(11px, 1vw, 13px);">3 ans d'expérience</span>
            <span style="background: rgba(255,255,255,0.2); padding: 4px 10px; border-radius: 20px; font-size: clamp(11px, 1vw, 13px);">200+ prestations</span>
        </div>
        <div style="display: flex; gap: 10px; justify-content: center; margin-top: 14px; flex-wrap: wrap;">
            <a href="#" style="background: #3A9E3A; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: clamp(13px, 1.2vw, 16px);">📅 Réserver</a>
            <a href="#" style="background: rgba(255,255,255,0.2); color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: clamp(13px, 1.2vw, 16px);">💬 Contacter</a>
        </div>
    </div>
</div>

<!-- Contenu principal - Responsive -->
<div style="padding: 30px 16px; max-width: 1200px; margin: 0 auto;">
    <div style="display: grid; grid-template-columns: 1fr; gap: 24px;">
        
        <!-- Colonne gauche -->
        <div>
            <!-- Services proposés -->
            <div data-aos="fade-right" class="card" style="padding: 16px; margin-bottom: 16px; border-top: 4px solid #3A9E3A;">
                <h2 style="font-size: clamp(18px, 2vw, 22px); font-weight: bold; color: #1B3A6B; margin-bottom: 12px;">Services proposés</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div style="background: #F3F4F6; padding: 10px; border-radius: 8px;">
                        <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">🧹</span> Nettoyage complet
                        <span style="display: block; color: #3A9E3A; font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">5 000 FCFA</span>
                    </div>
                    <div style="background: #F3F4F6; padding: 10px; border-radius: 8px;">
                        <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">👕</span> Lessive & repassage
                        <span style="display: block; color: #3A9E3A; font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">3 500 FCFA</span>
                    </div>
                    <div style="background: #F3F4F6; padding: 10px; border-radius: 8px;">
                        <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">🪟</span> Vitres & surfaces
                        <span style="display: block; color: #3A9E3A; font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">4 000 FCFA</span>
                    </div>
                    <div style="background: #F3F4F6; padding: 10px; border-radius: 8px;">
                        <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">🍳</span> Cuisine légère
                        <span style="display: block; color: #3A9E3A; font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">3 000 FCFA</span>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div data-aos="fade-right" data-aos-delay="100" class="card" style="padding: 16px; margin-bottom: 16px; border-top: 4px solid #3A9E3A;">
                <h2 style="font-size: clamp(18px, 2vw, 22px); font-weight: bold; color: #1B3A6B; margin-bottom: 8px;">À propos</h2>
                <p style="color: #4B5563; line-height: 1.8; font-size: clamp(13px, 1.2vw, 16px);">
                    Professionnel du ménage avec beaucoup plus de 3 ans d'expérience, je propose des services de nettoyage complet, lessive et repassage pour particuliers à Dakar. Ponctuel, discret et minutieux.
                </p>
            </div>

            <!-- Avis clients -->
            <div data-aos="fade-right" data-aos-delay="200" class="card" style="padding: 16px; border-top: 4px solid #3A9E3A;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 10px;">
                    <h2 style="font-size: clamp(18px, 2vw, 22px); font-weight: bold; color: #1B3A6B;">Avis clients</h2>
                    <span style="color: #3A9E3A; font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">4.9/5</span>
                </div>
                <div style="border-bottom: 1px solid #E5E7EB; padding: 10px 0;">
                    <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                        <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">Coumba Fall</span>
                        <span style="color: #FBBF24; font-size: clamp(13px, 1vw, 14px);">★★★★★</span>
                    </div>
                    <p style="color: #4B5563; font-size: clamp(12px, 1vw, 14px);">"Excellent travail, très propre et ponctuel !"</p>
                    <p style="color: #9CA3AF; font-size: 11px;">Il y a 2 jours</p>
                </div>
                <div style="border-bottom: 1px solid #E5E7EB; padding: 10px 0;">
                    <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                        <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">Omar Diallo</span>
                        <span style="color: #FBBF24; font-size: clamp(13px, 1vw, 14px);">★★★★★</span>
                    </div>
                    <p style="color: #4B5563; font-size: clamp(12px, 1vw, 14px);">"Je recommande vivement, très professionnel !"</p>
                    <p style="color: #9CA3AF; font-size: 11px;">Il y a 5 jours</p>
                </div>
                <div style="padding: 10px 0;">
                    <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                        <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">Mariama Ba</span>
                        <span style="color: #FBBF24; font-size: clamp(13px, 1vw, 14px);">★★★★☆</span>
                    </div>
                    <p style="color: #4B5563; font-size: clamp(12px, 1vw, 14px);">"Bon travail, quelques petits oublis mais globalement satisfaite."</p>
                    <p style="color: #9CA3AF; font-size: 11px;">Il y a 1 semaine</p>
                </div>
            </div>
        </div>

        <!-- Colonne droite (Réservation) - Responsive -->
        <div data-aos="fade-left">
            <div class="card" style="padding: 16px; position: sticky; top: 100px; border-top: 4px solid #3A9E3A;">
                <h2 style="font-size: clamp(18px, 2vw, 22px); font-weight: bold; color: #1B3A6B; margin-bottom: 12px;">Réservez une prestation</h2>
                
                <div style="margin-bottom: 12px;">
                    <label style="display: block; color: #374151; font-size: clamp(12px, 1vw, 14px); font-weight: 600; margin-bottom: 4px;">Service</label>
                    <select style="width: 100%; padding: 8px 10px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: clamp(13px, 1vw, 14px);">
                        <option>Nettoyage complet (5 000 FCFA)</option>
                        <option>Lessive & repassage (3 500 FCFA)</option>
                        <option>Vitres & surfaces (4 000 FCFA)</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 12px;">
                    <label style="display: block; color: #374151; font-size: clamp(12px, 1vw, 14px); font-weight: 600; margin-bottom: 4px;">Date</label>
                    <input type="date" style="width: 100%; padding: 8px 10px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: clamp(13px, 1vw, 14px);">
                </div>
                
                <div style="margin-bottom: 12px;">
                    <label style="display: block; color: #374151; font-size: clamp(12px, 1vw, 14px); font-weight: 600; margin-bottom: 4px;">Heure</label>
                    <select style="width: 100%; padding: 8px 10px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: clamp(13px, 1vw, 14px);">
                        <option>08:00</option>
                        <option>09:00</option>
                        <option>10:00</option>
                        <option>11:00</option>
                        <option>14:00</option>
                        <option>15:00</option>
                        <option>16:00</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 12px;">
                    <label style="display: block; color: #374151; font-size: clamp(12px, 1vw, 14px); font-weight: 600; margin-bottom: 4px;">Durée</label>
                    <select style="width: 100%; padding: 8px 10px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: clamp(13px, 1vw, 14px);">
                        <option>2h (10 000 FCFA)</option>
                        <option>3h (15 000 FCFA)</option>
                        <option>4h (20 000 FCFA)</option>
                        <option>+ de 4h</option>
                    </select>
                </div>
                
                <div style="background: #F3F4F6; padding: 12px; border-radius: 8px; margin-bottom: 12px;">
                    <div style="display: flex; justify-content: space-between; font-size: clamp(13px, 1vw, 14px);">
                        <span>Service</span>
                        <span>5 000 FCFA x 3h</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: #6B7280; font-size: clamp(12px, 1vw, 13px);">
                        <span>Commission (8%)</span>
                        <span>1 200 FCFA</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: clamp(16px, 2vw, 20px); border-top: 2px solid #D1D5DB; padding-top: 8px; margin-top: 8px;">
                        <span>Total</span>
                        <span style="color: #3A9E3A;">16 200 FCFA</span>
                    </div>
                </div>
                
                <a href="/reservations/confirmation" style="display: block; background-color: #3A9E3A; color: white; padding: 10px; border-radius: 8px; text-decoration: none; text-align: center; font-weight: 600; font-size: clamp(14px, 1.2vw, 16px);">✅ Confirmer</a>
                
                <div style="margin-top: 10px; text-align: center;">
                    <a href="#" style="color: #3A9E3A; text-decoration: none; font-size: clamp(13px, 1vw, 14px);">💬 Contacter</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection