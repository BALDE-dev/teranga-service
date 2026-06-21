@extends('layouts.app')

@section('title', 'Tarifs - Teranga Service')

@section('content')
<!-- Hero - Responsive -->
<div data-aos="fade-down" style="background: linear-gradient(135deg, #1B3A6B, #1B3A6B 90%); color: white; padding: 40px 16px; text-align: center;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h1 style="font-size: clamp(28px, 6vw, 48px); font-weight: bold; margin-bottom: 8px;">Nos tarifs</h1>
        <p style="font-size: clamp(14px, 2vw, 20px); color: #D1D5DB;">Des prix transparents et compétitifs</p>
    </div>
</div>

<!-- Tableau des tarifs - Responsive -->
<div style="padding: 40px 16px;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <div style="background: white; border-radius: 12px; overflow-x: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-top: 4px solid #3A9E3A; -webkit-overflow-scrolling: touch;">
            <table style="width: 100%; border-collapse: collapse; min-width: 400px; font-size: clamp(13px, 1.2vw, 16px);">
                <thead>
                    <tr style="background: #1B3A6B; color: white;">
                        <th style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); text-align: left;">Service</th>
                        <th style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); text-align: center;">À partir de</th>
                        <th style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); text-align: center;">Unité</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid #E5E7EB;">
                        <td style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); font-weight: bold; color: #1B3A6B;">🧹 Ménage &amp; Repassage</td>
                        <td style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); text-align: center; color: #3A9E3A; font-weight: bold;">5 000 FCFA</td>
                        <td style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); text-align: center; color: #6B7280;">Intervention</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #E5E7EB;">
                        <td style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); font-weight: bold; color: #1B3A6B;">🍳 Cuisine à domicile</td>
                        <td style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); text-align: center; color: #3A9E3A; font-weight: bold;">5 000 FCFA</td>
                        <td style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); text-align: center; color: #6B7280;">Repas</td>
                    </tr>
                    <tr>
                        <td style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); font-weight: bold; color: #1B3A6B;">❄️ Froid &amp; Climatisation</td>
                        <td style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); text-align: center; color: #3A9E3A; font-weight: bold;">3 000 FCFA</td>
                        <td style="padding: clamp(10px, 1.5vw, 16px) clamp(12px, 2vw, 20px); text-align: center; color: #6B7280;">Intervention</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p style="text-align: center; color: #6B7280; margin-top: 12px; font-size: clamp(12px, 1.2vw, 14px); font-style: italic;">Tarifs indicatifs. Devis personnalisé sur demande.</p>

        <!-- CTA -->
        <div style="text-align: center; margin-top: 24px;">
            <a href="/reservations/formulaire" style="background: #3A9E3A; color: white; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: clamp(14px, 1.5vw, 16px); display: inline-block;">Réserver un service</a>
        </div>
    </div>
</div>
@endsection
