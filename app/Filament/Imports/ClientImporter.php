<?php

namespace App\Filament\Imports;

use App\Enum\SupportLevel;
use App\Models\Client;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\ImportColumn;
use Illuminate\Support\Facades\Auth;

class ClientImporter extends Importer
{
    public static function getModel(): string
    {
        return Client::class;
    }

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('c_first_name')->requiredMapping()->rules(['required', 'string', 'max:255']),
            ImportColumn::make('c_last_name')->requiredMapping()->rules(['required', 'string', 'max:255']),
            ImportColumn::make('email_address')->requiredMapping()->rules(['required', 'email', 'max:255']),
            ImportColumn::make('address')->requiredMapping()->rules(['required', 'string', 'max:255']),
            ImportColumn::make('postal_code')->requiredMapping()->rules(['required', 'string', 'max:255']),
            ImportColumn::make('business_name')->rules(['nullable', 'string', 'max:255']),
            ImportColumn::make('mailing_address')->rules(['nullable', 'string', 'max:255']),
            ImportColumn::make('status')->rules(['nullable', 'string', 'max:255']),
            ImportColumn::make('a_first_name')->requiredMapping()->rules(['required', 'string', 'max:255']),
            ImportColumn::make('a_last_name')->requiredMapping()->rules(['required', 'string', 'max:255']),
            ImportColumn::make('landline')->rules(['nullable', 'string', 'max:255']),
            ImportColumn::make('mobile')->requiredMapping()->rules(['required', 'string', 'max:255']),
            ImportColumn::make('website')->rules(['nullable', 'string', 'max:255']),
            ImportColumn::make('price')->mapTo('price')->castStateUsing(fn ($state) => $state !== null ? (float) $state : null)->rules(['nullable', 'numeric']),
            ImportColumn::make('custom_price')->mapTo('custom_price')->castStateUsing(fn ($state) => $state !== null ? (float) $state : null)->rules(['nullable', 'numeric']),
            ImportColumn::make('support_level')
                ->rules(['nullable', 'in:BASIC,STANDARD,PREMIUM'])
                ->castStateUsing(function ($state) {
                    if ($state === null || $state === '') {
                        return null;
                    }
                    $upper = strtoupper(trim((string) $state));
                    return match ($upper) {
                        'BASIC' => 'BASIC',
                        'STANDARD' => 'STANDARD',
                        'PREMIUM' => 'PREMIUM',
                        default => null,
                    };
                }),
            ImportColumn::make('personal_notes')->rules(['nullable', 'string']),
        ];
    }

    protected function beforeCreate(): void
    {
        // Ensure the row is associated with the authenticated user
        $this->data['user_id'] = Auth::id();

        // Default mailing_address to address if missing
        if (empty($this->data['mailing_address'] ?? null)) {
            $this->data['mailing_address'] = $this->data['address'] ?? null;
        }
    }
}


