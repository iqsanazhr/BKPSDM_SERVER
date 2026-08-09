<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Chat Konsultasi {{ $konsultasi->kode_tiket }} - BKPSDM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @livewireStyles
    <style> 
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .chat-bg {
            background-color: #0b141a;
            background-image: radial-gradient(#1f2c34 1px, transparent 1px);
            background-size: 16px 16px;
        }
    </style>
</head>
<body class="h-full text-slate-800 flex flex-col justify-between overflow-x-hidden">

    <main class="flex-1 flex flex-col h-full max-w-7xl mx-auto w-full px-2 sm:px-4 py-3 sm:py-6">
        @livewire('asn-chat-room', ['kodeTiket' => $konsultasi->kode_tiket])
    </main>

    <footer class="bg-white/80 backdrop-blur border-t border-slate-200 py-3 text-center text-xs text-slate-500 font-medium">
        &copy; 2026 BKPSDM Kabupaten Banjarnegara — Portal Layanan Konsultasi Online ASN
    </footer>

    @livewireScripts
</body>
</html>
