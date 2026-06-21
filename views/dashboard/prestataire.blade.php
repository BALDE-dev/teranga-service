@extends('layouts.app')

@section('title', 'Dashboard Prestataire - Teranga Service')

@section('content')
<div style="padding: 20px 12px; max-width: 1200px; margin: 0 auto;">
    <!-- En-tête -->
    <div data-aos="fade-down" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
        <div>
            <h1 style="font-size: clamp(20px, 4vw, 28px); font-weight: bold; color: #1B3A6B;">👋 Bonjour Mamadou</h1>
            <p style="color: #6B7280; font-size: clamp(13px, 1.2vw, 16px);">Prestataire vérifié ✅</p>
        </div>
        <div style="text-align: right;">
            <p style="color: #3A9E3A; font-weight: bold; font-size: clamp(18px, 3vw, 24px);">127 500 FCFA</p>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Revenus ce mois</p>
        </div>
    </div>

    <!-- Statistiques -->
    <div data-aos="fade-up" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 16px; margin: 20px 0 30px;">
        <div class="card" style="text-align: center; padding: 14px;">
            <div style="font-size: clamp(20px, 3vw, 28px);">📋</div>
            <h3 style="font-size: clamp(16px, 2vw, 22px); font-weight: bold; color: #1B3A6B;">24</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Prestations</p>
        </div>
        <div class="card" style="text-align: center; padding: 14px; background: #FEF3C7;">
            <div style="font-size: clamp(20px, 3vw, 28px);">⏳</div>
            <h3 style="font-size: clamp(16px, 2vw, 22px); font-weight: bold; color: #F59E0B;">3</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">En attente</p>
        </div>
        <div class="card" style="text-align: center; padding: 14px; background: #F0FDF4;">
            <div style="font-size: clamp(20px, 3vw, 28px);">⭐</div>
            <h3 style="font-size: clamp(16px, 2vw, 22px); font-weight: bold; color: #3A9E3A;">4.9/5</h3>
            <p style="color: #6B7280; font-size: clamp(11px, 1vw, 13px);">Note globale</p>
        </div>
    </div>

    <!-- Graphique -->
    <div data-aos="fade-up" class="card" style="padding: 14px 16px; margin-bottom: 20px; border-top: 4px solid #3A9E3A;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; flex-wrap: wrap;">
            <h3 style="font-size: clamp(13px, 1.5vw, 16px); font-weight: bold; color: #1B3A6B;">📊 Évolution des prestations</h3>
            <span style="color: #3A9E3A; font-size: clamp(11px, 1vw, 13px); font-weight: 600;">+18%</span>
        </div>
        <div style="height: clamp(100px, 15vw, 150px);">
            <canvas id="prestationsChart"></canvas>
        </div>
    </div>

    <!-- Demandes en attente -->
    <div data-aos="fade-up" class="card" style="padding: 16px; margin-bottom: 20px; border-top: 4px solid #3A9E3A;">
        <h2 style="font-size: clamp(16px, 2vw, 20px); font-weight: bold; color: #1B3A6B; margin-bottom: 12px;">📋 Demandes à traiter</h2>
        
        <div style="border-bottom: 1px solid #E5E7EB; padding: 12px 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                <div>
                    <p style="font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">Coumba Fall</p>
                    <p style="color: #6B7280; font-size: clamp(12px, 1vw, 14px);">Ménage complet • Jeu 5 juin • 09h00</p>
                    <p style="color: #3A9E3A; font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">15 000 FCFA</p>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <button onclick="handleAccept(1)" style="background: #3A9E3A; color: white; border: none; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: clamp(12px, 1vw, 14px);">✅ Accepter</button>
                    <button onclick="handleReject(1)" style="background: #EF4444; color: white; border: none; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: clamp(12px, 1vw, 14px);">❌ Refuser</button>
                </div>
            </div>
        </div>
        
        <div style="border-bottom: 1px solid #E5E7EB; padding: 12px 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                <div>
                    <p style="font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">Mariama Ba</p>
                    <p style="color: #6B7280; font-size: clamp(12px, 1vw, 14px);">Ménage + lessive • Ven 6 juin • 14h00</p>
                    <p style="color: #3A9E3A; font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">12 000 FCFA</p>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <button onclick="handleAccept(2)" style="background: #3A9E3A; color: white; border: none; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: clamp(12px, 1vw, 14px);">✅ Accepter</button>
                    <button onclick="handleReject(2)" style="background: #EF4444; color: white; border: none; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: clamp(12px, 1vw, 14px);">❌ Refuser</button>
                </div>
            </div>
        </div>
        
        <div style="padding: 12px 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                <div>
                    <p style="font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">Omar Tounkara</p>
                    <p style="color: #6B7280; font-size: clamp(12px, 1vw, 14px);">Nettoyage bureau • Lun 9 juin • 08h00</p>
                    <p style="color: #3A9E3A; font-weight: bold; font-size: clamp(14px, 1.2vw, 16px);">20 000 FCFA</p>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <button onclick="handleAccept(3)" style="background: #3A9E3A; color: white; border: none; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: clamp(12px, 1vw, 14px);">✅ Accepter</button>
                    <button onclick="handleReject(3)" style="background: #EF4444; color: white; border: none; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: clamp(12px, 1vw, 14px);">❌ Refuser</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Derniers avis -->
    <div data-aos="fade-up" class="card" style="padding: 16px; border-top: 4px solid #3A9E3A;">
        <h2 style="font-size: clamp(16px, 2vw, 20px); font-weight: bold; color: #1B3A6B; margin-bottom: 12px;">⭐ Derniers avis reçus</h2>
        <div style="border-bottom: 1px solid #E5E7EB; padding: 8px 0;">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">Coumba Fall</span>
                <span style="color: #FBBF24; font-size: clamp(13px, 1vw, 14px);">★★★★★</span>
            </div>
            <p style="color: #4B5563; font-size: clamp(12px, 1vw, 14px);">"Excellent, très professionnel !"</p>
            <p style="color: #9CA3AF; font-size: 11px;">Il y a 1 jour</p>
        </div>
        <div style="border-bottom: 1px solid #E5E7EB; padding: 8px 0;">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">Omar Diallo</span>
                <span style="color: #FBBF24; font-size: clamp(13px, 1vw, 14px);">★★★★★</span>
            </div>
            <p style="color: #4B5563; font-size: clamp(12px, 1vw, 14px);">"Très bon travail, je recommande !"</p>
            <p style="color: #9CA3AF; font-size: 11px;">Il y a 3 jours</p>
        </div>
        <div style="padding: 8px 0;">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                <span style="font-weight: bold; font-size: clamp(13px, 1vw, 14px);">Mariama Ba</span>
                <span style="color: #FBBF24; font-size: clamp(13px, 1vw, 14px);">★★★★☆</span>
            </div>
            <p style="color: #4B5563; font-size: clamp(12px, 1vw, 14px);">"Bien mais en léger retard."</p>
            <p style="color: #9CA3AF; font-size: 11px;">Il y a 5 jours</p>
        </div>
    </div>
</div>

<script>
    function handleAccept(id) {
        alert('✅ Demande #' + id + ' acceptée !');
    }
    function handleReject(id) {
        if (confirm('❌ Êtes-vous sûr de vouloir refuser cette demande ?')) {
            alert('❌ Demande #' + id + ' refusée.');
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('prestationsChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4'],
                    datasets: [{
                        label: 'Prestations',
                        data: [20, 30, 35, 42],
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