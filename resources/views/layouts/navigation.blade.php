
<aside id="primary-sidebar" class="ka-sidebar" :class="{ 'ka-sidebar-open': sidebarOpen }">

    <div class="ka-brand">
        <a href="{{ route('dashboard') }}" class="ka-brand-link" aria-label="KA-AGRI FARM dashboard">
            <div class="ka-brand-logo">
                <x-application-logo />
            </div>

            <div class="ka-brand-text">
                <span>KA-AGRI FARM</span>
                <small>Farm Management</small>
            </div>
        </a>

        <button type="button"
            class="ka-sidebar-toggle"
            :class="{ 'ka-sidebar-toggle-collapsed': sidebarCollapsed }"
            @click="sidebarCollapsed = !sidebarCollapsed; localStorage.setItem('sidebarCollapsed', sidebarCollapsed)"
            :aria-label="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            :aria-expanded="!sidebarCollapsed">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </button>
    </div>

    <nav class="ka-sidebar-nav" aria-label="Primary navigation" tabindex="0">

        <div class="ka-nav-group">

            <a href="{{ route('dashboard') }}"
                class="ka-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                <x-nav-icon name="dashboard" />
                <span>Dashboard</span>
            </a>

        </div>

        <div class="ka-nav-section">
            <span class="ka-nav-heading">INVENTORY</span>

            <a href="{{ route('products.index') }}"
                class="ka-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                @if (request()->routeIs('products.*')) aria-current="page" @endif>
                <x-nav-icon name="products" />
                <span>Products</span>
            </a>

            <a href="{{ route('product-batches.index') }}"
                class="ka-nav-link {{ request()->routeIs('product-batches.*') ? 'active' : '' }}"
                @if (request()->routeIs('product-batches.*')) aria-current="page" @endif>
                <x-nav-icon name="batches" />
                <span>Product Batches</span>
            </a>

            <a href="{{ route('stock-movements.index') }}"
                class="ka-nav-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}"
                @if (request()->routeIs('stock-movements.*')) aria-current="page" @endif>
                <x-nav-icon name="movements" />
                <span>Stock Movements</span>
            </a>

            <a href="{{ route('inventory-alerts.index') }}"
                class="ka-nav-link {{ request()->routeIs('inventory-alerts.*') ? 'active' : '' }}"
                @if (request()->routeIs('inventory-alerts.*')) aria-current="page" @endif>
                <x-nav-icon name="alerts" />
                <span>Inventory Alerts</span>
            </a>
        </div>

        <div class="ka-nav-section">
            <span class="ka-nav-heading">TRANSACTIONS</span>

            <a href="{{ route('sales.index') }}"
                class="ka-nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}"
                @if (request()->routeIs('sales.*')) aria-current="page" @endif>
                <x-nav-icon name="sales" />
                <span>Sales</span>
            </a>

            <a href="{{ route('purchases.index') }}"
                class="ka-nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}"
                @if (request()->routeIs('purchases.*')) aria-current="page" @endif>
                <x-nav-icon name="purchases" />
                <span>Purchases</span>
            </a>

            <a href="{{ route('payments.index') }}"
                class="ka-nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}"
                @if (request()->routeIs('payments.*')) aria-current="page" @endif>
                <x-nav-icon name="payments" />
                <span>Payments</span>
            </a>
        </div>

        <div class="ka-nav-section">
            <span class="ka-nav-heading">MASTER DATA</span>

            <a href="{{ route('categories.index') }}"
                class="ka-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                @if (request()->routeIs('categories.*')) aria-current="page" @endif>
                <x-nav-icon name="categories" />
                <span>Categories</span>
            </a>

            <a href="{{ route('units.index') }}"
                class="ka-nav-link {{ request()->routeIs('units.*') ? 'active' : '' }}"
                @if (request()->routeIs('units.*')) aria-current="page" @endif>
                <x-nav-icon name="units" />
                <span>Units</span>
            </a>

            <a href="{{ route('suppliers.index') }}"
                class="ka-nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}"
                @if (request()->routeIs('suppliers.*')) aria-current="page" @endif>
                <x-nav-icon name="suppliers" />
                <span>Suppliers</span>
            </a>

            <a href="{{ route('customers.index') }}"
                class="ka-nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                @if (request()->routeIs('customers.*')) aria-current="page" @endif>
                <x-nav-icon name="customers" />
                <span>Customers</span>
            </a>
        </div>

        <div class="ka-nav-section">
            <span class="ka-nav-heading">REPORTS</span>

            <a href="{{ route('reports.index') }}"
                class="ka-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                @if (request()->routeIs('reports.*')) aria-current="page" @endif>
                <x-nav-icon name="reports" />
                <span>Reports & Analytics</span>
            </a>
        </div>

        @if(auth()->user()->role === 'admin')
            <div class="ka-nav-section">
                <span class="ka-nav-heading">ADMINISTRATION</span>

                <a href="{{ route('users.index') }}"
                    class="ka-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                    @if (request()->routeIs('users.*')) aria-current="page" @endif>
                    <x-nav-icon name="users" />
                    <span>User Management</span>
                </a>
            </div>
        @endif

    </nav>

    <div class="ka-sidebar-footer">

        <a href="{{ route('profile.edit') }}"
            class="ka-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
            @if (request()->routeIs('profile.*')) aria-current="page" @endif>
            <x-nav-icon name="profile" />
            <span>Profile Settings</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="ka-nav-link ka-logout">
                <x-nav-icon name="logout" />
                <span>Logout</span>
            </button>
        </form>

    </div>
</aside>

<div
    class="ka-sidebar-overlay"
    x-show="sidebarOpen"
    @click="sidebarOpen = false; $refs.mobileMenu.focus()"
    x-transition
    aria-hidden="true"
></div>
