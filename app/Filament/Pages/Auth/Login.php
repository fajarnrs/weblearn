<?php

namespace App\Filament\Pages\Auth;

use Filament\Facades\Filament;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Notifications\Notification;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Http\Exceptions\ThrottleRequestsException as TooManyRequestsException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use PragmaRX\Google2FA\Google2FA;

class Login extends BaseLogin
{
    public bool $requiresTwoFactor = false;
    public ?string $two_factor_code = null;
    protected ?int $userId = null;

    public function getHeading(): string|Htmlable
    {
        $siteSetting = \App\Models\SiteSetting::first();
        return $siteSetting->site_name ?? 'Ourotech';
    }

    public function getSubHeading(): string|Htmlable|null
    {
        if ($this->requiresTwoFactor) {
            return 'Enter the 6-digit code from your authenticator app';
        }
        return 'Masuk ke akun Anda';
    }

    public function form(Form $form): Form
    {
        if ($this->requiresTwoFactor) {
            return $form
                ->schema([
                    TextInput::make('two_factor_code')
                        ->label('Two-Factor Code')
                        ->required()
                        ->numeric()
                        ->length(6)
                        ->autofocus()
                        ->placeholder('000000')
                        ->extraInputAttributes(['tabindex' => 1]),
                ]);
        }

        return parent::form($form);
    }

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Alamat email')
            ->email()
            ->required()
            ->autocomplete()
            ->autofocus()
            ->extraInputAttributes(['tabindex' => 1]);
    }

    protected function getPasswordFormComponent(): Component
    {
        return TextInput::make('password')
            ->label('Kata sandi')
            ->password()
            ->required()
            ->extraInputAttributes(['tabindex' => 2]);
    }

    protected function getRememberFormComponent(): Component
    {
        return parent::getRememberFormComponent()
            ->label('Ingat saya');
    }

    public function authenticate(): ?LoginResponse
    {
        if ($this->requiresTwoFactor) {
            return $this->verify2FA();
        }

        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();
            return null;
        }

        $data = $this->form->getState();

        if (!Auth::validate([
            'email' => $data['email'],
            'password' => $data['password'],
        ])) {
            $this->throwFailureValidationException();
        }

        $user = \App\Models\User::where('email', $data['email'])->first();

        // Check if 2FA is enabled
        if ($user->two_factor_enabled) {
            $this->userId = $user->id;
            $this->requiresTwoFactor = true;
            return null;
        }

        // Regular login without 2FA
        Auth::login($user, $data['remember'] ?? false);

        session()->regenerate();

        return app(LoginResponse::class);
    }

    protected function verify2FA(): ?LoginResponse
    {
        $this->validate([
            'two_factor_code' => 'required|numeric|digits:6',
        ]);

        $user = \App\Models\User::find($this->userId);

        if (!$user) {
            $this->requiresTwoFactor = false;
            $this->throwFailureValidationException();
        }

        $google2fa = new Google2FA();
        $secret = decrypt($user->two_factor_secret);

        // Try verify with code
        $valid = $google2fa->verifyKey($secret, $this->two_factor_code);

        // If invalid, check if it's a recovery code
        if (!$valid) {
            $recoveryCodes = json_decode($user->two_factor_recovery_codes, true) ?? [];
            
            if (in_array(strtoupper($this->two_factor_code), $recoveryCodes)) {
                // Remove used recovery code
                $recoveryCodes = array_diff($recoveryCodes, [strtoupper($this->two_factor_code)]);
                $user->update([
                    'two_factor_recovery_codes' => json_encode(array_values($recoveryCodes)),
                ]);
                
                $valid = true;
                
                Notification::make()
                    ->warning()
                    ->title('Recovery Code Used')
                    ->body('You used a recovery code. Please generate new codes.')
                    ->send();
            }
        }

        if (!$valid) {
            Notification::make()
                ->danger()
                ->title('Invalid Code')
                ->body('The verification code you entered is incorrect.')
                ->send();

            throw ValidationException::withMessages([
                'two_factor_code' => 'The verification code is incorrect.',
            ]);
        }

        Auth::login($user, true);
        session()->regenerate();

        return app(LoginResponse::class);
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.email' => __('filament-panels::pages/auth/login.messages.failed'),
        ]);
    }
}
