<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected string $view = 'filament.widgets.quick-actions';
    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = 'full';
}
