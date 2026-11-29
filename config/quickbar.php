<?php

/*
| The row of daily work under the navbar: buttons shown on every page, written like an entry of
| config/menu.php (label, icon, route, params, active, can), with 'tone' for the colour of its icon.
*/

return [
    ['label' => 'New Container', 'icon' => 'truck', 'tone' => 'primary', 'route' => 'containers.create', 'active' => 'containers.create', 'can' => 'containers.manage'],
    ['label' => 'Receipt Voucher', 'icon' => 'arrow-down', 'tone' => 'success', 'route' => 'vouchers.create', 'params' => ['kind' => 'receipt'], 'active' => 'vouchers.create', 'can' => 'vouchers.manage'],
    ['label' => 'Payment Voucher', 'icon' => 'arrow-up', 'tone' => 'danger', 'route' => 'vouchers.create', 'params' => ['kind' => 'payment'], 'active' => 'vouchers.create', 'can' => 'vouchers.manage'],
    ['label' => 'Container Expense', 'icon' => 'receipt', 'tone' => 'warning', 'route' => 'container-costs.create', 'active' => 'container-costs.create', 'can' => 'container_costs.manage'],
    ['label' => 'New GRN', 'icon' => 'file-export', 'tone' => 'purple', 'route' => 'grns.create', 'active' => 'grns.create', 'can' => 'grn.manage'],
];
