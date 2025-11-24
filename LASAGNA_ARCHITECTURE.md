# 🍝 Lasagna Code Architecture - GreenFund

Struktur proyek telah direfactor menggunakan **Lasagna Code Architecture** dengan pemisahan concern yang jelas menjadi beberapa layer.

## 📚 Struktur Layer

```
┌─────────────────────────────────────────────────────────┐
│           HTTP CONTROLLER LAYER (API)                    │
│  ├─ TreeApiController                                    │
│  ├─ DonationApiController                                │
│  └─ UserApiController                                    │
└────────────────┬────────────────────────────────────────┘
                 │
┌────────────────▼────────────────────────────────────────┐
│        REQUEST/VALIDATION LAYER                         │
│  ├─ StoreTreeRequest                                     │
│  ├─ UpdateTreeRequest                                    │
│  └─ StoreDonationRequest                                 │
└────────────────┬────────────────────────────────────────┘
                 │
┌────────────────▼────────────────────────────────────────┐
│        SERVICE LAYER (Business Logic)                    │
│  ├─ TreeService                                          │
│  ├─ DonationService                                      │
│  └─ UserService                                          │
└────────────────┬────────────────────────────────────────┘
                 │
┌────────────────▼────────────────────────────────────────┐
│      REPOSITORY LAYER (Data Access)                      │
│  ├─ TreeRepository                                       │
│  ├─ DonationRepository                                   │
│  └─ UserRepository                                       │
└────────────────┬────────────────────────────────────────┘
                 │
┌────────────────▼────────────────────────────────────────┐
│           MODEL LAYER (Database)                         │
│  ├─ Tree                                                 │
│  ├─ Donasi                                               │
│  └─ User                                                 │
└─────────────────────────────────────────────────────────┘
```

## 🏗️ Layer Details

### 1. **Controller Layer** (`app/Http/Controllers/Api/`)
- Menangani HTTP requests dan responses
- Menggunakan traits `ApiResponse` untuk response standardisasi
- Mendelegasikan business logic ke Service Layer
- Mengembalikan HTTP responses yang konsisten

**Files:**
- `TreeApiController.php`
- `DonationApiController.php`
- `UserApiController.php`

### 2. **Request/Validation Layer** (`app/Http/Requests/`)
- Validasi input dari user
- Sanitasi data
- Error messages yang user-friendly
- Menggunakan Laravel Form Request

**Files:**
- `StoreTreeRequest.php`
- `UpdateTreeRequest.php`
- `StoreDonationRequest.php`

### 3. **Service Layer** (`app/Services/`)
- Logika bisnis utama
- Mengelola transaksi kompleks
- Mengorkestra beberapa repository
- Business rules dan calculations
- Email handling, file processing

**Files:**
- `TreeService.php` - Mengelola pohon (create, update, delete dengan image handling)
- `DonationService.php` - Mengelola donasi (approve, reject, statistics)
- `UserService.php` - Mengelola user (profile, photo, statistics)

### 4. **Repository Layer** (`app/Repositories/`)
- Data Access Object (DAO) pattern
- Query building dan filtering
- Database operations (CRUD)
- Eager loading relationships
- Counting dan aggregations

**Files:**
- `RepositoryInterface.php` - Contract untuk semua repository
- `TreeRepository.php` - Query tree data
- `DonationRepository.php` - Query donation data
- `UserRepository.php` - Query user data

### 5. **Resource/DTO Layer** (`app/Http/Resources/`)
- Transform model ke JSON response
- Format data untuk API
- Eager loading optimization
- URL generation untuk files

**Files:**
- `TreeResource.php`
- `DonationResource.php`
- `UserResource.php`

### 6. **Traits & Utilities**

#### Traits (`app/Traits/`)
- `ApiResponse.php` - Standardisasi API responses
- `Searchable.php` - Search, filter, sort functionality

#### Helpers (`app/Helpers/`)
- `FileHelper.php` - File operations (store, delete, get URL)
- `CurrencyHelper.php` - Currency formatting dan calculations

### 7. **Service Providers** (`app/Providers/`)
- `RepositoryServiceProvider.php` - Bind repository classes
- `ServiceLayerProvider.php` - Bind service classes dengan dependency injection

## 📝 Data Flow

```
1. HTTP Request
   ↓
2. Controller menerima request
   ↓
3. Request di-validate (FormRequest)
   ↓
4. Controller memanggil Service
   ↓
5. Service mengorkestra Repository
   ↓
6. Repository query ke Database
   ↓
7. Model dikembalikan ke Service
   ↓
8. Service melakukan business logic
   ↓
9. Service mengembalikan hasil ke Controller
   ↓
10. Controller transform model ke Resource
    ↓
11. Resource mengembalikan JSON Response
    ↓
12. ApiResponse trait format response
    ↓
13. HTTP Response dikirim ke client
```

## 🔄 Usage Example

### Creating a Tree

```php
// Controller
public function store(StoreTreeRequest $request, TreeService $treeService)
{
    $tree = $treeService->createTree($request->validated());
    return response()->json(new TreeResource($tree), 201);
}

// Service melakukan:
// 1. Validasi business rules
// 2. Proses image (store)
// 3. Panggil repository untuk create
// 4. Return tree model

// Repository melakukan:
// 1. Database query create
// 2. Return model instance
```

### Getting User Statistics

```php
// Controller
public function statistics(UserService $userService)
{
    $stats = $userService->getUserStatistics($userId);
    return $this->successResponse($stats);
}

// Service melakukan:
// 1. Aggregate data dari repository
// 2. Calculate statistics
// 3. Format dan return
```

## ✅ Benefits

1. **Separation of Concerns** - Setiap layer punya tanggung jawab spesifik
2. **Testability** - Mudah di-test karena layer terpisah
3. **Reusability** - Service bisa digunakan di berbagai controller
4. **Maintainability** - Perubahan di satu layer tidak affect layer lain
5. **Scalability** - Mudah menambah fitur baru
6. **Consistency** - Standardisasi response, validation, error handling
7. **Type Safety** - Type hints di semua layer

## 🚀 Migration Guide

### Register Providers

Update `config/app.php`:

```php
'providers' => [
    // ...
    App\Providers\RepositoryServiceProvider::class,
    App\Providers\ServiceLayerProvider::class,
],
```

### Update Routes

```php
// routes/api.php
Route::apiResource('trees', TreeApiController::class);
Route::apiResource('donations', DonationApiController::class);
Route::apiResource('users', UserApiController::class);

Route::post('donations/{id}/approve', [DonationApiController::class, 'approve']);
Route::post('donations/{id}/reject', [DonationApiController::class, 'reject']);
Route::get('donations/{id}/impact', [DonationApiController::class, 'impact']);
```

## 📦 Dependencies

Services automatically injected via Service Provider:

```php
public function __construct(TreeService $treeService)
{
    // Service dan repositorynya auto-injected
}
```

## 🎯 Next Steps

1. Migrate existing controllers ke API controllers
2. Update routes ke gunakan new controllers
3. Test semua endpoints
4. Add more services (TreeSpeciesService, ProjectService, etc.)
5. Implement Caching layer
6. Add Event/Listener pattern
