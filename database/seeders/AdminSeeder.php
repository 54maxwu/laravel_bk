<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 創建基本權限
        $permissions = [
            '查看用戶',
            '創建用戶', 
            '編輯用戶',
            '刪除用戶',
            '查看角色',
            '創建角色',
            '編輯角色', 
            '刪除角色',
            '查看權限',
            '創建權限',
            '編輯權限',
            '刪除權限',
            '訪問管理面板',
            '管理系統設置',
            '管理路由權限',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 創建超級管理員角色
        $superAdminRole = Role::firstOrCreate(['name' => '超級管理員']);
        
        // 給超級管理員所有權限
        $superAdminRole->syncPermissions(Permission::all());

        // 創建管理員角色
        $adminRole = Role::firstOrCreate(['name' => '管理員']);
        $adminRole->syncPermissions([
            '查看用戶', '創建用戶', '編輯用戶',
            '查看角色', '查看權限',
            '訪問管理面板'
        ]);

        // 創建第一個超級管理員用戶
        $superAdmin = User::firstOrCreate([
            'email' => 'admin@admin.com'
        ], [
            'name' => '超級管理員',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        // 給第一個用戶分配超級管理員角色
        $superAdmin->assignRole($superAdminRole);
    }
}