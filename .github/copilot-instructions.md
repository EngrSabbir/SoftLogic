# NUB HRMS - Copilot Instructions

## Project Overview

NUB HRMS is a Laravel 12 + Livewire + Flux HR management system. It manages companies, employees, contracts, departments, designations, payrolls, and payments. The application uses multi-tenancy via company context stored in session.

## Architecture Patterns

### Multi-Tenancy via Session Context
- **Key Pattern**: All protected resources are filtered by `company_id` stored in session
- **Location**: `app/Http/Middleware/HasCompanyContext.php`
- **Usage**: Applied via `company.context` middleware alias in `bootstrap/app.php`
- **Scope Methods**: Models use `scopeInCompany($query)` to automatically filter by session company
  - Example: `Payroll::inCompany()` in `app/Models/Payroll.php`
- **Flow**: User selects company → `company_id` stored in session → all subsequent queries filtered automatically

### Livewire Components
- **Location**: `app/Livewire/Admin/` organized by resource (Companies, Employees, Departments, etc.)
- **Pattern**: Each resource has `Index.php` (list), `Create.php` (form), `Edit.php` (form) components
- **Views**: Located at `resources/views/livewire/admin/{resource}/` matching component structure
- **Data Binding**: Use `#[Validate]` attributes for form validation
- **Rendering**: Components return `view('livewire.admin.{resource}.{action}')`

### Routing Convention
```php
Route::prefix('{resource}')->name('{resource}.')->group(function () {
    Route::get('/', Admin\{Resource}\Index::class)->name('index');
    Route::get('/create', Admin\{Resource}\Create::class)->name('create');
    Route::get('/{id}/edit', Admin\{Resource}\Edit::class)->name('edit');
});
```
- Routes are prefixed with middleware groups (e.g., `auth`, `verified`, `company.context`)
- Route names use lowercase resource names: `route('payrolls.index')`
- Show routes use pattern: `Route::get('/{id}', Admin\{Resource}\Show::class)->name('show');`

### Model Relationships
- **Key Models**: User, Company, Employee, Department, Designation, Contract, Payroll, Salary, Payment
- **Scopes**: Use `inCompany()` scope on models that need multi-tenancy filtering
- **Relationships**: Defined as typed properties with return types, e.g., `public function company(): BelongsTo`
- **Example Structure**: `Employee` → `Designation` → `Department` → `Company`

### Views & UI
- **Template Engine**: Blade with Livewire components embedded
- **UI Library**: Flux (Livewire's component library - `livewire/flux` v2.9.0)
- **Available Flux Components**: `flux:heading`, `flux:subheading`, `flux:separator`, `flux:button`, `flux:navlist.*`
- **NOT Available**: `flux::table`, `flux::card` - use HTML + Tailwind instead
- **Table Pattern**: Use HTML `<table>` with Tailwind styling
  - Example: See `resources/views/livewire/admin/companies/index.blade.php`
  - Structure: `<table>` → `<thead>` → `<tr>` → `<th>` for headers; `<tbody>` → `<tr>` → `<td>` for data
  - Styling: Apply Tailwind classes (`border-b`, `divide-y`, `hover:bg-gray-50`, etc.)
- **Card/Box Pattern**: Use plain `<div>` with Tailwind border/background classes instead of `flux:card`
- **Layout**: `resources/views/components/layouts/app.blade.php` with sidebar at `app/sidebar.blade.php`
- **Current User Company**: Access via session: `session('company_id')`

## Common Development Tasks

### Adding a New Resource Module
1. Create migration in `database/migrations/` following date-prefixed naming: `YYYY_MM_DD_HHMMSS_create_{resource}s_table.php`
2. Create Model in `app/Models/{Resource}.php` with relationships and `inCompany()` scope if multi-tenant
3. Create Livewire components: `app/Livewire/Admin/{Resources}/Index.php|Create.php|Edit.php`
4. Create Blade views: `resources/views/livewire/admin/{resources}/{action}.blade.php`
5. Add routes in `routes/web.php` within the `company.context` middleware group
6. Add sidebar navigation in `resources/views/components/layouts/app/sidebar.blade.php`

### Running Tests
```bash
php artisan test  # Run all tests with Pest
php artisan test --filter TestClassName  # Run specific test
```
- Test files located in `tests/Feature/` and `tests/Unit/`
- Uses Pest PHP test framework with Laravel plugin

### Database
```bash
php artisan migrate  # Run pending migrations
php artisan migrate:fresh --seed  # Reset DB and run seeders
php artisan tinker  # Interactive shell for testing queries
```
- Migrations stored in `database/migrations/`
- Seeders in `database/seeders/`
- Models auto-namespaced to `App\Models`

### Development Server
```bash
php artisan serve  # Start dev server on http://127.0.0.1:8000
npm run dev  # Build assets (Vite)
```

## Key Files Reference

| File | Purpose |
|------|---------|
| `routes/web.php` | All HTTP routes; note middleware groups and naming patterns |
| `app/Http/Middleware/HasCompanyContext.php` | Multi-tenancy enforcement via session |
| `bootstrap/app.php` | Middleware aliases and app bootstrap config |
| `app/Models/` | Eloquent models with scopes and relationships |
| `app/Livewire/Admin/` | Component hierarchy matching route/resource structure |
| `resources/views/livewire/admin/` | Blade templates for Livewire components |
| `resources/views/components/layouts/app/` | Layout components and sidebar |
| `config/auth.php` | Authentication config (Fortify guards) |

## Critical Patterns to Preserve

1. **Always use `inCompany()` scope** on multi-tenant model queries to prevent data leakage
2. **Route name casing**: Use lowercase with dots, e.g., `payrolls.index` not `Payrolls.Index`
3. **Livewire class casing**: Class names PascalCase (Show, Index, Create) but lowercase in route paths
4. **Session validation**: Check `company_id` exists in session before allowing company-scoped operations
5. **Validation**: Use Livewire's `#[Validate]` attributes on component properties, not separate validate() methods

## Dependencies & Versions

- PHP: ^8.2
- Laravel: ^12.0
- Livewire: ^2.x (with Flux v2.9.0)
- Volt: ^1.7.0 (for Volt components)
- DomPDF: ^3.1 (for PDF generation in payslips)
- Fortify: ^1.30 (authentication scaffolding)

## Known Issues & Solutions

- **Route not defined errors**: Check route names use lowercase and match sidebar references
- **Undefined company_id in session**: Verify `company.context` middleware is applied; redirect to company selection if missing
- **Mass assignment errors**: Add properties to model's `$fillable` array
- **PDF generation fails**: Ensure view path exists and DomPDF config is correct in `config/mail.php`
- **Component not found (flux::table, flux::card)**: Flux v2.9.0 doesn't include table or card components; use HTML `<table>` with Tailwind or plain `<div>` with Tailwind styling instead
