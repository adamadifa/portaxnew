# Standar & Best Practice Penulisan Kode Laravel (Portax Project)

Dokumen ini adalah panduan standar arsitektur dan konvensi penulisan kode untuk proyek **Portax**. Tujuannya agar codebase tetap **bersih (clean), modular, mudah dibaca, mudah di-test, dan mudah di-maintenance**.

---

## 1. Prinsip Utama (Core Principles)

1. **Single Responsibility Principle (SRP)**: Setiap class dan method hanya bertanggung jawab atas satu hal.
2. **Skinny Controllers, Fat Services / Actions**: Controller hanya bertugas menerima HTTP request, memanggil service/action, dan mengembalikan response.
3. **Do Things the Laravel Way**: Manfaatkan fitur native Laravel (Form Request, Eloquent API Resource, Policy, Observer/Event, Artisan Generator, DB Transaction) daripada membuat helper kustom yang redundan.
4. **Consistency First**: Ikuti pola kode yang sudah ada pada modul sebelumnya agar struktur seragam.

---

## 2. Struktur Arsitektur & Penempatan File

```
app/
├── Actions/                 # Single-purpose business actions (cth: CreateSalesOrderAction)
├── Enums/                   # Status / Tipe konstan (PHP 8.1+ Enums)
├── Http/
│   ├── Controllers/         # Tipis: hanya validasi routing/request -> action -> response
│   ├── Requests/            # Validasi form input (FormRequest)
│   └── Resources/           # Formatting response API / JSON
├── Models/                  # Eloquent Models (Relationship, Scopes, Casts)
├── Services/                # Logika bisnis multi-langkah (cth: AccountingService, StockService)
├── Observers/               # Trigger otomatis event model (cth: LogAudit, Auto-code generator)
├── Policies/                # Otorisasi hak akses per Model
└── View/
    └── Components/          # Reusable Blade UI Components
```

---

## 3. Aturan Penulisan Kode per Lapisan

### A. Controller
* **Hindari**: Menulis query database kompleks, kalkulasi akuntansi, atau pemrosesan stock langsung di Controller.
* **Gunakan**: Form Request untuk validasi dan Service/Action untuk logika bisnis.
* **Contoh Standar**:
  ```php
  namespace App\Http\Controllers;

  use App\Http\Requests\StorePenjualanRequest;
  use App\Services\PenjualanService;
  use Illuminate\Http\RedirectResponse;
  use Illuminate\View\View;

  class PenjualanController extends Controller
  {
      public function __construct(
          protected PenjualanService $penjualanService
      ) {}

      public function index(): View
      {
          $penjualans = $this->penjualanService->getPaginatedList();
          return view('marketing.penjualan.index', compact('penjualans'));
      }

      public function store(StorePenjualanRequest $request): RedirectResponse
      {
          $this->penjualanService->createTransaction($request->validated());

          return redirect()
              ->route('penjualan.index')
              ->with('success', 'Transaksi penjualan berhasil disimpan.');
      }
  }
  ```

---

### B. Validasi (Form Request)
* Jangan lakukan `$request->validate()` inline di dalam controller jika aturannya panjang.
* Buat kelas terpisah: `php artisan make:request StoreNamaRequest`.
* Selalu gunakan array untuk rules agar lebih terbaca:
  ```php
  namespace App\Http\Requests;

  use Illuminate\Foundation\Http\FormRequest;

  class StorePenjualanRequest extends FormRequest
  {
      public function authorize(): bool
      {
          return true; // Atau panggil policy: $this->user()->can('create', Penjualan::class)
      }

      public function rules(): array
      {
          return [
              'pelanggan_id' => ['required', 'exists:pelanggan,id'],
              'tanggal'      => ['required', 'date'],
              'items'        => ['required', 'array', 'min:1'],
              'items.*.barang_id' => ['required', 'exists:barang,id'],
              'items.*.qty'       => ['required', 'numeric', 'min:1'],
              'items.*.harga'     => ['required', 'numeric', 'min:0'],
          ];
      }
  }
  ```

---

### C. Logika Bisnis & Database Transactions (Services / Actions)
* Setiap proses yang melibatkan modifikasi banyak tabel (misal: simpan penjualan -> potong stok -> buat jurnal akuntansi) **WAJIB** dibungkus dalam `DB::transaction()`.
* **Contoh Standar**:
  ```php
  namespace App\Services;

  use App\Models\Penjualan;
  use Illuminate\Support\Facades\DB;
  use Exception;

  class PenjualanService
  {
      public function createTransaction(array $data): Penjualan
      {
          return DB::transaction(function () use ($data) {
              $penjualan = Penjualan::create([
                  'no_faktur'    => $this->generateInvoiceNumber(),
                  'pelanggan_id' => $data['pelanggan_id'],
                  'tanggal'      => $data['tanggal'],
                  'total'        => 0,
              ]);

              $total = 0;
              foreach ($data['items'] as $item) {
                  $subtotal = $item['qty'] * $item['harga'];
                  $total += $subtotal;

                  $penjualan->items()->create([
                      'barang_id' => $item['barang_id'],
                      'qty'       => $item['qty'],
                      'harga'     => $item['harga'],
                      'subtotal'  => $subtotal,
                  ]);

                  // Potong Stok
                  app(StockService::class)->deductStock($item['barang_id'], $item['qty']);
              }

              $penjualan->update(['total' => $total]);

              // Catat Jurnal Keuangan / Akuntansi
              app(AccountingService::class)->recordSaleJournal($penjualan);

              return $penjualan;
          });
      }
  }
  ```

