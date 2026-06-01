<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --brand: #5d1c2a; --brand-hover: #7a2438; --brand-light: #f5e6ea; }

body { background: #f5f5f5; font-family: 'DM Sans', sans-serif; }
        /* Sidebar */
        .sidebar {
            width: 220px; background: #fff;
            border-right: 1px solid #e5e7eb;
            position: fixed; top: 0; left: 0;
            height: 100vh; overflow-y: auto;
            z-index: 1045; display: flex; flex-direction: column;
            transition: transform .25s ease;
        }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
        }
        .sidebar-brand { padding: 16px; border-bottom: 1px solid #e5e7eb; text-align: center; }
        .sidebar-brand img { width: 100%; height: 120px; object-fit: contain; display: block; }
        .sidebar-menu { padding: 12px 0; flex: 1; }
        .menu-label { font-size: 10px; color: #999; font-weight: 700; padding: 8px 16px 4px; text-transform: uppercase; }
        .menu-item { display: flex; align-items: center; gap: 10px; padding: 9px 16px; color: var(--brand); text-decoration: none; font-size: 13px; font-weight: 500; }
        .menu-item:hover, .menu-item.active { background: var(--brand-light); border-radius: 6px; margin: 0 8px; padding: 9px 8px; }
        .menu-item i { width: 16px; text-align: center; }
        .sidebar-footer { padding: 16px; border-top: 1px solid #e5e7eb; }
        .sidebar-footer form button { background: none; border: none; color: var(--brand); cursor: pointer; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px; }

        /* Backdrop */
        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 1044; }
        .sidebar-backdrop.show { display: block; }

        /* Main */
        .main { margin-left: 220px; min-height: 100vh; }
        @media (max-width: 991.98px) { .main { margin-left: 0; } }

        /* Topbar */
        .topbar { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        .topbar h1 { font-size: 17px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .topbar p  { font-size: 12px; color: #888; margin: 0; }
        .hamburger { display: none; background: none; border: none; color: var(--brand); font-size: 20px; cursor: pointer; margin-right: 10px; padding: 0; }
        @media (max-width: 991.98px) { .hamburger { display: inline-block; } }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--brand); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }

        /* Page body */
        .page-body { padding: 24px; display: flex; flex-direction: column; gap: 16px; }
        @media (max-width: 575.98px) { .page-body { padding: 14px; } }

        /* Alerts */
        .alert-success { background: #d1fae5; color: #065f46; padding: 10px 16px; border-radius: 8px; font-size: 13px; border: none; }
        .alert-error   { background: #fee2e2; color: #991b1b; padding: 10px 16px; border-radius: 8px; font-size: 13px; }

        /* ── Filter Bar (matches Production) ── */
        .filter-bar {
            background: #fff;
            border-radius: 10px;
            padding: 14px 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        .search-wrap {
            flex: 1; min-width: 200px; position: relative;
        }
        .search-wrap i {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            color: #aaa; font-size: 13px; pointer-events: none;
        }
        .search-wrap input {
            padding-left: 34px; border-radius: 8px;
            border: 1px solid #e5e7eb; font-size: 13px;
            height: 38px; width: 100%;
        }
        .search-wrap input:focus {
            outline: none; border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(93,28,42,0.08);
        }
        .filter-select {
            height: 38px; border-radius: 8px;
            border: 1px solid #e5e7eb; font-size: 13px;
            padding: 0 32px 0 12px; color: #374151; min-width: 150px;
            appearance: none;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23999' d='M6 8L1 3h10z'/%3E%3C/svg%3E") no-repeat right 12px center #fff;
        }
        .filter-select:focus {
            outline: none; border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(93,28,42,0.08);
        }
        .btn-filter {
            background: var(--brand); color: #fff; border: none;
            border-radius: 8px; height: 38px; padding: 0 20px;
            font-size: 13px; font-weight: 600;
            display: inline-flex; align-items: center; gap: 6px;
            cursor: pointer; white-space: nowrap; text-decoration: none;
        }
        .btn-filter:hover { background: var(--brand-hover); color: #fff; }
        .btn-clear {
            font-size: 13px; color: #888; text-decoration: none;
            white-space: nowrap; background: none; border: none; cursor: pointer;
        }

        /* ── Customers Card (matches Production wo-card) ── */
        .wo-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        .wo-card-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 20px; border-bottom: 1px solid #f3f4f6;
        }
        .wo-card-header h3 {
            font-size: 14px; font-weight: 700; color: #1a1a1a; margin: 0;
            display: flex; align-items: center; gap: 8px;
        }

        /* ── Table (matches Production) ── */
        table { font-size: 13px; }
        th { font-size: 11px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
        td { vertical-align: middle; }
        .table > :not(caption) > * > * { padding: 13px 16px; }
        .table thead > * > * { padding: 10px 16px; background: #f9fafb; }
        .empty-state { text-align: center; color: #aaa; font-size: 13px; padding: 30px; }

        /* Buttons */
        .btn-brand  { background: var(--brand); color: #fff; border: none; font-weight: 600; }
        .btn-brand:hover { background: var(--brand-hover); color: #fff; }
        .btn-edit   { background: #fff3cd; color: #856404; border: none; border-radius: 6px; }
        .btn-delete { background: #fee2e2; color: #991b1b; border: none; border-radius: 6px; }
        .btn-cancel { background: #f5f5f5; color: #555; border: none; cursor: pointer; border-radius: 6px; padding: 8px 16px; font-size: 13px; font-weight: 600; }

        /* Mobile cards */
        .mobile-cards { display: none; }
        @media (max-width: 575.98px) {
            .desktop-table { display: none; }
            .mobile-cards  { display: block; padding: 12px; }
        }
        .dc { background: #fff; border: 1px solid #f0f0f0; border-radius: 8px; padding: 14px; margin-bottom: 10px; font-size: 13px; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
        .dc-name  { font-weight: 700; font-size: 14px; color: var(--brand); text-decoration: none; }
        .dc-label { font-size: 11px; color: #888; font-weight: 600; display: block; }
        .dc-value { color: #333; }

        /* Pagination */
        .pagination-container { padding: 12px 20px; }
        .pagination-container nav > div:first-child { display: none !important; }
        .pagination-container nav p { display: none !important; }
        .pagination-container nav div:last-child {
    justify-content: flex-end !important;
    display: flex; gap: 6px;
}
.pagination-container a, .pagination-container span {
    padding: 6px 14px; border-radius: 6px; font-size: 14px;
    border: 1px solid #e5e7eb; color: var(--brand); text-decoration: none;
}
.pagination-container .active span {
    background: var(--brand); color: #fff; border-color: var(--brand);
}
        /* Modal */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 1050; align-items: center; justify-content: center; padding: 16px; }
        .modal-overlay.active { display: flex; }
        .modal-box { background: #fff; border-radius: 10px; padding: 20px 24px; width: 100%; max-width: 380px; box-shadow: 0 4px 24px rgba(0,0,0,.13); max-height: 90vh; overflow-y: auto; }
        .modal-box h3 { font-size: 14px; font-weight: 700; margin-bottom: 14px; color: #1a1a1a; }
        .form-group { margin-bottom: 10px; }
        .form-group label { display: block; font-size: 11px; font-weight: 600; color: #555; margin-bottom: 4px; }
        .form-group input { width: 100%; padding: 7px 10px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 13px; outline: none; box-sizing: border-box; height: 34px; }
        .form-group input:focus { border-color: var(--brand); }
        .modal-footer-row { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; flex-wrap: wrap; }
    </style>
</head>
<body>

<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-brand"><a href="/admin/dashboard"><img src="/img/logo.jpg" alt="Renzian's Handcraft"></a></div>
    <nav class="sidebar-menu">
        <div class="menu-label">Main</div>
        <a href="/admin/dashboard" class="menu-item"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <div class="menu-label">Transactions</div>
        <a href="/admin/orders" class="menu-item"><i class="fa-solid fa-clipboard-list"></i> Orders</a>
        <a href="/admin/production" class="menu-item"><i class="fa-solid fa-gears"></i> Production</a>
        <a href="/admin/payments" class="menu-item"><i class="fa-solid fa-credit-card"></i> Payments</a>
        <a href="/admin/deliveries" class="menu-item"><i class="fa-solid fa-truck"></i> Deliveries</a>
        <div class="menu-label">Management</div>
        <a href="/admin/customers" class="menu-item active"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="/admin/products" class="menu-item"><i class="fa-solid fa-basket-shopping"></i> Products</a>
        <a href="/admin/inventory" class="menu-item"><i class="fa-solid fa-boxes-stacked"></i> Inventory</a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="/logout">
            @csrf
            <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div style="display:flex;align-items:center;">
            <button class="hamburger" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <div>
                <h1>Customers</h1>
                <p>Manage your customers</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <div class="page-body">

        @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        <!-- Filter Bar (matches Production style) -->
        <form method="GET" action="/admin/customers">
            <div class="filter-bar">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search by name, contact, messenger...">
                </div>
                <select name="filter" class="filter-select" onchange="this.form.submit()">
                    <option value="all">All Customers</option>
                    <option value="with_contact"   {{ request('filter') === 'with_contact'   ? 'selected' : '' }}>With Contact</option>
                    <option value="with_messenger" {{ request('filter') === 'with_messenger' ? 'selected' : '' }}>With Messenger</option>
                </select>
                <button type="submit" class="btn-filter">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
                @if($search || request('filter'))
                    <a href="/admin/customers" class="btn-clear">✕ Clear</a>
                @endif
            </div>
        </form>

        <!-- Customers Card (matches Production wo-card style) -->
        <div class="wo-card">
            <div class="wo-card-header">
                <h3><i class="fa-solid fa-list-ul" style="color:#6b7280;"></i> Customer List</h3>
                <button class="btn btn-brand btn-sm" onclick="openAddModal()">
                    <i class="fa-solid fa-plus"></i> Add Customer
                </button>
            </div>

            {{-- Desktop/Tablet: scrollable table --}}
            <div class="desktop-table table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Contact Number</th>
                            <th>Messenger Account</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $i => $customer)
                        <tr>
                            <td>{{ $customers->firstItem() + $i }}</td>
                            <td>
                                <a href="{{ route('admin.customers.show', $customer->UserID) }}"
                                   style="color:var(--brand);font-weight:700;text-decoration:none;">
                                    {{ $customer->Name }}
                                </a>
                            </td>
                            <td>{{ $customer->ContactNumber ?? '—' }}</td>
                            <td>{{ $customer->MessengerAccount ?? '—' }}</td>
                            <td>{{ $customer->Address ?? '—' }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-edit btn-sm"
                                        onclick="openEditModal(
                                            {{ $customer->UserID }},
                                            '{{ addslashes($customer->Name) }}',
                                            '{{ addslashes($customer->ContactNumber) }}',
                                            '{{ addslashes($customer->MessengerAccount) }}',
                                            '{{ addslashes($customer->Address) }}'
                                        )">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form method="POST" action="/admin/customers/{{ $customer->UserID }}" onsubmit="return confirm('Delete this customer?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-delete btn-sm" type="submit"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fa-solid fa-inbox" style="font-size:28px; display:block; margin-bottom:8px; opacity:0.3;"></i>
                                No customers found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile: card layout --}}
            <div class="mobile-cards">
                @forelse($customers as $i => $customer)
                <div class="dc">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                        <a href="{{ route('admin.customers.show', $customer->UserID) }}" class="dc-name">
                            {{ $customer->Name }}
                        </a>
                        <span style="font-size:11px;color:#aaa;">#{{ $customers->firstItem() + $i }}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;">
                        <div><span class="dc-label">Contact</span><span class="dc-value">{{ $customer->ContactNumber ?? '—' }}</span></div>
                        <div><span class="dc-label">Messenger</span><span class="dc-value">{{ $customer->MessengerAccount ?? '—' }}</span></div>
                        <div><span class="dc-label">Address</span><span class="dc-value">{{ $customer->Address ?? '—' }}</span></div>
                    </div>
                    <div style="display:flex;gap:8px;justify-content:flex-end;">
                        <button class="btn btn-sm btn-edit"
                            onclick="openEditModal(
                                {{ $customer->UserID }},
                                '{{ addslashes($customer->Name) }}',
                                '{{ addslashes($customer->ContactNumber) }}',
                                '{{ addslashes($customer->MessengerAccount) }}',
                                '{{ addslashes($customer->Address) }}'
                            )">
                            <i class="fa-solid fa-pen"></i> Edit
                        </button>
                        <form method="POST" action="/admin/customers/{{ $customer->UserID }}" onsubmit="return confirm('Delete this customer?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-delete" type="submit"><i class="fa-solid fa-trash"></i> Delete</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="empty-state">No customers found.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                {{ $customers->withQueryString()->links() }}
            </div>
        </div>

    </div>
</div>

<!-- Add Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal-box">
        <h3><i class="fa-solid fa-user-plus"></i> Add Customer</h3>
        <form method="POST" action="/admin/customers">
            @csrf
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required placeholder="e.g. Juan Dela Cruz">
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact_number" placeholder="e.g. 09123456789">
            </div>
            <div class="form-group">
                <label>Messenger Account</label>
                <input type="text" name="messenger_account" placeholder="e.g. facebook.com/juan">
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" id="addAddress" placeholder="e.g. 123 Rizal St, Davao City">
            </div>
            <div class="modal-footer-row">
                <button type="button" class="btn-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn btn-brand btn-sm px-3">Save Customer</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <h3><i class="fa-solid fa-pen"></i> Edit Customer</h3>
        <form method="POST" id="editForm">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" id="editName" required>
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact_number" id="editContact">
            </div>
            <div class="form-group">
                <label>Messenger Account</label>
                <input type="text" name="messenger_account" id="editMessenger">
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" id="editAddress" placeholder="e.g. 123 Rizal St, Davao City">
            </div>
            <div class="modal-footer-row">
                <button type="button" class="btn-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn btn-brand btn-sm px-3">Update Customer</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarBackdrop').classList.toggle('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarBackdrop').classList.remove('show');
    }
    function openAddModal() { document.getElementById('addModal').classList.add('active'); }

    function openEditModal(id, name, contact, messenger, address) {
        document.getElementById('editName').value      = name;
        document.getElementById('editContact').value   = contact;
        document.getElementById('editMessenger').value = messenger;
        document.getElementById('editAddress').value   = address;
        document.getElementById('editForm').action     = '/admin/customers/' + id;
        document.getElementById('editModal').classList.add('active');
    }
    function closeModals() {
        document.querySelectorAll('.modal-overlay').forEach(m => m.classList.remove('active'));
    }
</script>

</body>
</html>