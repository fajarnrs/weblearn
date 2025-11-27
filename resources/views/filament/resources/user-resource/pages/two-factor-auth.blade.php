<x-filament-panels::page>
    <div class="space-y-6">
        @if(!Auth::user()->two_factor_enabled && !$qrCode)
            <!-- 2FA Not Enabled -->
            <x-filament::card>
                <div class="text-center py-8">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100 mb-4">
                        <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Two-Factor Authentication Not Enabled</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Add an additional layer of security to your account by enabling two-factor authentication.</p>
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 text-left">
                        <h4 class="font-semibold text-blue-900 dark:text-blue-100 mb-2">📱 How to set up 2FA:</h4>
                        <ol class="list-decimal list-inside text-sm text-blue-800 dark:text-blue-200 space-y-1">
                            <li>Click "Enable 2FA" button above</li>
                            <li>Install Google Authenticator or similar app on your phone</li>
                            <li>Scan the QR code that appears</li>
                            <li>Enter the 6-digit code from your app</li>
                            <li>Save your recovery codes in a safe place</li>
                        </ol>
                    </div>
                </div>
            </x-filament::card>
        @elseif($qrCode)
            <!-- QR Code Setup -->
            <x-filament::card>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">🔐 Scan QR Code</h3>
                <div class="space-y-4">
                    <div class="flex justify-center p-6 bg-white dark:bg-gray-800 rounded-lg border dark:border-gray-700">
                        {!! $qrCode !!}
                    </div>
                    
                    <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                        <p class="text-sm text-gray-700 dark:text-gray-300 mb-2"><strong>Secret Key (manual entry):</strong></p>
                        <code class="text-xs bg-white dark:bg-gray-900 px-3 py-2 rounded border dark:border-gray-700 break-all">{{ $secret }}</code>
                    </div>
                    
                    <form wire:submit="verify2FA">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Enter 6-digit verification code from your app:
                                </label>
                                <input 
                                    type="text" 
                                    wire:model="verificationCode"
                                    maxlength="6"
                                    class="block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white shadow-sm focus:border-primary-500 focus:ring-primary-500"
                                    placeholder="000000"
                                    required
                                />
                            </div>
                            <button 
                                type="submit"
                                class="w-full inline-flex justify-center items-center px-4 py-2 bg-primary-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            >
                                Verify and Enable 2FA
                            </button>
                        </div>
                    </form>
                </div>
            </x-filament::card>
        @else
            <!-- 2FA Enabled -->
            <x-filament::card>
                <div class="text-center py-8">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                        <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">✅ Two-Factor Authentication Enabled</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Your account is protected with 2FA.</p>
                    <p class="text-xs text-gray-400">Enabled on: {{ Auth::user()->two_factor_confirmed_at->format('d M Y H:i') }}</p>
                </div>
            </x-filament::card>
            
            <!-- Recovery Codes -->
            @if(!empty($recoveryCodes))
            <x-filament::card>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">🔑 Recovery Codes</h3>
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border-l-4 border-yellow-400 p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700 dark:text-yellow-200">
                                <strong>Important:</strong> Save these recovery codes in a safe place. You can use them to access your account if you lose your phone.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-2 bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
                    @foreach($recoveryCodes as $code)
                        <code class="text-sm bg-white dark:bg-gray-900 px-3 py-2 rounded border dark:border-gray-700">{{ $code }}</code>
                    @endforeach
                </div>
                
                <div class="mt-4">
                    <button 
                        onclick="copyRecoveryCodes()"
                        class="text-sm text-primary-600 hover:text-primary-700 font-medium"
                    >
                        📋 Copy all codes
                    </button>
                </div>
            </x-filament::card>
            @endif
        @endif
    </div>
    
    <script>
        function copyRecoveryCodes() {
            const codes = @json($recoveryCodes);
            const text = codes.join('\n');
            navigator.clipboard.writeText(text).then(() => {
                alert('Recovery codes copied to clipboard!');
            });
        }
    </script>
</x-filament-panels::page>
