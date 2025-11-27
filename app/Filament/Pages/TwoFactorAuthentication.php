<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorAuthentication extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationLabel = '2FA Security';
    protected static ?string $title = 'Two-Factor Authentication';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 99;

    protected static string $view = 'filament.pages.two-factor-authentication';

    public ?string $verification_code = null;
    public ?string $qrCodeUrl = null;
    public ?string $secret = null;

    public function mount(): void
    {
        $user = Auth::user();
        
        if (!$user->google2fa_enabled) {
            $google2fa = new Google2FA();
            $this->secret = $google2fa->generateSecretKey();
            
            $this->qrCodeUrl = $google2fa->getQRCodeUrl(
                config('app.name'),
                $user->email,
                $this->secret
            );
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('verification_code')
                    ->label('Verification Code')
                    ->required()
                    ->numeric()
                    ->length(6)
                    ->placeholder('Enter 6-digit code'),
            ]);
    }

    public function enable2FA(): void
    {
        $user = Auth::user();
        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey($this->secret, $this->verification_code);

        if ($valid) {
            $user->update([
                'google2fa_secret' => encrypt($this->secret),
                'google2fa_enabled' => true,
            ]);

            Notification::make()
                ->success()
                ->title('2FA Enabled')
                ->body('Two-Factor Authentication has been successfully enabled.')
                ->send();

            $this->redirect(static::getUrl());
        } else {
            Notification::make()
                ->danger()
                ->title('Invalid Code')
                ->body('The verification code you entered is incorrect.')
                ->send();
        }
    }

    public function disable2FA(): void
    {
        $user = Auth::user();

        $user->update([
            'google2fa_secret' => null,
            'google2fa_enabled' => false,
        ]);

        Notification::make()
            ->success()
            ->title('2FA Disabled')
            ->body('Two-Factor Authentication has been disabled.')
            ->send();

        $this->redirect(static::getUrl());
    }
}
