@extends('layouts.app')

@section('title', 'Témoignages - Teranga Service')

@section('content')
<!-- Hero -->
<div data-aos="fade-down" style="background: linear-gradient(135deg, #1B3A6B, #1B3A6B 90%); color: white; padding: 60px 20px; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="font-size: 48px; font-weight: bold; margin-bottom: 16px;">⭐ Témoignages clients</h1>
        <p style="font-size: 20px; color: #D1D5DB;">Ils nous font confiance et partagent leur expérience</p>
    </div>
</div>

<!-- Liste des témoignages -->
<div style="padding: 60px 20px; max-width: 1000px; margin: 0 auto;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        
        <!-- Témoignage 1 -->
        <div data-aos="fade-up" class="card" style="padding: 24px; border-top: 4px solid #3A9E3A;">
            <div style="color: #FBBF24; font-size: 20px;">★★★★★</div>
            <p style="margin: 16px 0; color: #4B5563; font-style: italic;">"J'ai fait appel à Teranga Service pour le ménage à domicile. Le personnel est ponctuel, discret et le travail est impeccable. Je recommande !"</p>
            <div style="display: flex; justify-content: space-between;">
                <p style="font-weight: 600;">— Aissatou Diallo</p>
                <p style="color: #9CA3AF; font-size: 13px;">Cliente depuis 6 mois</p>
            </div>
        </div>

        <!-- Témoignage 2 -->
        <div data-aos="fade-up" data-aos-delay="100" class="card" style="padding: 24px; border-top: 4px solid #3A9E3A;">
            <div style="color: #FBBF24; font-size: 20px;">★★★★★</div>
            <p style="margin: 16px 0; color: #4B5563; font-style: italic;">"Excellente expérience avec la cuisine à domicile. Les repas sont délicieux et préparés avec soin. Un vrai gain de temps !"</p>
            <div style="display: flex; justify-content: space-between;">
                <p style="font-weight: 600;">— Fatou Mbaye</p>
                <p style="color: #9CA3AF; font-size: 13px;">Cliente depuis 3 mois</p>
            </div>
        </div>

        <!-- Témoignage 3 -->
        <div data-aos="fade-up" data-aos-delay="200" class="card" style="padding: 24px; border-top: 4px solid #3A9E3A;">
            <div style="color: #FBBF24; font-size: 20px;">★★★★★</div>
            <p style="margin: 16px 0; color: #4B5563; font-style: italic;">"Service rapide et professionnel. Le plombier est arrivé à l'heure et a résolu le problème en 30 minutes. Je recommande vivement !"</p>
            <div style="display: flex; justify-content: space-between;">
                <p style="font-weight: 600;">— Mamadou Fall</p>
                <p style="color: #9CA3AF; font-size: 13px;">Client depuis 1 mois</p>
            </div>
        </div>

        <!-- Témoignage 4 -->
        <div data-aos="fade-up" data-aos-delay="300" class="card" style="padding: 24px; border-top: 4px solid #3A9E3A;">
            <div style="color: #FBBF24; font-size: 20px;">★★★★☆</div>
            <p style="margin: 16px 0; color: #4B5563; font-style: italic;">"Très bonne prestation, le jardinier a fait un excellent travail. Juste un petit retard mais il s'est excusé."</p>
            <div style="display: flex; justify-content: space-between;">
                <p style="font-weight: 600;">— Oumar Diop</p>
                <p style="color: #9CA3AF; font-size: 13px;">Client depuis 2 mois</p>
            </div>
        </div>

        <!-- Témoignage 5 -->
        <div data-aos="fade-up" data-aos-delay="400" class="card" style="padding: 24px; border-top: 4px solid #3A9E3A;">
            <div style="color: #FBBF24; font-size: 20px;">★★★★★</div>
            <p style="margin: 16px 0; color: #4B5563; font-style: italic;">"Je suis ravie de la prestation de la femme de ménage. Ponctuelle, efficace et très sympathique. Je recommande Teranga Service !"</p>
            <div style="display: flex; justify-content: space-between;">
                <p style="font-weight: 600;">— Mariama Ba</p>
                <p style="color: #9CA3AF; font-size: 13px;">Cliente depuis 1 mois</p>
            </div>
        </div>

        <!-- Témoignage 6 -->
        <div data-aos="fade-up" data-aos-delay="500" class="card" style="padding: 24px; border-top: 4px solid #3A9E3A;">
            <div style="color: #FBBF24; font-size: 20px;">★★★★★</div>
            <p style="margin: 16px 0; color: #4B5563; font-style: italic;">"Excellent service ! Le plombier a résolu mon problème de fuite en moins d'une heure. Prix correct et travail de qualité."</p>
            <div style="display: flex; justify-content: space-between;">
                <p style="font-weight: 600;">— Coumba Fall</p>
                <p style="color: #9CA3AF; font-size: 13px;">Cliente depuis 4 mois</p>
            </div>
        </div>

    </div>
</div>
@endsection