@echo off
echo 正在執行Laravel性能優化...

echo 1. 清除所有緩存...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo 2. 重新生成優化的緩存...
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo 3. 優化自動加載...
composer dump-autoload --optimize

echo 4. 生成應用密鑰緩存...
php artisan key:generate --show

echo 優化完成！性能應該有顯著提升。
pause