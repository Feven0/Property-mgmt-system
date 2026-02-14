<aside class="sidebar">
    <button id="collapse-btn" class="btn btn-link mb-3">
        <i class="fas fa-bars"></i>
    </button>

    <br><br>

    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }} mt-5">
        <i class="fas fa-tachometer-alt"></i>
        <span class="title">Dashboard</span>
    </a>     
    @can('building-list')
        <div class="collapsible toggle-rental">
            <i class="fas fa-building"></i>
            <span class="title">Buildings</span>
            <span class="arrow"><i class="fas fa-chevron-down"></i></span>
        </div>
        <div class="submenu rental-submenu"
            style="{{ request()->routeIs('buildings.index') || request()->routeIs('floor.index') || request()->routeIs('building-settings.index') || request()->routeIs('blocks.index') ? 'display:block;' : 'display:none;' }}">
            <a href="{{ route('buildings.index') }}" class="{{ request()->routeIs('buildings.index') ? 'active' : '' }}">
                <i class="fas fa-list"></i><span>Building</span>
            </a>
            <a href="{{ route('floor.index') }}" class="{{ request()->routeIs('floor.index') ? 'active' : '' }}">
                <i class="fas fa-layer-group"></i><span>Floors</span>
            </a>
            <a href="{{ route('blocks.index') }}" class="{{ request()->routeIs('blocks.index') ? 'active' : '' }}">
                <i class="fas fa-th"></i><span>Blocks</span>
            </a>
            <a href="{{ route('building-settings.index') }}"
                class="{{ request()->routeIs('building-settings.index') ? 'active' : '' }}">
                <i class="fas fa-cog"></i><span>Building Price Settings</span>
            </a>
        </div>
    @endcan


    @can('manage-rent')
        <div class="collapsible toggle-rentals">
            <i class="fas fa-shield-alt"></i>
            <span class="title">Rentals</span>
            <span class="arrow"><i class="fas fa-chevron-down"></i></span>
        </div>
        <div class="submenu rentals-submenu"
        style="{{ request()->routeIs('rentals.index') || request()->routeIs('tenants.index') || request()->routeIs('invoice.index') || request()->routeIs('rental.reports') ||
       request()->routeIs('tenant.ledger.index')  ? 'display:block;' : 'display:none;' }}">
            <a href="{{ route('rentals.index') }}" class="{{ request()->routeIs('rentals.index') ? 'active' : '' }}">
                <i class="fas fa-plug"></i><span class="title">Rentals</span>
            </a>
            @can('view-tenants')            
            <a href="{{ route('tenants.index') }}" class="{{ request()->routeIs('tenants.index') ? 'active' : '' }}">
                <i class="fas fa-list"></i><span>Tenant</span>
            </a>
            @endcan
            @can('invoice-list')
                <a href="{{ route('invoice.index') }}" class="{{ request()->routeIs('invoice.index') ? 'active' : '' }}">
                    <i class="fas fa-plug"></i><span class="title">Invoices</span>
                </a>
            @endcan
            <!-- Reports Folder -->
            <div class="collapsible-menu">
                <a class="collapsible-header d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                    href="#reports-menu" role="button" aria-expanded="false" aria-controls="reports-menu">
                    <span>
                        <i class="fas fa-folder"></i><span class="title ms-2">Reports</span>
                    </span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->routeIs('rental.reports') || request()->routeIs('tenant.ledger.index') ? 'show' : '' }}" id="reports-menu">
                    <ul class="list-unstyled ps-3">
                        @can('view-income')
                        <li>
                            <a href="{{ route('rental.reports') }}"
                                class="{{ request()->routeIs('rental.reports') ? 'active' : '' }}">
                                <i class="fas fa-chart-line"></i><span class="title ms-2">Rental Reports</span>
                            </a>
                        </li>
                        @endcan
                        @can('view-income')
                        <li>
                            <a href="{{ route('tenant.ledger.index') }}"
                            class="{{ request()->routeIs('tenant.ledger.index') ? 'active' : '' }}">
                            <i class="fas fa-file-invoice"></i><span class="title">Tenant Ledger Entry Report</span>
                        </a>
                        </li>
                        @endcan
                    </ul>
                </div>
            </div>
        </div>
    @endcan



    @can('manage-finance')
