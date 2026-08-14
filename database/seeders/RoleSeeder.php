<?php

namespace Database\Seeders;

use App\Enums\PermissionsEnum;
use App\Enums\RolesEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $userRole = Role::create(['name' => RolesEnum::User->value]);
        $vendorRole = Role::create(['name' => RolesEnum::Vendor->value]);
        $adminRole = Role::create(['name' => RolesEnum::Admin->value]);

        $approveVendor = Permission::create(['name' => PermissionsEnum::ApproveVendor->value]);
        $sellProduct = Permission::create(['name' => PermissionsEnum::SellProducts->value]);
        $buyProduct = Permission::create(['name' => PermissionsEnum::BuyProducts->value]);

        $userRole->syncPermissions([$buyProduct]);
        $vendorRole->syncPermissions([$sellProduct, $buyProduct]);
        $adminRole->syncPermissions([$approveVendor, $sellProduct, $buyProduct]);
    }
}
