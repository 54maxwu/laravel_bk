# Laravel + Filament 管理後台系統

## 系統架構

- **Laravel 10** - 後端框架
- **Filament v2** - 管理界面
- **Spatie Permission** - 權限管理系統
- **JWT Auth** - API身份驗證
- **SQLite** - 資料庫

## 功能特色

1. **權限管理系統**
   - 角色和權限管理
   - 用戶權限分配
   - 第一個用戶自動獲得最高權限

2. **管理後台**
   - 用戶管理
   - 角色管理
   - 權限管理
   - 中文界面

3. **API身份驗證**
   - JWT Token 驗證
   - 用戶註冊/登入
   - Token 刷新機制

## 安裝說明

### 重要：啟用SQLite支援

在運行系統前，需要先啟用PHP的SQLite擴展：

1. 打開PHP配置文件：`C:\Users\user\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.1_Microsoft.Winget.Source_8wekyb3d8bbwe\php.ini`

2. 找到以下行並取消註釋（移除前面的分號）：
   ```ini
   ;extension=pdo_sqlite
   ;extension=sqlite3
   ;extension=fileinfo
   ```
   改為：
   ```ini
   extension=pdo_sqlite
   extension=sqlite3
   extension=fileinfo
   ```

3. 保存文件後重新啟動命令提示符

### 執行資料庫遷移和種子

```bash
cd admin-system
php artisan migrate
php artisan db:seed
```

### 啟動開發服務器

```bash
php artisan serve
```

## 預設管理員帳號

- **Email**: admin@admin.com
- **Password**: password

## 訪問地址

- **管理後台**: http://localhost:8000/admin
- **前台首頁**: http://localhost:8000/
- **API端點**: http://localhost:8000/api/

## API使用範例

### 登入獲取Token
```bash
POST /api/auth/login
{
    "email": "admin@admin.com",
    "password": "password"
}
```

### 使用Token訪問受保護的API
```bash
GET /api/auth/user-profile
Authorization: Bearer {your_jwt_token}
```

## 權限系統

系統預設建立以下權限：
- view_users, create_users, edit_users, delete_users
- view_roles, create_roles, edit_roles, delete_roles  
- view_permissions, create_permissions, edit_permissions, delete_permissions
- access_admin_panel
- manage_system_settings
- manage_routes_permissions

## 自定義路由權限

你可以在管理後台的權限管理中新增自定義權限，然後在路由中使用中間件檢查權限：

```php
Route::middleware(['auth', 'permission:custom_permission'])->group(function () {
    // 需要特定權限的路由
});
```

## 下一步開發

1. 根據需求添加更多的資料模型和Resource
2. 自定義Filament組件和頁面
3. 實現更複雜的權限邏輯
4. 添加更多API端點
5. 實現前端應用與API的整合