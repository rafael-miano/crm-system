<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Schemas\Schema;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Support\RawJs;
use Filament\Schemas\Components\Utilities\Get;
use App\Enum\SupportLevel;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Client Information')
                ->schema([
                    TextInput::make('c_first_name')
                        ->label('First Name')
                        ->required(),
                    TextInput::make('c_last_name')
                        ->label('Last Name')
                        ->required(),
                    TextInput::make('email_address')
                        ->label('Email Address')
                        ->email()
                        ->required(),
                    TextInput::make('address')
                        ->label('Address')
                        ->required(),
                    TextInput::make('postal_code')
                        ->label('Postal Code')
                        ->mask(RawJs::make(<<<'JS'
                            $input.length <= 4 ? '9999' : '9999 9999'
                        JS))
                        ->placeholder('1234 or 1234 5678')
                        ->required(),
                    TextInput::make('business_name')
                        ->label('Business Name'),
                    Checkbox::make('same_as_address')
                        ->label('Same as Address')
                        ->live() 
                        ->default(true)
                        ->disabledOn('edit'),
                    TextInput::make('mailing_address')
                        ->label('Mailing Address')
                        ->placeholder('Mailing Address')
                        ->hidden(fn (Get $get) => $get('same_as_address'))
                        ->dehydrated(true)
                        ->formatStateUsing(function (Get $get, $state) {
                            return $get('same_as_address') ? ($get('address') ?? $state) : $state;
                        }),
                ]),
                Section::make('Authority Information')
                ->schema([
                    TextInput::make('a_first_name')
                        ->label('First Name')
                        ->required(),
                    TextInput::make('a_last_name')
                        ->label('Last Name')
                        ->required(),
                    TextInput::make('mobile')
                            ->label('Mobile')
                            ->tel()
                            ->mask('+61 499 999 999')
                            ->placeholder('+61 499 999 999')
                            ->required()
                            ->rules(['regex:/^\+61\s?4[0-9]{2}\s?[0-9]{3}\s?[0-9]{3}$/'])
                            ->validationMessages([
                                'regex' => 'Please enter a valid Australian mobile number (e.g., +61 499 999 999).',
                            ])
                            ->formatStateUsing(function ($state) {
                                if ($state && !str_starts_with($state, '+61')) {
                                    return '+61 ' . ltrim($state, '0');
                                }
                                return $state;
                            }),
                    TextInput::make('landline')
                        ->label('Landline')
                        ->tel()
                        ->mask('09 9999 9999')
                        ->placeholder('02 5550 4321')
                        ->rules(['regex:/^0[2378]\s?[0-9]{4}\s?[0-9]{4}$/'])
                        ->validationMessages([
                            'regex' => 'Please enter a valid Australian landline (e.g., 02 5550 4321).',
                        ]),
                    TextInput::make('website')
                        ->label('Website'),
                ]),
                Section::make('Pricing Information')
                ->schema([
                    TextInput::make('price')
                        ->label('Price')
                        ->numeric()
                        ->required()
                        ->prefix('$')
                        ->disabled(fn (Get $get) => $get('custom_price_checkbox')),
                    Checkbox::make('custom_price_checkbox')
                        ->label('Custom Price')
                        ->live() 
                        ->disabledOn('edit'),
                    TextInput::make('custom_price')
                        ->label('Custom Price')
                        ->numeric()
                        ->prefix('$')
                        ->hidden(fn (Get $get) => !$get('custom_price_checkbox'))
                        ->required(fn (Get $get) => $get('custom_price_checkbox')),
                     Select::make('support_level')
                         ->label('Support Level')
                         ->options([
                             SupportLevel::BASIC->name => SupportLevel::BASIC->label(),
                             SupportLevel::STANDARD->name => SupportLevel::STANDARD->label(),
                             SupportLevel::PREMIUM->name => SupportLevel::PREMIUM->label(),
                         ])
                         ->dehydrateStateUsing(fn ($state) => $state instanceof SupportLevel ? $state->name : (string) $state)
                         ->native(false)
                         ->required(),
                    Textarea::make('personal_notes'),
                ])
            ]);
    }
}
