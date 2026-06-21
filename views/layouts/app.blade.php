<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teranga Service - @yield('title', 'Votre maison, nos solutions')</title>
    
    <!-- ⭐ FAVICON ⭐ -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    <!-- ⭐ CHART.JS ⭐ -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- SEO -->
    <meta name="description" content="Teranga Service - Plateforme de mise en relation entre particuliers et prestataires de services à domicile au Sénégal. Ménage, plomberie, jardinage, garde d'enfants et plus.">
    <meta name="keywords" content="services à domicile, prestataires, ménage, plomberie, jardinage, garde d'enfants, Sénégal, Dakar">
    <meta name="author" content="Teranga Service">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Teranga Service - Votre maison, nos solutions">
    <meta property="og:description" content="Trouvez des prestataires de services à domicile vérifiés au Sénégal.">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Teranga Service - Votre maison, nos solutions">
    <meta name="twitter:description" content="Trouvez des prestataires de services à domicile vérifiés au Sénégal.">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        .btn-primary { background-color: #3A9E3A; color: white; padding: 12px 24px; border-radius: 8px; font-weight: 600; transition: 0.2s; border: none; cursor: pointer; }
        .btn-primary:hover { opacity: 0.9; }
        .btn-secondary { background-color: #1B3A6B; color: white; padding: 12px 24px; border-radius: 8px; font-weight: 600; transition: 0.2s; border: none; cursor: pointer; }
        .btn-secondary:hover { opacity: 0.9; }
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 24px; transition: 0.2s; }
        .card:hover { box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-green { background: #F0FDF4; color: #3A9E3A; }
        .badge-orange { background: #FEF3C7; color: #F59E0B; }
        .badge-red { background: #FEF2F2; color: #EF4444; }
        .badge-blue { background: #EFF6FF; color: #3B82F6; }
        
        /* Skeleton loading */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: 8px;
        }
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* ===== RESPONSIVE ===== */

/* Mobile (max-width: 480px) */
@media (max-width: 480px) {
    h1 { font-size: 24px !important; }
    h2 { font-size: 20px !important; }
    h3 { font-size: 16px !important; }
    p { font-size: 13px !important; }
    .card { padding: 16px !important; }
    .btn-primary { padding: 8px 16px !important; font-size: 13px !important; }
    .btn-secondary { padding: 8px 16px !important; font-size: 13px !important; }
}

/* Tablet (481px - 768px) */
@media (min-width: 481px) and (max-width: 768px) {
    h1 { font-size: 32px !important; }
    h2 { font-size: 24px !important; }
    h3 { font-size: 18px !important; }
}

/* Desktop (769px+) */
@media (min-width: 769px) {
    /* Pas de modifications spécifiques */
}

/* Petits écrans - Padding réduit */
@media (max-width: 640px) {
    .container { padding-left: 12px !important; padding-right: 12px !important; }
    .grid-cols-3 { grid-template-columns: 1fr !important; }
    .grid-cols-2 { grid-template-columns: 1fr !important; }
    .flex-wrap { flex-direction: column !important; align-items: stretch !important; }
    .gap-4 { gap: 8px !important; }
    .gap-6 { gap: 12px !important; }
}

/* Tableaux responsive */
@media (max-width: 640px) {
    table { font-size: 12px !important; }
    th { padding: 6px 8px !important; }
    td { padding: 6px 8px !important; }
}

/* Menu mobile */
@media (max-width: 767px) {
    .desktop-menu { display: none !important; }
    .mobile-menu-btn { display: block !important; }
}
@media (min-width: 768px) {
    .desktop-menu { display: flex !important; }
    .mobile-menu-btn { display: none !important; }
}
.bg-gris-clair {
    background-color: #F7F7F7;
}
    </style>
</head>
<body>

    @include('components.header')

    <main style="min-height: 80vh;">
        @yield('content')
    </main>

    @include('components.footer')

    <!-- Assistant IA (CHATBOT) -->
    @include('components.chatbot')

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'ease-in-out'
        });
    </script>
</body>
</html>