<div class="collapsible toggle-finance">
    <i class="fas fa-money-bill-alt"></i>
    <span class="title">Finance</span>
    <span class="arrow"><i class="fas fa-chevron-down"></i></span>
</div>

<div class="submenu finance-submenu"
    style="{{ request()->routeIs('accountingperiod.index') || request()->routeIs('utilities.index') || request()->routeIs('invoice.index') || request()->routeIs('rental.reports') || request()->routeIs('tenant.ledger.index') || request()->routeIs('income.statement') || request()->routeIs('maintainance-cost')  || request()->routeIs('maintainance-cost-analysis') ? 'display:block;' : 'display:none;' }}">
    
    <a href="{{ route('accountingperiod.index') }}"
        class="{{ request()->routeIs('accountingperiod.index') ? 'active' : '' }}">
        <i class="fas fa-calendar-alt"></i><span class="title">Accounting Period</span>
    </a>
    
    <div class="collapsible toggle-utility">
        <i class="fas fa-users"></i>
        <span class="title">Utilities</span>
        <span class="arrow"><i class="fas fa-chevron-down"></i></span>
    </div>
    <div class="submenu finance-submenu"
    style="{{ request()->routeIs('accountingperiod.index') || request()->routeIs('utilities.index') || request()->routeIs('invoice.index') || request()->routeIs('rental.reports') ||
       request()->routeIs('tenant.ledger.index') || request()->routeIs('maintainance-cost')  ? 'display:block;' : 'display:none;' }}">
        <a href="{{ route('accountingperiod.index') }}"
            class="{{ request()->routeIs('accountingperiod.index') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt"></i><span class="title">Accounting Period</span>
        </a>
        
        <div class="collapsible toggle-utility">
            <i class="fas fa-users"></i>
            <span class="title">Utilities</span>
            <span class="arrow"><i class="fas fa-chevron-down"></i></span>
        </div>

        <div class="submenu utilities-submenu"
            style="{{ request()->routeIs('utilities.index') || request()->routeIs('utilities.create') ? 'display:block;' : 'display:none;' }}">
            <a href="{{ route('utilities.index') }}"
                class="{{ request()->routeIs('utilities.index') ? 'active' : '' }}">
                <i class="fas fa-list"></i><span>Utility Payments</span>
            </a>
        
        </div>
    </div>

    <!-- Reports Section Moved Outside Utilities -->
    <div class="collapsible toggle-reports">
        <i class="fas fa-file-alt"></i>
        <span class="title">Reports</span>
        <span class="arrow"><i class="fas fa-chevron-down"></i></span>
    </div>
    
    <div class="submenu reports-submenu"
        style="{{ request()->routeIs('tenant.ledger.index') || request()->routeIs('income.statement')
        || request()->routeIs('maintainance-cost-analysis') ? 'display:block;' : 'display:none;' }}">
        
        <a href="{{ route('income.statement') }}"
            class="{{ request()->routeIs('income.statement') ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar"></i><span class="title">Income Statement</span>
        </a>

        <a href="{{ route('maintainance-cost') }}"
        class="{{ request()->routeIs('maintainance-cost') ? 'active' : '' }}">
        <i class="fas fa-file-invoice"></i><span class="title">Maintainance Cost Report</span>
    </a>
    <a href="{{ route('maintainance-cost-analysis') }}"
    class="{{ request()->routeIs('maintainance-cost-analysis') ? 'active' : '' }}">
    <i class="fas fa-wrench"></i><span class="title">Maintainance Cost Analysis</span>
</a>
    </div>
