<?php

namespace App\Filament\Resources\Clients\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Enum\SupportLevel;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\Split;

class ClientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    TextColumn::make('full_name')->label('Full Name'),
                    Stack::make([
                        TextColumn::make('email_address'),
                        TextColumn::make('mobile'),
                    ]),
                    TextColumn::make('full_address')->label('Address'),
                    TextColumn::make('business_name'),
                    // TextColumn::make('mailing_address')->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('status')->grow(false),
                    TextColumn::make('authority_full_name')->label('Authority Name'),
                    TextColumn::make('landline')->grow(false),
                    // TextColumn::make('website')->grow(false),
                    TextColumn::make('price')->grow(false),
                    TextColumn::make('custom_price')->grow(false),
                    TextColumn::make('support_level')
                        ->label('Support Level')
                        ->badge()
                        ->formatStateUsing(function ($state) {
                            if ($state instanceof SupportLevel) {
                                return $state->label();
                            }
                            if (is_string($state)) {
                                $enum = SupportLevel::fromString($state);
                                return $enum ? $enum->label() : $state;
                            }
                            return '';
                        })
                        ->color(function ($state) {
                            if ($state instanceof SupportLevel) {
                                return $state->color();
                            }
                            if (is_string($state)) {
                                $enum = SupportLevel::fromString($state);
                                return $enum ? $enum->color() : 'gray';
                            }
                            return 'gray';
                        })
                        ->grow(false),
                    // TextColumn::make('personal_notes')
                    //     ->toggleable(isToggledHiddenByDefault: true),
                ])->from('md')
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // EditAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
