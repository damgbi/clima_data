# 🌤️ Portal de Dados — Módulo de Clima

Aplicação web desenvolvida em **Laravel 13** para consulta meteorológica em tempo real, visualização geográfica interativa e integração de tema com o ecossistema **Bahia Hub**.

---

## 🚀 Funcionalidades

- **Consulta Meteorológica por Cidade:** Busca dados climáticos atualizados via **WeatherAPI** (`forecast.json`), exibindo temperatura atual, umidade relativa do ar e velocidade do vento.
- **Previsão Detalhada:** Exibição de variação térmica hora a hora para o dia atual e previsão para os próximos dias (temperaturas máxima/mínima e probabilidade de chuva).
- **Mapa Interativo:** Renderização dinâmica da localização pesquisada utilizando **Leaflet.js** e tiles do **OpenStreetMap**, com marcador e popup informativo.
- **Sincronização de Tema (Dark Mode):** Escuta eventos `postMessage` enviados pelo **Bahia Hub** (`bahia-hub:theme`), alternando automaticamente entre os temas claro e escuro com persistência local.
- **Arquitetura Serverless:** Configurado para execução na **Vercel** utilizando o runtime `vercel-php@0.9.0` (PHP 8.4+) com adaptação de storage temporário em `/tmp`.

---

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 8.4+ / Laravel 13.17
- **Frontend:** Blade Templates, Tailwind CSS (CDN), JavaScript (Vanilla)
- **Mapas:** Leaflet.js v1.9.4 + OpenStreetMap
- **API de Clima:** WeatherAPI
- **Hospedagem:** Vercel Serverless

---

## ⚙️ Configuração e Execução Local

### Pré-requisitos
- PHP 8.4 ou superior
- Composer

### Passo a passo

1. **Clone o repositório:**
   ```bash
   git clone [https://github.com/damgbi/clima_data.git](https://github.com/damgbi/clima_data.git)
   cd clima_data