<?php

return [
    'modules' => [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard & Reports',
            'permissions' => [
                'dashboard.view' => 'View Dashboard & KPIs',
                'reports.general' => 'View General Reports',
            ],
        ],
        [
            'key' => 'sales',
            'label' => 'Sales & POS',
            'permissions' => [
                'pos.access' => 'Access Point of Sale (POS)',
                'sales.view' => 'View Sales Orders',
                'sales.manage' => 'Create & Manage Sales Orders',
                'quotations.manage' => 'Create & Manage Quotations',
                'challans.manage' => 'Create & Manage Delivery Challans',
                'returns.manage' => 'Process Product Returns',
                'customer_dues.manage' => 'View & Collect Customer Dues',
            ],
        ],
        [
            'key' => 'inventory',
            'label' => 'Inventory & Supply Chain',
            'permissions' => [
                'inventory.view' => 'View Stock Levels & Movements',
                'inventory.adjust' => 'Adjust & Transfer Stock',
                'products.manage' => 'Manage Products, Categories & Brands',
                'warehouses.manage' => 'Manage Warehouses & Branches',
                'purchases.manage' => 'Create & Receive Purchase Orders',
                'vendors.manage' => 'Manage Vendors & Suppliers',
                'vendor_dues.manage' => 'View & Pay Vendor Dues',
                'warranties.manage' => 'Manage Serials & Warranties',
            ],
        ],
        [
            'key' => 'accounting',
            'label' => 'Accounting & Finance',
            'permissions' => [
                'accounts.view' => 'View Chart of Accounts',
                'accounts.manage' => 'Create & Edit Chart of Accounts',
                'journal.manage' => 'View & Post Journal Entries',
                'bank_accounts.manage' => 'Manage Bank & Financial Accounts',
                'bank_reconciliation.manage' => 'Perform Bank Reconciliations',
                'expenses.manage' => 'Record & Manage Expenses',
                'reports.financial' => 'View Financial Reports (Trial Balance, P&L, Balance Sheet)',
            ],
        ],
        [
            'key' => 'services',
            'label' => 'Services & Projects',
            'permissions' => [
                'services.manage' => 'Manage Workshop Service Tickets',
                'projects.manage' => 'Manage Projects, Bills & Costs',
            ],
        ],
        [
            'key' => 'hr',
            'label' => 'HR & Payroll',
            'permissions' => [
                'employees.manage' => 'Manage Employees',
                'payroll.manage' => 'Process Payroll',
            ],
        ],
        [
            'key' => 'settings',
            'label' => 'Settings & Administration',
            'permissions' => [
                'settings.company' => 'Update Company & Order Charge Settings',
                'settings.subscription' => 'View & Manage Subscription',
                'team.manage' => 'Manage Team Members & Roles',
            ],
        ],
    ],
];
