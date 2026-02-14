<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',
            'permission-list',
            'permission-create',
            'permission-edit',
            'permission-delete',
            'create-tenants',
            'view-tenants',
            'edit-tenants',
            'delete-tenants',
            'supplier-list',
            'supplier-create',
            'supplier-edit',
            'supplier-delete',
            'unit-of-measure-create',
            'unit-of-measure-list',
            'unit-of-measure-edit',
            'unit-of-measure-delete',
            'item-create',
            'item-list',
            'item-delete',
            'item-edit',
            'accounting-period-list',
            'accounting-period-create',
            'accounting-period-edit',
            'accounting-period-delete',
            'accounting-period-month-list',
            'accounting-period-month-create',
            'accounting-period-month-edit',
            'accounting-period-month-delete',
            'purchase-order-create',
            'purchase-order-list',
            'purchase-order-receive',
            'purchase-order-delete',
            'purchase-order-receive',
            'grn-list',
            'delete-grn',
            'maintenance-approve',
            'maintenance-create',
            'maintenance-edit',
            'maintenance-delete',
            'maintenance-list',
            'payment-approve',
            'create-paid-attachments',
            'building-list',
            'invoice-list',
            'manage-finance',
            'manage-rent',
            'manage-properties',  
            'siv-create',
            'siv-edit',
            'siv-list',
            'siv-delete' ,
            'siv-approve',
            'edit-employees'         ,
            'create-employees',
            'view-employees',
            'create-employee',
            'delete-employees',
            'edit-employees',
            'manage-hr',
            'owner-approve',
            'invoice-generate',
            'view-income',
            'finance-approve'
          ];

        foreach ($data as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}