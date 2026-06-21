@extends('layouts.app')

@section('title', 'Dashboard Client - Teranga Service')

@section('content')
<div style="padding: 20px 12px; max-width: 1200px; margin: 0 auto;">
    <!-- En-tête -->
    <div data-aos="fade-down">
        <h1 style="font-size: clamp(20px, 4vw, 28px); font-weight: bold; color: #1B3A6B; margin-bottom: 4px;">👋 Bonjour Aminata</h1>
        <p style="color: #6B7280; font-size: clamp(13px, 1.2vw, 16px);">{{ \Carbon\Carbon::now()->locale('fr_FR')->isoFormat('dddd D MMMM YYYY') }}</p>
    </div>

    <!-- Statistiques - Responsive (1 colonne mobile, 3 desktop) -->
    <div data-aos="fade-up" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 16px; margin: 20px 0 30px;">
        <div class="card" style="text-align: center; padding: 14px;">
            <div style="font-size: clamp(20px, 3vw, 28px);">📋</div>
            <h3 style="font-size: clamp(16px, 2vw, 22px); font-weight: bold; color: #1B3A6B;">12</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Réservations</p>
        </div>
        <div class="card" style="text-align: center; padding: 14px;">
            <div style="font-size: clamp(20px, 3vw, 28px);">⏳</div>
            <h3 style="font-size: clamp(16px, 2vw, 22px); font-weight: bold; color: #F59E0B;">2</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">En attente</p>
        </div>
        <div class="card" style="text-align: center; padding: 14px; background: #F0FDF4;">
            <div style="font-size: clamp(20px, 3vw, 28px);">⭐</div>
            <h3 style="font-size: clamp(16px, 2vw, 22px); font-weight: bold; color: #3A9E3A;">4.7</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Note donnée</p>
        </div>
    </div>

    <!-- Graphique - Responsive -->
    <div data-aos="fade-up" class="card" style="padding: 14px 16px; margin-bottom: 20px; border-top: 4px solid #3A9E3A;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; flex-wrap: wrap;">
            <h3 style="font-size: clamp(13px, 1.5vw, 16px); font-weight: bold; color: #1B3A6B;">📊 Évolution des réservations</h3>
            <span style="color: #3A9E3A; font-size: clamp(11px, 1vw, 13px); font-weight: 600;">+24%</span>
        </div>
        <div style="height: clamp(100px, 15vw, 150px);">
            <canvas id="reservationsChart"></canvas>
        </div>
    </div>

    <!-- Réservations récentes - Responsive -->
    <div data-aos="fade-up" class="card" style="padding: 16px; margin-bottom: 20px; border-top: 4px solid #3A9E3A;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 12px;">
            <h2 style="font-size: clamp(16px, 2vw, 20px); font-weight: bold; color: #1B3A6B;">Réservations récentes</h2>
            <a href="#" style="color: #3A9E3A; text-decoration: none; font-size: clamp(12px, 1vw, 14px);">Voir tout →</a>
        </div>
        
        <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
            <table style="width: 100%; border-collapse: collapse; font-size: clamp(12px, 1vw, 14px); min-width: 500px;">
                <thead>
                    <tr style="background: #F3F4F6; text-align: left;">
                        <th style="padding: 8px 10px;">Prestataire</th>
                        <th style="padding: 8px 10px;">Service</th>
                        <th style="padding: 8px 10px;">Date</th>
                        <th style="padding: 8px 10px;">Statut</th>
                        <th style="padding: 8px 10px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid #E5E7EB;">
                        <td style="padding: 8px 10px;">Mamadou Sow</td>
                        <td style="padding: 8px 10px;">Ménage</td>
                        <td style="padding: 8px 10px; color: #6B7280;">Aujourd'hui</td>
                        <td style="padding: 8px 10px;"><span style="background: #F59E0B; color: white; padding: 2px 8px; border-radius: 20px; font-size: 10px;">En cours</span></td>
                        <td style="padding: 8px 10px;"><a href="#" style="color: #3A9E3A; text-decoration: none; font-size: 12px;">Voir</a></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #E5E7EB;">
                        <td style="padding: 8px 10px;">Aissatou Faye</td>
                        <td style="padding: 8px 10px;">Plomberie</td>
                        <td style="padding: 8px 10px; color: #6B7280;">Mer 10 juin</td>
                        <td style="padding: 8px 10px;"><span style="background: #3A9E3A; color: white; padding: 2px 8px; border-radius: 20px; font-size: 10px;">Confirmé</span></td>
                        <td style="padding: 8px 10px;"><a href="#" style="color: #3A9E3A; text-decoration: none; font-size: 12px;">Voir</a></td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 10px;">Oumar Diallo</td>
                        <td style="padding: 8px 10px;">Jardinage</td>
                        <td style="padding: 8px 10px; color: #6B7280;">Sam 7 juin</td>
                        <td style="padding: 8px 10px;"><span style="background: #6B7280; color: white; padding: 2px 8px; border-radius: 20px; font-size: 10px;">Terminé</span></td>
                        <td style="padding: 8px 10px;"><a href="#" style="color: #3A9E3A; text-decoration: none; font-size: 12px;">Avis</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Messages récents - Responsive -->
    <div data-aos="fade-up" class="card" style="padding: 16px; border-top: 4px solid #3A9E3A;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 12px;">
            <h2 style="font-size: clamp(16px, 2vw, 20px); font-weight: bold; color: #1B3A6B;">💬 Messages récents</h2>
            <a href="#" style="color: #3A9E3A; text-decoration: none; font-size: clamp(12px, 1vw, 14px);">Voir tout →</a>
        </div>
        <div style="border-bottom: 1px solid #E5E7EB; padding: 8px 0;">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">Mamadou Sow</span>
                <span style="color: #9CA3AF; font-size: 11px;">Il y a 5 min</span>
            </div>
            <p style="color: #6B7280; font-size: clamp(12px, 1vw, 14px);">"Je serai là à 10h pile."</p>
        </div>
        <div style="border-bottom: 1px solid #E5E7EB; padding: 8px 0;">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">Aissatou Faye</span>
                <span style="color: #9CA3AF; font-size: 11px;">Hier</span>
            </div>
            <p style="color: #6B7280; font-size: clamp(12px, 1vw, 14px);">"Merci pour la confirmation !"</p>
        </div>
        <div style="padding: 8px 0;">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">Oumar Diallo</span>
                <span style="color: #9CA3AF; font-size: 11px;">Il y a 3 jours</span>
            </div>
            <p style="color: #6B7280; font-size: clamp(12px, 1vw, 14px);">"Disponible pour le jardinage ?"</p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('reservationsChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                    datasets: [{
                        label: 'Réservations',
                        data: [5, 8, 12, 15, 20, 24],
                        borderColor: '#3A9E3A',
                        backgroundColor: 'rgba(58, 158, 58, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#3A9E3A',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1,
                        pointRadius: 3,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { display: true, color: 'rgba(0,0,0,0.05)' }, ticks: { font: { size: 9 } } },
                        x: { grid: { display: false }, ticks: { font: { size: 9 } } }
                    }
                }
            });
        }
    });
</script>
@endsection