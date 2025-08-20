<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getActions(): array
    {
        return [
            // 如果您需要，可以保留刪除按鈕
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * 覆寫預設的 save 方法，以便在密碼更改後登出使用者。
     */
    public function save(bool $shouldRedirect = true): void
    {
        // 在父類別的 save 方法處理它之前，先獲取表單數據
        $data = $this->form->getState();

        // 檢查密碼欄位是否被填寫，以及使用者是否正在編輯自己的個人資料
        $wasPasswordChanged = isset($data['password']) && filled($data['password']);
        $isEditingOwnProfile = $this->record->is(Filament::auth()->user());

        // 呼叫父類別的 save 方法，但不讓它重新導向
        // 這會處理資料庫更新和預設的「已儲存」通知
        parent::save(shouldRedirect: false);

        // 如果密碼已更改且是使用者本人操作
        if ($wasPasswordChanged && $isEditingOwnProfile) {
            // 登出使用者
            Filament::auth()->logout();

            // 為了安全，使當前 session 失效並重新生成 token
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            // 發送一個成功的通知，它將顯示在登入頁面上
            Notification::make()
                ->title('密碼已更新')
                ->body('為了您的帳號安全，請使用新密碼重新登入。')
                ->success()
                ->send();

            // 重新導向到登入頁面
            $this->redirect(filament()->getLoginUrl());
            return;
        }

        // 如果密碼未更改，或管理員正在編輯其他使用者，則執行預設的重新導向
        if ($shouldRedirect && ($redirectUrl = $this->getRedirectUrl())) {
            $this->redirect($redirectUrl);
        }
    }
}
