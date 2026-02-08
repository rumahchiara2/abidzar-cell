# CodeIgniter UMKM Management System - AI Agent Instructions

## Project Overview
**Kasirku** is a CodeIgniter 3-based POS/Inventory system for UMKM (small business) management. The system tracks employees, products, and transactions with a role-based access model.

### Architecture
- **Framework**: CodeIgniter 3 (PHP 5.6+ required)
- **Database**: MySQL 8.0+ (table prefix: `tbl_`)
- **Session Management**: User authentication via employee table (`tbl_pegawai`)
- **Frontend**: Bootstrap-based responsive UI with jQuery + DataTables
- **Key Modules**: Auth (login/logout), Dashboard (sales charts), Employees (Pegawai), Products, Transactions, Categories (Jenis Produk)

## Code Structure Patterns

### MVC Organization
```
application/
├── controllers/     # Route handlers (Auth.php, Main.php, Modal.php, Transaksi.php)
├── models/          # Database logic (Pegawai.php, Product_model.php, Transaksi_model.php)
└── views/           # Template files (auth/, main/, lib/)
```

### Naming Conventions
- **Models**: Extend `CI_Model`, use singular names with suffix pattern (e.g., `Product_model`)
- **Controllers**: Extend `CI_Controller`, PascalCase names
- **Database Tables**: Prefix with `tbl_` (e.g., `tbl_pegawai`, `tbl_product`, `tbl_cart`)
- **Views**: Subdirectory organization by feature (e.g., `main/pegawai/`, `auth/`)

## Critical Workflows

### Authentication Flow
1. Default controller: `Auth` (routes.php: `$route['default_controller'] = 'auth'`)
2. Login validation in `Auth::login()` uses `form_validation` library
3. Session data stored: `logged_in`, `username`, `id_pegawai`
4. Protected controllers check: `if ($this->session->userdata('logged_in') == false) redirect('auth')`
5. Password hashing: Uses `password_verify()` with bcrypt

### Role-Based Access Control (RBAC)
System implements three distinct roles in `tbl_pegawai.role` field:

**Roles & Permissions:**
- **Admin**: Manage users (create/edit), assign roles. Cannot make transactions.
- **Owner**: Manage products (add/edit/delete), view transaction history. Cannot make transactions.
- **Cashier**: Handle all transactions. Cannot add/edit/delete products.

**Implementation:**
1. Load Role library in controller: `$this->load->library('Role')`
2. Check role in constructor: `$this->role->require_role('admin')` (blocks non-admin users)
3. Check permission: `$this->role->require_permission('manage_products')`
4. Get current role: `$role = $this->role->get_user_role()` or use helper: `user_role()`
5. Convenience checks: `$this->role->is_admin()`, `$this->role->is_owner()`, `$this->role->is_cashier()`

**Example in Controller:**
```php
public function __construct() {
    parent::__construct();
    $this->load->library('Role');
    // Only allow owners to manage products
    $this->role->require_role('owner');
}

public function edit_product($id) {
    // Permission already checked in constructor
    // Proceed with product edit logic
}
```

### Modal Loading Pattern
- Dedicated `Modal` controller handles AJAX requests
- All modal methods check: `if($this->input->is_ajax_request())` before rendering
- Non-AJAX requests return 404 (`show_404()`)
- Example: `modal/add_pegawai` → loads `views/main/pegawai/add_pegawai`

### Database Query Builder
Models use `$this->db` Query Builder patterns:
```php
$this->db->select('*');
$this->db->from('tbl_product');
$this->db->join('tbl_jenis_product', 'condition', 'left');
$this->db->where('id_product', $id);
$query = $this->db->get();
return $query->row();  // Single result
// OR
return $query->result();  // Multiple results
```

### File Uploads
Product images stored in `assets/images/products/`. Deletion cleans up files:
```php
if (file_exists("./assets/images/products/".$result['foto'])) {
    unlink("./assets/images/products/".$result['foto']);
}
```

## Routing Reference
Key route patterns (application/config/routes.php):
- `dashboard` → Main::index (chart data, sales summary)
- `pegawai` → Main::pegawai (employee list with DataTables)
- `produk` → Main::produk (product management)
- `produk/(:num)` → Main::show_produk/$1 (product details)
- `jenis_produk` → Main::jenis_produk (product categories)
- `pegawai/add`, `produk/add` → Modal::add_pegawai, add_produk (AJAX forms)

## Form Validation
Uses CodeIgniter's built-in validation library:
```php
$this->form_validation->set_rules('field_name', 'Display Name', 'trim|required|rule1|rule2');
if ($this->form_validation->run() == false) {
    // Handle errors with validation_errors()
}
```

## Frontend Dependencies
- **jQuery 3.3.1**: Core DOM manipulation and AJAX
- **DataTables**: Table sorting/filtering/pagination
- **Bootstrap 4**: Responsive grid and components
- **SweetAlert**: User notifications and alerts
- **Font Awesome**: Icon library
- **Chart.js**: Dashboard sales charts

## Development Conventions

### Avoid These Patterns
- Direct SQL queries (use Query Builder)
- Loading views in model constructors (only in controllers)
- Mixing HTML/CSS/JS in views without separation
- Committing without sanitizing database credentials in `config/database.php`

### New Feature Template
1. Create model method in `models/Feature_model.php` extending `CI_Model`
2. Create controller method in `controllers/Feature.php` extending `CI_Controller`
3. Check session in constructor: `if (!$this->session->userdata('logged_in')) redirect('auth')`
4. Validate input with `form_validation` library
5. Use Query Builder for DB operations
6. Load views with data: `$this->load->view('feature/template', $data)`
7. For AJAX modals, create in `Modal.php` with `is_ajax_request()` check

### Database Operations
Always use `$this->db` Query Builder, never raw SQL queries in controllers/models (SQL is in `arsanapa_umkm.sql` schema only).

## Key Files to Reference
- [Routes configuration](application/config/routes.php) - URL mappings
- [Auth controller](application/controllers/Auth.php) - Login flow, password validation
- [Main controller](application/controllers/Main.php) - Dashboard, CRUD operations
- [Product model](application/models/Product_model.php) - Database patterns
- [Role library](application/libraries/Role.php) - RBAC implementation
- [Database config](application/config/database.php) - Connection settings (DO NOT commit credentials)
