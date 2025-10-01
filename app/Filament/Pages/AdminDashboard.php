<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\ClientsBarWidget;
use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;

class AdminDashboard extends BaseDashboard
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-s-home';

    public function getWidgets(): array
    {
        return [
            ClientsBarWidget::class,
        ];
    }
}
