<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class ProductImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsOnFailure,
    SkipsEmptyRows,
    WithChunkReading
{
    use SkipsFailures;

    private $successCount = 0;
    private $failureCount = 0;
    private $updatedCount = 0;
    private $createdCount = 0;

    public function model(array $row)
    {
        try {
            // Skip jika semua field kosong atau null
            $isEmpty = empty(array_filter($row, function ($value) {
                return !is_null($value) && $value !== '';
            }));

            if ($isEmpty) {
                Log::info('Skipping empty row');
                return null;
            }

            // Skip jika nama_produk kosong (field wajib)
            if (empty($row['nama_produk']) || trim($row['nama_produk']) === '') {
                Log::info('Skipping row - empty nama_produk', ['row' => $row]);
                return null;
            }

            // Debug: Log row data untuk troubleshooting
            Log::info('Processing row', ['row' => $row]);

            // ✅ KONVERSI TANGGAL EXCEL
            $expiryDate = $this->parseExcelDate($row['tanggal_kadaluarsa'] ?? null);

            Log::info('Date conversion', [
                'original' => $row['tanggal_kadaluarsa'] ?? null,
                'converted' => $expiryDate
            ]);

            // Find or create category
            $category = null;
            if (!empty($row['kategori'])) {
                $category = Category::firstOrCreate(
                    ['name' => trim($row['kategori'])],
                    ['name' => trim($row['kategori'])]
                );
                Log::info('Category processed', ['category' => $category->name, 'id' => $category->id]);
            }

            // Check if product exists by code or barcode
            $product = null;
            if (!empty($row['kode_produk'])) {
                $product = Product::where('code', $row['kode_produk'])->first();
                if ($product) {
                    Log::info('Product found by code', ['code' => $row['kode_produk']]);
                }
            }

            if (!$product && !empty($row['barcode'])) {
                // ✅ Convert barcode to string jika numeric
                $barcode = is_numeric($row['barcode']) ? (string)$row['barcode'] : $row['barcode'];
                $product = Product::where('barcode', $barcode)->first();
                if ($product) {
                    Log::info('Product found by barcode', ['barcode' => $barcode]);
                }
            }

            // Prepare data
            $productData = [
                'name' => trim($row['nama_produk']),
                'code' => !empty($row['kode_produk']) ? trim($row['kode_produk']) : null,
                'barcode' => !empty($row['barcode']) ? (is_numeric($row['barcode']) ? (string)$row['barcode'] : trim($row['barcode'])) : null,
                'category_id' => $category?->id,
                'purchase_price' => isset($row['harga_beli']) ? (float)$row['harga_beli'] : 0,
                'selling_price' => isset($row['harga_jual']) ? (float)$row['harga_jual'] : 0,
                'stock' => isset($row['stok']) ? (int)$row['stok'] : 0,
                'min_stock' => isset($row['stok_minimum']) ? (int)$row['stok_minimum'] : 0,
                'expiry_date' => $expiryDate,  // ✅ Gunakan tanggal yang sudah dikonversi
                'description' => !empty($row['deskripsi']) ? trim($row['deskripsi']) : null,
                'is_active' => true,
            ];

            if ($product) {
                // Update existing product
                $product->update($productData);
                $this->updatedCount++;
                $this->successCount++;

                Log::info('Product updated', [
                    'id' => $product->id,
                    'code' => $product->code,
                    'name' => $product->name
                ]);

                return $product;
            } else {
                // Create new product
                $newProduct = Product::create($productData);
                $this->createdCount++;
                $this->successCount++;

                Log::info('Product created', [
                    'id' => $newProduct->id,
                    'code' => $newProduct->code,
                    'name' => $newProduct->name
                ]);

                return $newProduct;
            }
        } catch (\Exception $e) {
            $this->failureCount++;
            Log::error('Import error: ' . $e->getMessage(), [
                'row' => $row,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * ✅ PARSE EXCEL DATE
     * Convert Excel serial number atau string date ke format Y-m-d
     */
    private function parseExcelDate($value)
    {
        if (empty($value)) {
            return null;
        }

        try {
            // Jika sudah berupa string dengan format Y-m-d
            if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                return $value;
            }

            // Jika berupa numeric (Excel serial date)
            if (is_numeric($value)) {
                // Convert Excel serial number to Carbon date
                $date = Date::excelToDateTimeObject($value);
                return $date->format('Y-m-d');
            }

            // Jika format lain, coba parse dengan Carbon
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            Log::warning('Failed to parse date', [
                'value' => $value,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    public function rules(): array
    {
        return [
            'nama_produk' => ['required', 'string', 'max:255'],
            'kode_produk' => ['nullable', 'string', 'max:255'],
            'barcode' => ['nullable'], // ✅ Hilangkan validasi string karena bisa numeric dari Excel
            'kategori' => ['nullable', 'max:255'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'tanggal_kadaluarsa' => ['nullable'], // ✅ Hilangkan validasi format karena akan dihandle di parseExcelDate
            'deskripsi' => ['nullable', 'string'],
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'nama_produk.max' => 'Nama produk maksimal 255 karakter',
            'harga_beli.required' => 'Harga beli wajib diisi',
            'harga_beli.numeric' => 'Harga beli harus berupa angka',
            'harga_beli.min' => 'Harga beli tidak boleh negatif',
            'harga_jual.required' => 'Harga jual wajib diisi',
            'harga_jual.numeric' => 'Harga jual harus berupa angka',
            'harga_jual.min' => 'Harga jual tidak boleh negatif',
            'stok.required' => 'Stok wajib diisi',
            'stok.integer' => 'Stok harus berupa angka bulat',
            'stok.min' => 'Stok tidak boleh negatif',
            'stok_minimum.required' => 'Stok minimum wajib diisi',
            'stok_minimum.integer' => 'Stok minimum harus berupa angka bulat',
            'stok_minimum.min' => 'Stok minimum tidak boleh negatif',
        ];
    }

    public function prepareForValidation($data, $index)
    {
        // Skip validasi untuk baris kosong
        $isEmpty = empty(array_filter($data, function ($value) {
            return !is_null($value) && $value !== '';
        }));

        if ($isEmpty) {
            return null;
        }

        return $data;
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }

    public function getFailureCount(): int
    {
        return $this->failureCount;
    }

    public function getUpdatedCount(): int
    {
        return $this->updatedCount;
    }

    public function getCreatedCount(): int
    {
        return $this->createdCount;
    }

    public function headingRow(): int
    {
        return 1;
    }
}