</div>
@endcan



    @can('manage-properties')

        <div class="collapsible toggle-property">
            <i class="fas fa-landmark"></i>
            <span class="title">Properties</span>
            <span class="arrow"><i class="fas fa-chevron-down"></i></span>
        </div>
        <div class="submenu property-submenu"
            style="{{ request()->routeIs('suppliers.index') ||  request()->routeIs('purchase.index') || request()->routeIs('locations.index') || request()->routeIs('unitofmeasure.index') || request()->routeIs('item.index') || request()->routeIs('store-issue.index') 
            || request()->routeIs('purchase_requests.index') || request()->routeIs('bincard') 
            || request()->routeIs('categories.index') || request()->routeIs('product-groups.index') ||  request()->routeIs('item-ledger.index') ? 'display:block;' : 'display:none;' }}">
            @can('purchase-order-list')
                <div class="collapsible toggle-purchase">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="title">Purchase</span>
                    <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="submenu purchase-submenu"
    style="{{ request()->routeIs('suppliers.index') || request()->routeIs('purchase.index')  || request()->routeIs('locations.index') || request()->routeIs('purchase_requests.index') ? 'display:block;' : 'display:none;' }}">

    <a href="{{ route('suppliers.index') }}"
        class="{{ request()->routeIs('suppliers.index') ? 'active' : '' }}">
        <i class="fas fa-truck"></i><span class="title">Suppliers</span>
    </a>

    <a href="{{ route('locations.index') }}"
        class="{{ request()->routeIs('locations.index') ? 'active' : '' }}">
        <i class="fas fa-map-marker-alt"></i><span class="title">Store Locations</span>
    </a>
    <a href="{{ route('purchase_requests.index') }}" class="{{ request()->routeIs('purchase_requests.index') ? 'active' : '' }}">
        <i class="fas fa-clipboard-list"></i><span class="title">Purchase Requests</span>
    </a>

    <a href="{{ route('purchase.index') }}" class="{{ request()->routeIs('purchase.index') ? 'active' : '' }}">
        <i class="fas fa-tags"></i><span class="title">Purchase Order</span>
    </a>

