@extends('layouts.app')

@section('title', 'Previsão do Tempo - Portal de Dados')

@section('content')
    <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl shadow-sm border border-slate-200/70 dark:border-slate-800 transition-colors">
        <form action="{{ route('weather.search') }}" method="POST" class="space-y-4">
            @csrf
            <div class="flex gap-2">
                <input
                    type="text"
                    name="city"
                    placeholder="Digite o nome da cidade (ex: Guanambi, Salvador...)"
                    class="flex-1 px-4 py-2 border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-sky-400 text-slate-700 text-sm placeholder:text-slate-500 dark:bg-slate-950 dark:border-slate-700 dark:text-slate-200 dark:focus:ring-sky-500 transition-colors"
                    required
                >
                <button
                    type="submit"
                    class="shrink-0 px-4 py-2 bg-gradient-to-r from-sky-600 to-emerald-600 hover:from-sky-700 hover:to-emerald-700 text-white font-semibold rounded-xl text-sm transition duration-200 shadow-sm"
                >
                    Buscar
                </button>
            </div>
        </form>

        @if($errors->any())
            <div class="mt-4 p-3 bg-red-50 text-red-700 rounded-lg text-sm text-center dark:bg-red-950/40 dark:text-red-300">
                {{ $errors->first() }}
            </div>
        @endif
    </div>

    @if(isset($weather))
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-slate-200/70 dark:border-slate-800 transition-colors">
                <span class="text-slate-500 text-sm font-medium dark:text-slate-400">Temperatura atual</span>
                <h2 class="text-3xl font-semibold tracking-tight text-slate-900 mt-1 dark:text-slate-100">{{ $weather['current']['temperature'] }}°C</h2>
                <p class="text-sm text-sky-600 font-semibold mt-1 dark:text-sky-400">{{ $weather['city'] }}</p>
            </div>

            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-slate-200/70 dark:border-slate-800 transition-colors">
                <span class="text-slate-500 text-sm font-medium dark:text-slate-400">Umidade</span>
                <h2 class="text-3xl font-semibold tracking-tight text-slate-900 mt-1 dark:text-slate-100">{{ $weather['current']['humidity'] }}%</h2>
                <p class="text-sm text-slate-500 mt-1 dark:text-slate-400">Umidade relativa do ar</p>
            </div>

            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-slate-200/70 dark:border-slate-800 transition-colors">
                <span class="text-slate-500 text-sm font-medium dark:text-slate-400">Vento</span>
                <h2 class="text-3xl font-semibold tracking-tight text-slate-900 mt-1 dark:text-slate-100">{{ $weather['current']['windspeed'] }} km/h</h2>
                <p class="text-sm text-slate-500 mt-1 dark:text-slate-400">Velocidade atual</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white dark:bg-slate-900 p-3 rounded-2xl shadow-sm border border-slate-200/70 dark:border-slate-800 transition-colors">
                <div id="map" class="h-80 w-full rounded-xl"></div>
            </div>

            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-slate-200/70 space-y-4 dark:border-slate-800 transition-colors">
                <h3 class="font-semibold text-slate-900 border-b border-slate-200 pb-3 dark:text-slate-100 dark:border-slate-800">Previsão para hoje</h3>
                <div class="space-y-3">
                    @foreach($weather['hourly'] as $hour)
                        <div class="flex justify-between items-center text-sm py-1 border-b border-slate-100 last:border-none dark:border-slate-800 transition-colors">
                            <span class="text-slate-500 font-medium dark:text-slate-400">{{ $hour['time'] }}</span>
                            <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $hour['temp'] }}°C</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl shadow-sm border border-slate-200/70 space-y-4 dark:border-slate-800 transition-colors">
            <h3 class="font-semibold text-slate-900 dark:text-slate-100">Previsão para os próximos dias</h3>
            <div class="flex gap-4 overflow-x-auto pb-2 pt-1 snap-x scrollbar-thin">
                @foreach ($weather['forecast'] as $day)
                    <div class="min-w-[140px] flex-1 p-4 bg-gradient-to-br from-sky-50 via-white to-emerald-50 rounded-xl text-center border border-slate-200/70 flex flex-col justify-between shrink-0 snap-start shadow-sm dark:from-slate-950 dark:via-slate-900 dark:to-emerald-950/40 dark:border-slate-800 transition-colors">
                        <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider dark:text-slate-400">
                            {{ $day['date'] }}
                        </span>
                        <div class="my-2">
                            <span class="text-2xl font-bold text-rose-500 dark:text-rose-400">{{ $day['max_temp'] }}°</span>
                            <span class="text-slate-300 mx-1 dark:text-slate-600">/</span>
                            <span class="text-lg font-bold text-sky-600 dark:text-sky-400">{{ $day['min_temp'] }}°</span>
                        </div>
                        <div class="text-xs text-emerald-700 font-semibold dark:text-emerald-400">
                            ☔ {{ $day['rain_prob'] }}%
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <script>
            const lat = {{ $weather['current']['lat'] }};
            const lon = {{ $weather['current']['lon'] }};
            
            const map = L.map('map').setView([lat, lon], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);
            L.marker([lat, lon]).addTo(map)
                .bindPopup('<b>{{ $weather["city"] }}</b><br>{{ $weather["current"]["temperature"] }}°C')
                .openPopup();
        </script>
    @endif
@endsection