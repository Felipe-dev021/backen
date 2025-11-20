@extends('transacoes.layout')

@section('title', 'Dashboard Financeiro')

@section('content')
<div class="header">
    <h1><span class="emoji">💰</span> Controle Financeiro</h1>
    <a href="{{ route('transacoes.create') }}" class="btn btn-primary">+ Nova Transação</a>
</div>

@if(session('success'))
    <div class="alert">✅ {{ session('success') }}</div>
@endif

<div class="cards">
    <div class="card receita">
        <h3>💵 Total Receitas</h3>
        <div class="value">R$ {{ number_format($totalReceitas, 2, ',', '.') }}</div>
        <small>Entradas do mês</small>
    </div>
    <div class="card despesa">
        <h3>💸 Total Despesas</h3>
        <div class="value">R$ {{ number_format($totalDespesas, 2, ',', '.') }}</div>
        <small>Saídas do mês</small>
    </div>
    <div class="card saldo">
        <h3>💎 Saldo Atual</h3>
        <div class="value">R$ {{ number_format($saldo, 2, ',', '.') }}</div>
        <small>{{ $saldo >= 0 ? 'Positivo' : 'Negativo' }}</small>
    </div>
</div>

@if($gastosPorCategoria->count() > 0)
<div class="chart-container">
    <h3 style="margin-bottom: 20px;">📊 Gastos por Categoria</h3>
    <div style="position: relative; height: 300px;">
        <canvas id="chartCategorias"></canvas>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('chartCategorias');
        if (!ctx) {
            return;
        }
        
        const categorias = @json($gastosPorCategoria->pluck('categoria'));
        const valores = @json($gastosPorCategoria->pluck('total'));
        
        if (!categorias || categorias.length === 0) {
            return;
        }
        
        const cores = [
            '#3b82f6', '#8b5cf6', '#ef4444', '#f59e0b', '#10b981',
            '#06b6d4', '#6366f1', '#ec4899', '#14b8a6', '#f97316'
        ];
        
        const isDarkMode = () => document.body.classList.contains('dark-mode');
        const getTextColor = () => isDarkMode() ? '#f1f5f9' : '#1e293b';
        const getBorderColor = () => isDarkMode() ? '#1e293b' : '#ffffff';
        
        try {
            window.chartInstance = new Chart(ctx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: categorias,
                    datasets: [{
                        data: valores,
                        backgroundColor: cores.slice(0, categorias.length),
                        borderWidth: 4,
                        borderColor: getBorderColor()
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                padding: 20,
                                font: { size: 13, weight: '600' },
                                color: getTextColor(),
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    return data.labels.map((label, i) => ({
                                        text: label + ': R$ ' + Number(valores[i]).toFixed(2).replace('.', ','),
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        fontColor: getTextColor(),
                                        hidden: false,
                                        index: i
                                    }));
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: isDarkMode() ? '#1e293b' : '#ffffff',
                            titleColor: getTextColor(),
                            bodyColor: getTextColor(),
                            borderColor: isDarkMode() ? '#475569' : '#e2e8f0',
                            borderWidth: 2,
                            padding: 12,
                            bodyFont: { size: 13 },
                            titleFont: { size: 14, weight: 'bold' },
                            callbacks: {
                                label: function(context) {
                                    return ' R$ ' + context.parsed.toFixed(2).replace('.', ',');
                                }
                            }
                        }
                    }
                }
            });
            
            window.updateChartColors = function() {
                if (window.chartInstance) {
                    const textColor = getTextColor();
                    const borderColor = getBorderColor();
                    
                    window.chartInstance.options.plugins.legend.labels.color = textColor;
                    window.chartInstance.options.plugins.tooltip.backgroundColor = isDarkMode() ? '#1e293b' : '#ffffff';
                    window.chartInstance.options.plugins.tooltip.titleColor = textColor;
                    window.chartInstance.options.plugins.tooltip.bodyColor = textColor;
                    window.chartInstance.options.plugins.tooltip.borderColor = isDarkMode() ? '#475569' : '#e2e8f0';
                    window.chartInstance.data.datasets[0].borderColor = borderColor;
                    window.chartInstance.update();
                }
            };
        } catch(error) {
        }
    });
</script>
@endif

@if($transacoes->count() > 0)
    <h3 style="margin: 30px 0 20px; color: #2d3748;">📝 Histórico de Transações</h3>
    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Tipo</th>
                <th>Descrição</th>
                <th>Categoria</th>
                <th>Valor</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transacoes as $transacao)
            <tr>
                <td>{{ $transacao->data->format('d/m/Y') }}</td>
                <td><span class="badge {{ $transacao->tipo }}">{{ ucfirst($transacao->tipo) }}</span></td>
                <td><strong>{{ $transacao->descricao }}</strong></td>
                <td>{{ $transacao->categoria }}</td>
                <td style="font-weight: 700; color: {{ $transacao->tipo == 'receita' ? '#48bb78' : '#f56565' }}">
                    {{ $transacao->tipo == 'receita' ? '+' : '-' }} R$ {{ number_format($transacao->valor, 2, ',', '.') }}
                </td>
                <td>
                    <div class="actions">
                        <a href="{{ route('transacoes.edit', $transacao) }}" class="btn btn-warning" style="padding: 8px 16px; font-size: 12px;">✏️ Editar</a>
                        <form action="{{ route('transacoes.destroy', $transacao) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 8px 16px; font-size: 12px;" onclick="return confirm('Excluir esta transação?')">🗑️ Excluir</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@else
    <div class="empty-state">
        <div class="emoji">📊</div>
        <h3>Nenhuma transação cadastrada</h3>
        <p>Comece adicionando suas receitas e despesas!</p>
    </div>
@endif
@endsection