</div>

            @endcan

            @can('item-list')

                <div class="collapsible toggle-itemdata">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="title">Item Data</span>
                    <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                </div>

                <div class="submenu itemdata-submenu"
                style="{{ request()->routeIs('item.index') || request()->routeIs('unitofmeasure.index')  || request()->routeIs('categories.index')
                 || request()->routeIs('product-groups.index') ? 'display:block;' : 'display:none;' }}">

                    <a href="{{ route('item.index') }}" class="{{ request()->routeIs('item.index') ? 'active' : '' }}">
                        <i class="fas fa-box"></i><span class="title">Items</span>
                    </a>
                    <a href="{{ route('unitofmeasure.index') }}"
                        class="{{ request()->routeIs('unitofmeasure.index') ? 'active' : '' }}">
                        <i class="fas fa-weight"></i><span class="title">Unit Of Measures</span>
                    </a>
                    <a href="{{ route('categories.index') }}"
                        class="{{ request()->routeIs('categories.index') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i><span class="title">Categories</span>
                    </a>
                    <a href="{{ route('product-groups.index') }}"
                        class="{{ request()->routeIs('product-groups.index') ? 'active' : '' }}">
                        <i class="fas fa-folder"></i><span class="title">Product Group</span>
                    </a>

                </div>
            @endcan

            @can('siv-list')
                <a href="{{route('store-issue.index')}}" class="{{ request()->routeIs('store-issue.index') ? 'active' : '' }}">
                    <i class="fas fa-gift"></i><span class="title">Store Issue</span>
                </a>
            @endcan

            <a href="{{route('bincard')}}" class="{{ request()->routeIs('bincard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i><span class="title">Bincard Report</span>
            </a>

            @can('manage-properties')
                <div class="collapsible toggle-reports">
                    <i class="fas fa-file-alt"></i>
                    <span class="title">Reports</span>
                    <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                </div>
                <div class="submenu reports-submenu"
                    style="{{ request()->routeIs('item-ledger.index') ? 'display:block;' : 'display:none;' }}">
                    <a href="{{ route('item-ledger.index') }}"
                        class="{{ request()->routeIs('item-ledger.index') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice"></i><span class="title">Item Ledger Entry Report</span>
                    </a>

                    <a href="{{ route('grn-report.index') }}"
                        class="{{ request()->routeIs('grn-report.index') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice"></i><span class="title">GRN Report</span>
                    </a>

                    <a href="{{ route('purchase-report.index') }}"
                        class="{{ request()->routeIs('purchase-report.index') ? 'active' : '' }}">
                        <i class="fas fa-file-invoice"></i><span class="title">Purchase Report</span>
                    </a>
                </div>

             
                
            @endcan



        </div>
    @endcan

    @can('maintenance-list')
        <a href="{{ route('maintenance_requests.index') }}"
            class="{{ request()->routeIs('maintenance_requests.index') ? 'active' : '' }}">
            <i class="fas fa-tools"></i><span class="title">Maintenance Requests</span>
        </a>

    @endcan

    @can('manage-hr')


        <div class="sidebar-menu">

            <div class="collapsible-menu">
                <a class="collapsible-header d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                    href="#hr-menu" role="button" aria-expanded="false" aria-controls="hr-menu">
                    <span>
                        <i class="fas fa-briefcase"></i><span class="title ms-2">HR</span>
                    </span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse {{ request()->routeIs('employees.*') || request()->routeIs('feedback.index') ? 'show' : '' }}" id="hr-menu">
                    <ul class="list-unstyled ps-3">
                        @can('view-employees')
                            <li>
                                <a href="{{ route('employees.index') }}"
                                    class="{{ request()->routeIs('employees.index') ? 'active' : '' }}">
                                    <i class="fas fa-users"></i><span class="title ms-2">Employees</span>
                                </a>
                            </li>

                            <li>
                                <a 
                                    href="{{ route('feedback.index') }}">
                                    <i class="fas fa-address-card fa-2x ms-2"></i>
                                    <span class="sidenav-normal  ms-2  ps-1">Feedbacks </span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </div>
            </div>

        </div>
    @endcan


    <a href="{{ route('feedback.create') }}" class="{{ request()->routeIs('feedback') ? 'active' : '' }}">
        <i class="fas fa-comments"></i><span class="title">Feedback</span>
    </a>
   

    @if (auth()->user()->hasRole('admin'))

        <div class="collapsible toggle-security">
            <i class="fas fa-shield-alt"></i>
            <span class="title">Security</span>
            <span class="arrow"><i class="fas fa-chevron-down"></i></span>
        </div>
        <div class="submenu security-submenu"
            style="{{ request()->routeIs('users.index') || request()->routeIs('permissions.index')
             || request()->routeIs('roles.index') || request()->routeIs('activitylog.index') ? 'display:block;' : 'display:none;' }}">
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.index') ? 'active' : '' }}">
                <i class="fas fa-user"></i><span>User</span>
            </a>
            <a href="{{ route('permissions.index') }}"
                class="{{ request()->routeIs('permissions.index') ? 'active' : '' }}">
                <i class="fas fa-lock"></i><span>Permission</span>
            </a>
            <a href="{{ route('roles.index') }}" class="{{ request()->routeIs('roles.index') ? 'active' : '' }}">
                <i class="fas fa-user-tag"></i><span>Role</span>
            </a>
            <a href="{{ route('activitylog.index') }}"
                class="{{ request()->routeIs('activitylog.index') ? 'active' : '' }}">
                <i class="fas fa-history"></i><span>Activity Log</span>
            </a>
        </div>
        
        @endif
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="logout btn btn-link"
            style="color: black; text-decoration: none; font-weight: bold;">
            <i class="fas fa-sign-out-alt"></i><span class="title">Logout</span>
        </button>
    </form>
</aside>