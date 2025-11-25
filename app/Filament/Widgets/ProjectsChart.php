<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use App\Models\Note;
use App\Models\Project;
use App\Models\Task;
use Filament\Widgets\ChartWidget;

class ProjectsChart extends ChartWidget
{
    protected ?string $heading = 'Items Overzicht';

    protected function getData(): array
    {

        if (auth()->user()->email === 'test@example.com') {
            $data = [
                Note::count(),
                Appointment::count(),
                Task::count(),
            ];
        } else {
            $projectIds = auth()->user()->projects()->pluck('id');

            $data = [
                Note::whereIn('project_id', $projectIds)->count(),
                Appointment::whereIn('project_id', $projectIds)->count(),
                Task::whereIn('project_id', $projectIds)->count(),
            ];
        }

        return [
            'labels' => ['Notities', 'Afspraken', 'Taken'],
            'datasets' => [
                [
                    'label' => 'Aantal',
                    'data' => $data,
                    'backgroundColor' => ['#EF4444', '#10B981', '#F59E0B'],
                ],
            ],
        ];
    }


    protected function getType(): string
    {
        return 'pie';
    }
}
