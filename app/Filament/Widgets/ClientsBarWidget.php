<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class ClientsBarWidget extends ChartWidget
{
    protected ?string $heading = 'Clients';

    public function getDescription(): ?string
    {
        $totalClients = Client::count();

        return number_format($totalClients) . ' total';
    }

    protected function getData(): array
    {
        $labels = [];
        $dataPoints = [];

        $current = Carbon::now()->startOfMonth();

        // Last 6 months including current, oldest to newest
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = (clone $current)->subMonths($i);
            $monthEnd = (clone $monthStart)->endOfMonth();

            $labels[] = $monthStart->format('M');
            $dataPoints[] = Client::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'New Clients',
                    'data' => $dataPoints,
                    'backgroundColor' => '#22c55e',
                    'borderColor' => '#16a34a',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'animation' => [
                'duration' => 1200,
                'easing' => 'easeOutBounce',
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
                'tooltip' => [
                    'enabled' => true,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                    'grid' => [
                        'display' => true,
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