---

### D. Eloquent Models
1. **Hindari Masalah N+1 Query**:
   * Selalu gunakan Eager Loading `with()` saat mengambil relasi.
   * Contoh: `Penjualan::with(['pelanggan', 'items.barang'])->paginate(15);`
2. **Casts & Scopes**:
   * Gunakan `$casts` untuk tanggal, boolean, desimal, dan PHP Enum.
   * Gunakan Local Scopes untuk query yang sering diulang:
     ```php
     // Model
     public function scopeActive(Builder $query): void
     {
         $query->where('status', 'active');
     }
     
     // Pemanggilan
     $users = User::active()->get();
     ```
3. **Mass Assignment**:
   * Gunakan `$fillable` secara eksplisit untuk menjaga keamanan atribut.

---

### E. Penamaan & Konvensi PHP (PHP 8.4+)
* **Class Names**: PascalCase (cth: `PenjualanController`, `HargaSupplierService`).
* **Method Names**: camelCase (cth: `getLatestPrice()`, `calculateTax()`).
* **Database Columns & Tables**: snake_case (cth: `harga_supplier`, `no_faktur`, `created_at`).
* **Route Names**: kebab-case atau dot notation (cth: `data-master.salesman.index` atau `penjualan.store`).
* **Enums**: PascalCase dengan TitleCase keys:
  ```php
  namespace App\Enums;

  enum StatusTransaksi: string
  {
      case Draft = 'draft';
      case Approved = 'approved';
      case Rejected = 'rejected';
      case Completed = 'completed';
  }
  ```
* **Constructor Promotion**: Gunakan PHP 8 constructor promotion:
  ```php
  public function __construct(
      public readonly PenjualanService $penjualanService,
      public readonly StockService $stockService
  ) {}
  ```
* **Strict Types & Return Types**: Wajib tentukan tipe data parameter dan return type di setiap fungsi/method:
  ```php
  public function calculateDiscount(float $total, float $percentage): float
  {
      return $total * ($percentage / 100);
  }
  ```

---

### F. View & Frontend (Blade & Tailwind CSS)
1. **Struktur Blade**:
   * Simpan view per modul: `resources/views/{modul}/{submodul}/...` (cth: `resources/views/marketing/penjualan/index.blade.php`).
2. **Komponen Reusable**:
   * Pisahkan card, modal, badge status, tabel header ke Blade Components (`<x-badge>`, `<x-button>`, `<x-card>`).
3. **Icons**:
   * Gunakan standar **Tabler Icons SVG** dengan spesifikasi:
     * `viewBox="0 0 24 24"`
     * `fill="none"`
     * `stroke="currentColor"`
     * `stroke-width="1.8"`
     * `stroke-linecap="round"`
     * `stroke-linejoin="round"`
     * Ukuran konsisten via kelas Tailwind: `w-5 h-5` atau `w-4 h-4` dengan `shrink-0`.
4. **Data Formatting**:
   * Lakukan format mata uang (Rupiah), tanggal (Carbon) di Model Accessor / Presenter, jangan buat kalkulasi berat di dalam Blade.

---

## 4. Keamanan & Performa (Security & Performance)

* **Otorisasi**: Selalu gunakan Laravel Policies / Gates sebelum mengizinkan aksi edit/hapus (`$this->authorize('update', $transaksi)`).
* **Hindari Raw Queries yang Rawan SQL Injection**: Selalu gunakan parameter bindings jika terpaksa menggunakan `DB::raw()`.
* **Database Indexing**: Tambahkan index di migration untuk foreign keys dan kolom yang sering dicari (`$table->index('no_faktur')`, `$table->index('tanggal')`).
* **Chunking untuk Data Besar**: Saat memproses ribuan data (misal: laporan akhir tahun atau sinkronisasi saldo), gunakan `lazy()` atau `chunkById()` untuk menghemat RAM.

---

## 5. Standar Formatting Kode (Laravel Pint)

Sebelum commit atau menyelesaikan perubahan PHP, jalankan format kode otomatis:
```bash
vendor/bin/pint --dirty --format agent
```

---

## 6. Checklist Pembuatan Fitur Baru (Feature Workflow)

- [ ] 1. **Migration**: Buat tabel dengan tipe data tepat, foreign keys, dan index.
- [ ] 2. **Model**: Definisikan `$fillable`, `$casts`, dan relasi (relationships).
- [ ] 3. **Form Request**: Buat validasi input (`Store...Request`, `Update...Request`).
- [ ] 4. **Service / Action**: Tulis logika bisnis & database transaction di Service Class.
- [ ] 5. **Controller**: Hubungkan Request -> Service -> View/Response.
- [ ] 6. **Blade View**: Gunakan komponen standar, layout responsive, dan Tabler Icons.
- [ ] 7. **Feature Test**: Buat automated test dengan `php artisan make:test --phpunit NamaTest`.
- [ ] 8. **Code Formatting**: Jalankan `vendor/bin/pint`.
