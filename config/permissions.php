<?php

/*
| What a role can be allowed to do. Every module has two switches:
| "view" (open and read) and "manage" (add, change, cancel).
| The Administrator role (the owner) always has everything.
*/

return [
    'containers' => 'Containers, their goods, tracking and papers',
    'container_costs' => 'Expenses of containers (customs, transport, agent allowance ...)',
    'customers' => 'Customers and their statements',
    'agents' => 'Agents and their statements',
    'vouchers' => 'Receipts and payments (money in and out)',
    'grn' => 'GRNs: release goods from a warehouse to a customer (office)',
    'warehouse' => 'Warehouses: stock, and handing goods over against a GRN',
    'journal' => 'Day book (roznamcha) and journal entries',
    'accounts' => 'Cash, bank and sarafi accounts, chart of accounts',
    'expenses' => 'Office expenses',
    'liabilities' => 'Liabilities and their payment',
    'assets' => 'Fixed assets and depreciation',
    'capital' => 'Shareholders, capital and branch funding',
    'hr' => 'Employees, attendance, leave and salaries',
    'reports' => 'Reports',
    'currencies' => 'Currencies and exchange rates',
    'setup' => 'Ports, routes, consignees and notify parties',
    'oversight' => 'See the books of every branch (people of the main branch)',
    'branches' => 'Branches (offices)',
    'users' => 'Users and roles',
    'settings' => 'Settings of the company',
    'audit' => 'Audit log',
];
