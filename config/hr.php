<?php

/*
| Human resources.
|
| designations  what a new company starts with: name => [Dari name, level]
|               level 1 supervisory board, 2 officers, 3 staff (the organisation chart follows it)
| tax           salary tax by the month, by the day the law starts. A row: [above this salary, percent of the part above, fixed amount].
|               The 2026 rows are from a secondary source and MUST be checked against the official gazette before the first payroll.
| leave_kinds, str_indicators  pick lists
*/

return [
    'designations' => [
        'Chief executive officer' => ['رئیس اجرائیوی', 2],
        'Operations manager' => ['مدیر عملیات', 2],
        'Finance officer' => ['آمر مالی', 2],
        'Accountant' => ['محاسب', 3],
        'Cashier' => ['خزانه دار', 3],
        'Loading clerk' => ['کارمند بارگیری', 3],
        'Warehouse manager' => ['مدیر گدام', 3],
        'Customs clerk' => ['کارمند گمرک', 3],
        'Driver' => ['دریور', 3],
        'Labourer' => ['کارگر', 3],
        'Guard' => ['محافظ', 3],
    ],

    'tax' => [
        '2009-03-21' => [[5000, 2, 0], [12500, 10, 150], [100000, 20, 8900]],
        '2026-07-11' => [[10000, 10, 0], [100000, 15, 9000]],
    ],

    'corporate_tax_percent' => 10,

    'leave_kinds' => ['annual' => 'Annual leave', 'sick' => 'Sick leave', 'unpaid' => 'Leave without pay', 'other' => 'Other leave'],

    'str_indicators' => [
        'structuring' => 'Amounts split to stay below the threshold',
        'no_purpose' => 'No clear purpose or source of money',
        'unusual' => 'Not usual for this customer',
        'third_party' => 'Acting for someone else who is hidden',
        'high_risk_country' => 'High-risk country or person',
        'refused_id' => 'Refused to give identification',
        'sanctions' => 'Name close to one on the sanctions list',
        'other' => 'Other',
    ],

    'str_statuses' => ['open' => 'Being looked at', 'reported' => 'Reported to FinTRACA', 'closed' => 'Closed without a report'],
];
