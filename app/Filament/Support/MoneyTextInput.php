<?php

declare(strict_types=1);

namespace App\Filament\Support;

use Filament\Forms\Components\TextInput;
use Filament\Support\RawJs;

/**
 * Reusable Rupiah text input formatted with dot thousand separators and empty by default.
 */
final class MoneyTextInput
{
    public static function make(string $name, string $label): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->mask(RawJs::make("\$money(\$input, ',', '.', 0)"))
            ->stripCharacters('.')
            ->numeric()
            ->integer()
            ->inputMode('numeric')
            ->minValue(0)
            ->prefix('Rp')
            ->formatStateUsing(static fn (mixed $state): ?string => self::format($state));
    }

    public static function parse(mixed $value): int
    {
        $digits = preg_replace('/\D+/', '', (string) ($value ?? ''));

        return $digits === '' || $digits === null ? 0 : (int) $digits;
    }

    public static function format(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $amount = self::parse($value);

        return $amount > 0 ? number_format($amount, 0, ',', '.') : null;
    }
}
