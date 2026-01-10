<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Exports\ProductExport;
use App\Exports\ProductTemplateExport;
use App\Filament\Resources\ProductResource;
use App\Imports\ProductImport;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Download Template
            Actions\Action::make('downloadTemplate')
                ->label('Download Template')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->action(function () {
                    try {
                        return Excel::download(
                            new ProductTemplateExport(),
                            'template_import_produk_' . now()->format('Y-m-d_His') . '.xlsx'
                        );
                    } catch (\Exception $e) {
                        Log::error('Download template error', [
                            'message' => $e->getMessage(),
                            'trace' => $e->getTraceAsString()
                        ]);

                        Notification::make()
                            ->title('Download Gagal')
                            ->body('Error: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                })
                ->tooltip('Download template Excel untuk import produk'),

            // Import Products
            Actions\Action::make('importProducts')
                ->label('Import')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->form([
                    FileUpload::make('file')
                        ->label('File Excel/CSV')
                        ->acceptedFileTypes([
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'text/csv',
                            'text/plain',
                        ])
                        ->required()
                        ->helperText('Upload file .xlsx, .xls, atau .csv. Gunakan template yang sudah didownload.')
                        ->disk('public')
                        ->directory('imports')
                        ->maxSize(5120) // 5MB
                        ->preserveFilenames()
                        ->columnSpanFull(),
                ])
                ->action(function (array $data) {
                    try {
                        // ✅ FIX: Path yang benar
                        $filePath = storage_path('app/public/' . $data['file']);

                        Log::info('Import attempt', [
                            'file_input' => $data['file'],
                            'full_path' => $filePath,
                            'file_exists' => file_exists($filePath)
                        ]);

                        // Check if file exists
                        if (!file_exists($filePath)) {
                            throw new \Exception('File tidak ditemukan: ' . $filePath);
                        }

                        Log::info('Starting import', ['file' => $filePath]);

                        // ✅ Create import instance
                        $import = new ProductImport();

                        // ✅ Execute import
                        Excel::import($import, $filePath);

                        // ✅ Get import statistics
                        $created = $import->getCreatedCount();
                        $updated = $import->getUpdatedCount();
                        $success = $import->getSuccessCount();
                        $failed = $import->getFailureCount();

                        // ✅ Get failures from trait
                        $failures = collect($import->failures());

                        Log::info('Import completed', [
                            'created' => $created,
                            'updated' => $updated,
                            'success' => $success,
                            'failed' => $failed,
                            'failures_count' => $failures->count()
                        ]);

                        // Build notification message
                        $messages = [];

                        if ($created > 0) {
                            $messages[] = "✓ {$created} produk baru ditambahkan";
                        }

                        if ($updated > 0) {
                            $messages[] = "↻ {$updated} produk diupdate";
                        }

                        if ($failed > 0 || $failures->count() > 0) {
                            $failCount = max($failed, $failures->count());
                            $messages[] = "✗ {$failCount} baris gagal";

                            // Log first 5 failures for debugging
                            $errorDetails = [];
                            foreach ($failures->take(5) as $failure) {
                                $errorDetails[] = "Baris {$failure->row()}: " . implode(', ', $failure->errors());
                                Log::error('Import failure', [
                                    'row' => $failure->row(),
                                    'errors' => $failure->errors(),
                                    'values' => $failure->values(),
                                ]);
                            }

                            if (!empty($errorDetails)) {
                                $messages[] = "\n\nDetail error:\n" . implode("\n", $errorDetails);

                                if ($failures->count() > 5) {
                                    $messages[] = "...dan " . ($failures->count() - 5) . " error lainnya";
                                }
                            }
                        }

                        $message = implode("\n", $messages);

                        // Determine notification type
                        if (($failed > 0 || $failures->count() > 0) && ($created + $updated) === 0) {
                            // All failed
                            Notification::make()
                                ->title('Import Gagal')
                                ->body($message ?: 'Tidak ada data yang berhasil diimport. Periksa format file Excel.')
                                ->danger()
                                ->duration(10000)
                                ->send();
                        } elseif ($failed > 0 || $failures->count() > 0) {
                            // Partial success
                            Notification::make()
                                ->title('Import Selesai dengan Warning')
                                ->body($message)
                                ->warning()
                                ->duration(10000)
                                ->send();
                        } else {
                            // All success
                            Notification::make()
                                ->title('Import Berhasil!')
                                ->body($message ?: "✓ {$success} produk berhasil diproses")
                                ->success()
                                ->duration(5000)
                                ->send();
                        }

                        // Delete uploaded file after import
                        if (file_exists($filePath)) {
                            @unlink($filePath);
                            Log::info('Temporary file deleted', ['file' => $filePath]);
                        }
                    } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
                        $failures = $e->failures();
                        $errorMessages = [];

                        foreach (array_slice($failures, 0, 5) as $failure) {
                            $errorMessages[] = "Baris {$failure->row()}: " . implode(', ', $failure->errors());
                            Log::error('Validation failure', [
                                'row' => $failure->row(),
                                'errors' => $failure->errors(),
                                'values' => $failure->values(),
                            ]);
                        }

                        $message = "Terdapat error validasi:\n\n" . implode("\n", $errorMessages);

                        if (count($failures) > 5) {
                            $message .= "\n\n...dan " . (count($failures) - 5) . " error lainnya";
                        }

                        Notification::make()
                            ->title('Import Gagal - Error Validasi')
                            ->body($message)
                            ->danger()
                            ->duration(15000)
                            ->send();
                    } catch (\Exception $e) {
                        Log::error('Import exception', [
                            'message' => $e->getMessage(),
                            'file' => $e->getFile(),
                            'line' => $e->getLine(),
                            'trace' => $e->getTraceAsString(),
                        ]);

                        Notification::make()
                            ->title('Import Gagal')
                            ->body('Error: ' . $e->getMessage())
                            ->danger()
                            ->duration(10000)
                            ->send();
                    }
                })
                ->modalWidth('md')
                ->modalSubmitActionLabel('Import Sekarang')
                ->modalCancelActionLabel('Batal')
                ->modalDescription('Upload file Excel/CSV yang sudah diisi sesuai template. Pastikan header tidak diubah.')
                ->closeModalByClickingAway(false),

            // Export Products
            Actions\Action::make('exportProducts')
                ->label('Export')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('warning')
                ->action(function () {
                    try {
                        return Excel::download(
                            new ProductExport(),
                            'data_produk_' . now()->format('Y-m-d_His') . '.xlsx'
                        );
                    } catch (\Exception $e) {
                        Log::error('Export error', [
                            'message' => $e->getMessage(),
                            'trace' => $e->getTraceAsString()
                        ]);

                        Notification::make()
                            ->title('Export Gagal')
                            ->body('Error: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                })
                ->requiresConfirmation()
                ->modalHeading('Export Data Produk')
                ->modalDescription('Export semua data produk yang ada ke file Excel')
                ->modalSubmitActionLabel('Export')
                ->tooltip('Export semua data produk ke Excel'),

            // Create Product
            Actions\CreateAction::make()
                ->label('Tambah Produk')
                ->icon('heroicon-o-plus'),
        ];
    }
}
