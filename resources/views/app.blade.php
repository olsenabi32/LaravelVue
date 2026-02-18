<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academia Laravel + Vue</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/js/app.js')
</head>
<body class="bg-[#1e293b] min-h-screen font-sans antialiased text-slate-200">

    <header class="bg-[#0f172a] shadow-2xl py-8 mb-10 border-b border-slate-700">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500 tracking-tighter">
                    ACADEMIA FULL-STACK
                </h1>
                <p class="text-slate-400 font-medium mt-1 uppercase text-xs tracking-widest">Laravel + Vue Práctica Final</p>
            </div>
            <div class="hidden md:block text-right text-slate-500 text-sm">
                Versión 2.0 <br> 2026
            </div>
        </div>
    </header>

    <main id="app" class="container mx-auto px-4 pb-20 space-y-16">
        <courses-component></courses-component>
        <students-component></students-component>
    </main>

    <footer class="text-center py-10 text-slate-500 text-xs uppercase tracking-widest border-t border-slate-800">
        &copy; 2026 - Proyecto de Gestión Académica Avanzada
    </footer>

</body>
</html>