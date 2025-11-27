<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Auth;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorAuth extends Page
{
    protected static string $resource = UserResource::class;

    protected static string $view = 'filament.resources.user-resource.pages.two-factor-auth';
    
    protected static ?string $title = 'Two-Factor Authentication';
    
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    
    protected static ?string $navigationLabel = '2FA Settings';
    
    public $qrCode = null;
    public $secret = null;
    public $recoveryCodes = [];
    public $verificationCode = '';
    
    public function mount(): void
    {
        $user = Auth::user();
        
        if ($user->two_factor_enabled) {
            $this->recoveryCodes = json_decode($user->two_factor_recovery_codes, true) ?? [];
        }
    }
    
    protected function getActions(): array
    {
        $user = Auth::user();
        
        if ($user->two_factor_enabled) {
            return [
                Action::make('disable2FA')
                    ->label('Disable 2FA')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function () {
                        $user = Auth::user();
                        $user->update([
                            'two_factor_enabled' => false,
                            'two_factor_secret' => null,
                            'two_factor_recovery_codes' => null,
                            'two_factor_confirmed_at' => null,
                        ]);
                        
                        $this->qrCode = null;
                        $this->secret = null;
                        $this->recoveryCodes = [];
                        
                        Notification::make()
                            ->title('2FA Disabled')
                            ->success()
                            ->send();
                    }),
                    
                Action::make('regenerateRecoveryCodes')
                    ->label('Regenerate Recovery Codes')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function () {
                        $user = Auth::user();
                        $recoveryCodes = $this->generateRecoveryCodes();
                        
                        $user->update([
                            'two_factor_recovery_codes' => json_encode($recoveryCodes),
                        ]);
                        
                        $this->recoveryCodes = $recoveryCodes;
                        
                        Notification::make()
                            ->title('Recovery Codes Regenerated')
                            ->body('Please save your new recovery codes.')
                            ->success()
                            ->send();
                    }),
            ];
        }
        
        return [
            Action::make('enable2FA')
                ->label('Enable 2FA')
                ->color('success')
                ->action(function () {
                    $google2fa = new Google2FA();
                    $this->secret = $google2fa->generateSecretKey();
                    
                    $user = Auth::user();
                    $qrCodeUrl = $google2fa->getQRCodeUrl(
                        config('app.name'),
                        $user->email,
                        $this->secret
                    );
                    
                    $renderer = new ImageRenderer(
                        new RendererStyle(200),
                        new SvgImageBackEnd()
                    );
                    $writer = new Writer($renderer);
                    $this->qrCode = $writer->writeString($qrCodeUrl);
                    
                    Notification::make()
                        ->title('Scan QR Code')
                        ->body('Scan this QR code with Google Authenticator and enter the verification code.')
                        ->info()
                        ->send();
                }),
        ];
    }
    
    public function verify2FA(): void
    {
        $google2fa = new Google2FA();
        $user = Auth::user();
        
        $valid = $google2fa->verifyKey($this->secret, $this->verificationCode);
        
        if ($valid) {
            $recoveryCodes = $this->generateRecoveryCodes();
            
            $user->update([
                'two_factor_enabled' => true,
                'two_factor_secret' => encrypt($this->secret),
                'two_factor_recovery_codes' => json_encode($recoveryCodes),
                'two_factor_confirmed_at' => now(),
            ]);
            
            $this->recoveryCodes = $recoveryCodes;
            $this->qrCode = null;
            $this->verificationCode = '';
            
            Notification::make()
                ->title('2FA Enabled Successfully')
                ->body('Two-Factor Authentication is now active. Please save your recovery codes.')
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Invalid Code')
                ->body('The verification code you entered is incorrect.')
                ->danger()
                ->send();
        }
    }
    
    private function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 10));
        }
        return $codes;
    }
}
