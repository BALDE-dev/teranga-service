@extends('layouts.app')

@section('title', 'Dashboard Admin - Teranga Service')

@section('content')
<div style="padding: 20px 12px; max-width: 1200px; margin: 0 auto;">
    
    <!-- En-tête -->
    <div data-aos="fade-down">
        <h1 style="font-size: clamp(22px, 4vw, 32px); font-weight: bold; color: #1B3A6B; margin-bottom: 4px;">👋 Administration</h1>
        <p style="color: #6B7280; font-size: clamp(13px, 1.2vw, 16px); margin-bottom: 16px;">Gérez votre plateforme Teranga Service</p>
    </div>

    <!-- Statistiques - Responsive -->
    <div data-aos="fade-up" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px; margin-bottom: 20px;">
        <div class="card" style="text-align: center; padding: 12px;">
            <div style="font-size: clamp(24px, 3vw, 32px);">👥</div>
            <h3 style="font-size: clamp(18px, 2vw, 24px); font-weight: bold; color: #1B3A6B;">156</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Utilisateurs</p>
        </div>
        <div class="card" style="text-align: center; padding: 12px;">
            <div style="font-size: clamp(24px, 3vw, 32px);">✅</div>
            <h3 style="font-size: clamp(18px, 2vw, 24px); font-weight: bold; color: #3A9E3A;">42</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Prestataires actifs</p>
        </div>
        <div class="card" style="text-align: center; padding: 12px; background: #FEF3C7;">
            <div style="font-size: clamp(24px, 3vw, 32px);">⏳</div>
            <h3 style="font-size: clamp(18px, 2vw, 24px); font-weight: bold; color: #F59E0B;">8</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">En attente</p>
        </div>
        <div class="card" style="text-align: center; padding: 12px;">
            <div style="font-size: clamp(24px, 3vw, 32px);">📋</div>
            <h3 style="font-size: clamp(18px, 2vw, 24px); font-weight: bold; color: #1B3A6B;">234</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Prestations</p>
        </div>
        <div class="card" style="text-align: center; padding: 12px;">
            <div style="font-size: clamp(24px, 3vw, 32px);">💰</div>
            <h3 style="font-size: clamp(18px, 2vw, 24px); font-weight: bold; color: #3A9E3A;">1 250 000</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Chiffre d'affaires</p>
        </div>
    </div>

    <!-- Prestataires en attente - Responsive -->
    <div data-aos="fade-up" class="card" style="padding: 14px; margin-bottom: 20px; border-top: 4px solid #3A9E3A;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 12px;">
            <h2 style="font-size: clamp(16px, 2vw, 22px); font-weight: bold; color: #1B3A6B;">📋 Prestataires en attente</h2>
            <span style="background: #F59E0B; color: white; padding: 2px 10px; border-radius: 20px; font-size: clamp(11px, 1vw, 13px);">8 nouveaux</span>
        </div>
        
        <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
            <table style="width: 100%; border-collapse: collapse; font-size: clamp(12px, 1vw, 14px); min-width: 500px;">
                <thead>
                    <tr style="background: #F3F4F6; text-align: left;">
                        <th style="padding: 8px 10px;">Nom</th>
                        <th style="padding: 8px 10px;">Service</th>
                        <th style="padding: 8px 10px;">Date</th>
                        <th style="padding: 8px 10px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid #E5E7EB;">
                        <td style="padding: 8px 10px;">Oumar Diop</td>
                        <td style="padding: 8px 10px;">🌿 Jardinage</td>
                        <td style="padding: 8px 10px; color: #6B7280;">12/06/2026</td>
                        <td style="padding: 8px 10px;">
                            <button style="background: #3A9E3A; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 11px;">✅</button>
                            <button style="background: #EF4444; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 11px;">❌</button>
                        </td>
                    </tr>
                    <tr style="border-bottom: 1px solid #E5E7EB;">
                        <td style="padding: 8px 10px;">Fatou Gueye</td>
                        <td style="padding: 8px 10px;">🍳 Cuisine</td>
                        <td style="padding: 8px 10px; color: #6B7280;">11/06/2026</td>
                        <td style="padding: 8px 10px;">
                            <button style="background: #3A9E3A; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 11px;">✅</button>
                            <button style="background: #EF4444; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 11px;">❌</button>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 10px;">Moussa Ndiaye</td>
                        <td style="padding: 8px 10px;">⚡ Électricité</td>
                        <td style="padding: 8px 10px; color: #6B7280;">10/06/2026</td>
                        <td style="padding: 8px 10px;">
                            <button style="background: #3A9E3A; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 11px;">✅</button>
                            <button style="background: #EF4444; color: white; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 11px;">❌</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Transactions et Litiges - Responsive -->
    <div data-aos="fade-up" style="display: grid; grid-template-columns: 1fr; gap: 16px;">
        <!-- Transactions -->
        <div class="card" style="padding: 14px; border-top: 4px solid #3A9E3A;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 12px;">
                <h2 style="font-size: clamp(16px, 2vw, 22px); font-weight: bold; color: #1B3A6B;">💰 Dernières transactions</h2>
                <a href="#" style="color: #3A9E3A; text-decoration: none; font-size: clamp(12px, 1vw, 14px);">Voir tout →</a>
            </div>
            <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table style="width: 100%; border-collapse: collapse; font-size: clamp(12px, 1vw, 14px); min-width: 400px;">
                    <thead>
                        <tr style="background: #F3F4F6; text-align: left;">
                            <th style="padding: 6px 8px;">Client</th>
                            <th style="padding: 6px 8px;">Prestataire</th>
                            <th style="padding: 6px 8px;">Montant</th>
                            <th style="padding: 6px 8px;">Commission</th>
                            <th style="padding: 6px 8px;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #E5E7EB;">
                            <td style="padding: 6px 8px;">Fatou N.</td>
                            <td style="padding: 6px 8px;">Modou Fall</td>
                            <td style="padding: 6px 8px; color: #3A9E3A; font-weight: bold;">5 000</td>
                            <td style="padding: 6px 8px; color: #6B7280;">400</td>
                            <td style="padding: 6px 8px; color: #6B7280;">15/06</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #E5E7EB;">
                            <td style="padding: 6px 8px;">Mamadou D.</td>
                            <td style="padding: 6px 8px;">Aïssa D.</td>
                            <td style="padding: 6px 8px; color: #3A9E3A; font-weight: bold;">5 500</td>
                            <td style="padding: 6px 8px; color: #6B7280;">440</td>
                            <td style="padding: 6px 8px; color: #6B7280;">14/06</td>
                        </tr>
                        <tr>
                            <td style="padding: 6px 8px;">Aïcha S.</td>
                            <td style="padding: 6px 8px;">Fatou D.</td>
                            <td style="padding: 6px 8px; color: #3A9E3A; font-weight: bold;">3 500</td>
                            <td style="padding: 6px 8px; color: #6B7280;">280</td>
                            <td style="padding: 6px 8px; color: #6B7280;">13/06</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Litiges + Actions rapides -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <!-- Litiges -->
            <div class="card" style="padding: 14px; border-top: 4px solid #3A9E3A;">
                <h2 style="font-size: clamp(14px, 1.5vw, 18px); font-weight: bold; color: #1B3A6B; margin-bottom: 10px;">⚖️ Litiges</h2>
                <div style="background: #FEF2F2; padding: 10px; border-radius: 8px; margin-bottom: 6px;">
                    <p style="font-weight: bold; font-size: clamp(13px, 1vw, 14px); color: #1B3A6B;">#TS-2026-012</p>
                    <p style="font-size: clamp(11px, 1vw, 13px); color: #6B7280;">Mamadou D. vs Oumar K.</p>
                    <span style="background: #EF4444; color: white; padding: 2px 8px; border-radius: 20px; font-size: 10px;">En attente</span>
                </div>
                <div style="background: #FEF2F2; padding: 10px; border-radius: 8px;">
                    <p style="font-weight: bold; font-size: clamp(13px, 1vw, 14px); color: #1B3A6B;">#TS-2026-008</p>
                    <p style="font-size: clamp(11px, 1vw, 13px); color: #6B7280;">Fatou N. vs Aïssa D.</p>
                    <span style="background: #F59E0B; color: white; padding: 2px 8px; border-radius: 20px; font-size: 10px;">En cours</span>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="card" style="padding: 14px; border-top: 4px solid #3A9E3A;">
                <h2 style="font-size: clamp(14px, 1.5vw, 18px); font-weight: bold; color: #1B3A6B; margin-bottom: 10px;">⚙️ Actions</h2>
                <a href="#" style="display: block; background: #1B3A6B; color: white; padding: 8px; border-radius: 6px; text-decoration: none; text-align: center; margin-bottom: 6px; font-size: clamp(12px, 1vw, 14px);">📊 Rapports</a>
                <a href="#" style="display: block; background: #3A9E3A; color: white; padding: 8px; border-radius: 6px; text-decoration: none; text-align: center; margin-bottom: 6px; font-size: clamp(12px, 1vw, 14px);">📧 Notifications</a>
                <a href="#" style="display: block; background: #F59E0B; color: white; padding: 8px; border-radius: 6px; text-decoration: none; text-align: center; font-size: clamp(12px, 1vw, 14px);">🏷️ Catégories</a>
            </div>
        </div>
    </div>
</div>
@endsection