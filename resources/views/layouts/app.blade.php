<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal de Dados')</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌤️</text></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-200">

    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 space-y-6 border-r border-slate-200/70 bg-gradient-to-b from-white to-slate-50/80 p-6 text-slate-800 md:block dark:border-slate-800 dark:from-slate-900 dark:to-slate-950 dark:text-slate-200">
            <h1 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-white">
                🌐 Portal de Dados
            </h1>

            <nav class="space-y-2">
                <a
                    href="{{ route('weather.search') }}"
                    class="flex items-center space-x-3 rounded-xl bg-sky-50 p-3 font-medium text-sky-900 shadow-sm ring-1 ring-sky-100 transition hover:bg-sky-100 dark:bg-slate-800 dark:text-sky-300 dark:ring-slate-700 dark:hover:bg-slate-700"
                >
                    <span>🌤️</span>
                    <span>Clima</span>
                </a>
            </nav>
        </aside>

        <main class="flex-1 space-y-6 overflow-x-hidden p-6 md:p-8">

            <div class="flex items-center justify-between rounded-2xl bg-gradient-to-r from-sky-50 via-white to-emerald-50 p-4 text-slate-800 shadow-sm ring-1 ring-slate-900/[0.06] dark:from-slate-900 dark:via-slate-900 dark:to-emerald-950/30 dark:text-slate-200 dark:ring-white/[0.08]">
                <div class="flex items-center space-x-3">
                    <span class="text-3xl">🌩️</span>

                    <h2 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                        Clima
                    </h2>
                </div>
                
                <div class="hidden items-center space-x-6 text-sm font-medium text-slate-500 lg:flex dark:text-slate-400">
                    <span class="cursor-pointer border-b-2 border-sky-500 pb-1 font-semibold text-sky-700 dark:text-sky-400">
                        Visão Geral
                    </span>

                    <span class="cursor-pointer transition hover:text-slate-900 dark:hover:text-white">
                        Mapa
                    </span>

                    <span class="cursor-pointer transition hover:text-slate-900 dark:hover:text-white">
                        Dados
                    </span>

                    <span class="cursor-pointer transition hover:text-slate-900 dark:hover:text-white">
                        Gráficos
                    </span>

                    <span class="cursor-pointer transition hover:text-slate-900 dark:hover:text-white">
                        Relatórios
                    </span>
                </div>
            </div>

            @yield('content')

        </main>
    </div>

    <script>
        if (localStorage.getItem('bahia-hub-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }

        window.addEventListener('message', (event) => {
            const allowed = ['https://bahia-hub.vercel.app', 'http://localhost:5173'];
            if (!allowed.includes(event.origin)) return;

            if (event.data?.type === 'bahia-hub:theme') {
                const isDark = event.data.theme === 'dark';
                document.documentElement.classList.toggle('dark', isDark);
                localStorage.setItem('bahia-hub-theme', isDark ? 'dark' : 'light');
            }
        });
    </script>

</body>
</html>