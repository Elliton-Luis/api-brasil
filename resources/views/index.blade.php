<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Dashboard Financeiro Brasil</title>
</head>

<body class="min-h-screen bg-neutral-200 text-neutral-800 font-sans">
    <div class="flex justify-center pt-20">

        <div x-data="dashboard()" x-init="load()"
            class="rounded-2xl p-8 bg-white shadow-xl w-full max-w-lg border border-neutral-300">

            <h1 class="text-2xl font-black text-neutral-900 mb-6 tracking-tight">Dados do Brasil</h1>

            <template x-if="!data">
                <div class="py-10 text-center">
                    <p class="text-lg text-neutral-400 animate-pulse">Sincronizando mercado...</p>
                </div>
            </template>

            <template x-if="data">
                <div class="space-y-6">
                    <h2
                        class="text-xs uppercase tracking-[0.15em] text-neutral-500 font-bold flex justify-between items-center border-b border-neutral-100 pb-3">
                        <span class="text-md">Indicadores Financeiros</span>
                        <span x-text="formatDate(data.date)" class="text-lg tracking-normal "></span>
                    </h2>

                    <div class="space-y-5">
                        <div class="flex justify-between items-center text-lg">
                            <span class="text-neutral-600 flex items-center gap-3">
                                <i class="bi bi-currency-bitcoin text-amber-500 text-xl"></i> Bitcoin
                            </span>
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-bold px-2 py-0.5 rounded"
                                    :class="data.crypto.bitcoin.variation >= 0 ? 'text-green-600' : 'text-red-600'"
                                    x-text="(data.crypto.bitcoin.variation >= 0 ? '▲ ' : '▼ ') + formatPercent(data.crypto.bitcoin.variation)">
                                </span>
                                <span class="font-bold text-neutral-600 tabular-nums"
                                    x-text="'R$ ' + formatCurrency(data.crypto.bitcoin.value)"></span>
                            </div>
                        </div>

                        <p class="flex justify-between items-center text-lg">
                            <span class="text-neutral-600 flex items-center gap-3">
                                <i class="bi bi-currency-dollar text-emerald-600"></i> Dólar
                            </span>
                            <span class="font-bold text-neutral-600 tabular-nums"
                                x-text="'R$ ' + formatCurrency(data.dollar.value)"></span>
                        </p>

                        <p class="flex justify-between items-center text-lg">
                            <span class="text-neutral-600 flex items-center gap-3">
                                <i class="bi bi-currency-euro text-blue-800"></i> Euro
                            </span>
                            <span class="font-bold text-neutral-600 tabular-nums"
                                x-text="'R$ ' + formatCurrency(data.euro.value)"></span>
                        </p>

                        <p class="flex justify-between items-center text-lg">
                            <span class="text-neutral-600 flex items-center gap-3">
                                <i class="bi bi-bank text-cyan-600"></i> Selic
                            </span>
                            <span
                                class="font-bold text-neutral-600 border border-neutral-200 px-3 py-0.5 rounded-md text-base bg-neutral-50"
                                x-text="formatPercent(data.economy.selic)"></span>
                        </p>

                        <p class="flex justify-between items-center text-lg">
                            <span class="text-neutral-600 flex items-center gap-3">
                                <i class="bi bi-graph-up-arrow text-pink-700"></i> Inflação (IPCA)
                            </span>
                            <span
                                class="font-bold text-neutral-600 border border-neutral-200 px-3 py-0.5 rounded-md text-base bg-neutral-50"
                                x-text="formatPercent(data.economy.ipca)"></span>
                        </p>
                    </div>

                    <div class="mt-8 p-5 bg-neutral-50 border border-neutral-200 rounded-xl">
                        <p class="uppercase tracking-widest font-bold text-neutral-600 mb-2 flex items-center gap-2">
                            <i class="bi bi-activity"></i> Ibovespa
                        </p>
                        <p class="flex justify-between items-center">
                            <span class="text-xl font-bold text-neutral-800 tracking-tight"
                                x-text="formatPoints(data.ibovespa.points) + ' pts'"></span>
                            <span :class="data.ibovespa.variation >= 0 ? 'text-green-600' : 'text-red-600'"
                                class="text-sm font-bold flex items-center gap-1 px-3 py-1 rounded"
                                x-text="(data.ibovespa.variation >= 0 ? '▲ ' : '▼ ') + formatPercent(data.ibovespa.variation)">
                            </span>
                        </p>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <script>
        function dashboard() {
            return {
                data: null,

                async load() {
                    try {
                        const response = await fetch('/api/brasil');
                        this.data = await response.json();
                    } catch (e) {
                        console.error('Erro ao carregar dados');
                    }
                },

                formatCurrency(value) {
                    return new Intl.NumberFormat('pt-BR', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(value);
                },

                formatPoints(value) {
                    return new Intl.NumberFormat('pt-BR').format(value);
                },

                formatPercent(value) {
                    const formatted = new Intl.NumberFormat('pt-BR', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(value);
                    return formatted + '%';
                },

                formatDate(dateString) {
                    if (!dateString) return '';
                    return new Date(dateString).toLocaleDateString('pt-BR');
                }
            }
        }
    </script>
</body>

</html>
