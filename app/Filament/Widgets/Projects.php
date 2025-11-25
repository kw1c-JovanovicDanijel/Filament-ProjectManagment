<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class Projects extends TableWidget
{
    public function table(Table $table): Table
    {

        return $table
            ->query(function (): Builder {
                $query = Project::query();

                if (auth()->user()->email !== 'test@example.com') {
                    $query->whereBelongsTo(auth()->user());
                }

                return $query;
            })
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('description')
                    ->limit(40),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
