<?php

/*
|--------------------------------------------------------------------------
| Sidebar menu of a transport company
|--------------------------------------------------------------------------
|
|   ['heading' => 'Text']
|   ['label' => 'Text', 'icon' => 'gauge-high', 'route' => 'dashboard']
|   ['label' => 'Text', 'icon' => 'users', 'children' => [
|       ['label' => 'Text', 'route' => 'users.index', 'active' => 'users.*', 'can' => 'users.view'],
|   ]]
|
| icon    a Font Awesome solid icon name; after adding one run: php tools/build-assets.php
| params  route parameters (and query values) of the link
| active  route-name pattern that highlights the entry (defaults to the route)
| can     permission needed to see the entry
| badge   a count shown beside the entry when it is not zero ('grns')
|
*/

return [
    ['label' => 'Dashboard', 'icon' => 'gauge-high', 'route' => 'dashboard'],

    ['label' => 'Containers', 'icon' => 'truck', 'children' => [
        ['label' => 'All Containers', 'route' => 'containers.index', 'active' => 'containers.*', 'can' => 'containers.view'],
        ['label' => 'New Container', 'route' => 'containers.create', 'can' => 'containers.manage'],
        ['label' => 'Shipment Tracking', 'route' => 'tracking.index', 'can' => 'containers.view'],
        ['label' => 'Container Expenses', 'route' => 'container-costs.index', 'active' => 'container-costs.*', 'can' => 'container_costs.view'],
    ]],

    ['label' => 'Customers', 'icon' => 'users', 'children' => [
        ['label' => 'All Customers', 'route' => 'customers.index', 'active' => 'customers.*', 'can' => 'customers.view'],
        ['label' => 'Customer Balances', 'route' => 'reports.show', 'params' => ['report' => 'customers'], 'can' => 'reports.view'],
    ]],

    ['label' => 'Agents', 'icon' => 'handshake', 'children' => [
        ['label' => 'All Agents', 'route' => 'agents.index', 'active' => 'agents.*', 'can' => 'agents.view'],
        ['label' => 'Agent Balances', 'route' => 'reports.show', 'params' => ['report' => 'agents'], 'can' => 'reports.view'],
    ]],

    ['label' => 'Finance', 'icon' => 'money-bill-wave', 'children' => [
        ['label' => 'Receipt Vouchers', 'route' => 'vouchers.index', 'params' => ['kind' => 'receipt'], 'active' => 'vouchers.*', 'can' => 'vouchers.view'],
        ['label' => 'Payment Vouchers', 'route' => 'vouchers.index', 'params' => ['kind' => 'payment'], 'active' => 'vouchers.*', 'can' => 'vouchers.view'],
        ['label' => 'Office Expenses', 'route' => 'expenses.index', 'active' => 'expenses.*', 'can' => 'expenses.view'],
        ['label' => 'Cash, Bank & Sarafi Accounts', 'route' => 'accounts.index', 'active' => 'accounts.*', 'can' => 'accounts.view'],
        ['label' => 'Treasury Summary', 'route' => 'treasury.index', 'can' => 'accounts.view'],
        ['label' => 'Journal (Roznamcha)', 'route' => 'journal.index', 'active' => 'journal.*', 'can' => 'journal.view'],
        ['label' => 'Opening Balances', 'route' => 'opening-balances.index', 'active' => 'opening-balances.*', 'can' => 'vouchers.view'],
        ['label' => 'Exchange Rates', 'route' => 'rates.index', 'can' => 'currencies.view'],
    ]],

    ['label' => 'Warehouse', 'icon' => 'warehouse', 'badge' => 'grns', 'children' => [
        ['label' => 'Goods Release Notes (GRN)', 'route' => 'grns.index', 'active' => 'grns.*', 'can' => 'grn.view', 'badge' => 'grns'],
        ['label' => 'New GRN', 'route' => 'grns.create', 'can' => 'grn.manage'],
        ['label' => 'Delivery Notes (DN)', 'route' => 'dns.index', 'active' => 'dns.*', 'can' => 'grn.view'],
        ['label' => 'Stock on Hand', 'route' => 'stock.index', 'can' => 'warehouse.view'],
        ['label' => 'All Warehouses', 'route' => 'warehouses.index', 'active' => 'warehouses.*', 'can' => 'warehouse.view'],
    ]],

    ['label' => 'Human Resources', 'icon' => 'user-tie', 'children' => [
        ['label' => 'Employees', 'route' => 'employees.index', 'active' => 'employees.*', 'can' => 'hr.view'],
        ['label' => 'Attendance', 'route' => 'attendance.index', 'active' => 'attendance.*', 'can' => 'hr.view'],
        ['label' => 'Leave Requests', 'route' => 'leaves.index', 'active' => 'leaves.*', 'can' => 'hr.view'],
        ['label' => 'Payroll', 'route' => 'payroll.index', 'active' => 'payroll.*', 'can' => 'hr.view'],
        ['label' => 'Payslips', 'route' => 'payslips.index', 'active' => 'payslips.*', 'can' => 'hr.view'],
        ['label' => 'Designations', 'route' => 'designations.index', 'active' => 'designations.*', 'can' => 'hr.view'],
    ]],

    ['label' => 'Reports', 'icon' => 'chart-column', 'children' => [
        ['label' => 'Report Center', 'route' => 'reports.index', 'can' => 'reports.view'],
        ['label' => 'Container Profit & Loss', 'route' => 'reports.show', 'params' => ['report' => 'container-pl'], 'can' => 'reports.view'],
        ['label' => 'Income Statement', 'route' => 'reports.show', 'params' => ['report' => 'income-statement'], 'can' => 'reports.view'],
        ['label' => 'Balance Sheet', 'route' => 'reports.show', 'params' => ['report' => 'balance-sheet'], 'can' => 'reports.view'],
        ['label' => 'Trial Balance', 'route' => 'reports.trial', 'can' => 'reports.view'],
    ]],

    ['label' => 'Accounting', 'icon' => 'landmark', 'children' => [
        ['label' => 'Chart of Accounts', 'route' => 'chart.index', 'can' => 'accounts.view'],
        ['label' => 'Liabilities', 'route' => 'liabilities.index', 'active' => 'liabilities.*', 'can' => 'liabilities.view'],
        ['label' => 'Fixed Assets', 'route' => 'assets.index', 'active' => 'assets.*', 'can' => 'assets.view'],
        ['label' => 'Depreciation', 'route' => 'depreciation.index', 'active' => 'depreciation.*', 'can' => 'assets.view'],
        ['label' => 'Shareholders', 'route' => 'shareholders.index', 'active' => 'shareholders.*', 'can' => 'capital.view'],
        ['label' => 'Capital Transactions', 'route' => 'capital.index', 'active' => 'capital.*', 'can' => 'capital.view'],
        ['label' => 'Branch Funding', 'route' => 'funding.index', 'active' => 'funding.*', 'can' => 'capital.view'],
        ['label' => 'Profit Distribution', 'route' => 'distributions.index', 'active' => 'distributions.*', 'can' => 'capital.view'],
    ]],

    ['label' => 'Branches', 'icon' => 'code-branch', 'route' => 'branches.index', 'active' => 'branches.*', 'can' => 'branches.view'],

    ['label' => 'Administration', 'icon' => 'user-shield', 'children' => [
        ['label' => 'Users', 'route' => 'users.index', 'active' => 'users.*', 'can' => 'users.view'],
        ['label' => 'Roles', 'route' => 'roles.index', 'active' => 'roles.*', 'can' => 'users.view'],
        ['label' => 'Permissions', 'route' => 'permissions.index', 'can' => 'users.view'],
        ['label' => 'Audit Log', 'route' => 'audit.index', 'can' => 'audit.view'],
    ]],

    ['label' => 'Settings', 'icon' => 'gear', 'children' => [
        ['label' => 'General Settings', 'route' => 'settings.index', 'active' => 'settings.*', 'can' => 'settings.view'],
        ['label' => 'Currencies', 'route' => 'currencies.index', 'active' => 'currencies.*', 'can' => 'currencies.view'],
        ['label' => 'Expense Categories', 'route' => 'expense-categories.index', 'active' => 'expense-categories.*', 'can' => 'accounts.view'],
        ['label' => 'Ports & Border Crossings', 'route' => 'ports.index', 'active' => 'ports.*', 'can' => 'setup.view'],
        ['label' => 'Shipping Routes', 'route' => 'routes.index', 'active' => 'routes.*', 'can' => 'setup.view'],
        ['label' => 'Consignees & Notify Parties', 'route' => 'parties.index', 'active' => 'parties.*', 'can' => 'setup.view'],
    ]],

    // support, licence and invoices, and period closing open from the menu of the profile in the navbar
];
