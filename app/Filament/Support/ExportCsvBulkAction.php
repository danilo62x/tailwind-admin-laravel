<?php

namespace App\Filament\Support;

use Filament\Tables\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Ação em massa reutilizável: exporta os registros selecionados para CSV
 * (streamed download, sem dependências externas). Usada nos resources da loja.
 *
 * @example ExportCsvBulkAction::make(['name', 'email', 'customer.name'])
 */
class ExportCsvBulkAction
{
    /**
     * @param  array<string, string>|array<int, string>  $columns
     *         Lista de colunas a exportar. Aceita ['chave' => 'Rótulo'] ou ['chave'].
     *         Suporta dot-notation (ex.: 'customer.name').
     */
    public static function make(array $columns): BulkAction
    {
        // Normaliza: se vier lista simples, usa a própria chave como rótulo.
        $normalized = [];
        foreach ($columns as $key => $label) {
            if (is_int($key)) {
                $normalized[$label] = $label;
            } else {
                $normalized[$key] = $label;
            }
        }

        return BulkAction::make('exportCsv')
            ->label('Exportar CSV')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('gray')
            ->deselectRecordsAfterCompletion()
            ->action(function (Collection $records) use ($normalized): StreamedResponse {
                $keys = array_keys($normalized);
                $filename = 'export-' . now()->format('Ymd-His') . '.csv';

                return response()->streamDownload(function () use ($records, $keys, $normalized): void {
                    $out = fopen('php://output', 'w');
                    // BOM p/ acentuação abrir certo no Excel.
                    fwrite($out, "\xEF\xBB\xBF");
                    fputcsv($out, array_values($normalized));

                    foreach ($records as $record) {
                        $row = [];
                        foreach ($keys as $key) {
                            $value = data_get($record, $key);
                            if (is_bool($value)) {
                                $value = $value ? 'Sim' : 'Não';
                            } elseif (! is_scalar($value) && $value !== null) {
                                $value = (string) $value;
                            }
                            $row[] = $value;
                        }
                        fputcsv($out, $row);
                    }

                    fclose($out);
                }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
            });
    }
}
