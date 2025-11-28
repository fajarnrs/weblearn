<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions;
use Filament\Notifications\Notification;
use Illuminate\Support\Arr;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    protected $listeners = [
        'autosaveDraft' => 'autosaveDraft',
    ];

    protected function getRedirectUrl(): string
    {
        return PostResource::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Default to draft to avoid accidental publishing
        $data['is_published'] = false;
        // Set current user as author if not provided
        $data['author_id'] = $data['author_id'] ?? auth()->id();
        return $data;
    }

    protected function getFormActions(): array
    {
        return [
            Actions\Action::make('save')
                ->label('Simpan Draft')
                ->submit('save'),

            Actions\Action::make('publish')
                ->label('Publish')
                ->color('success')
                ->action(function () {
                    // Submit and mark as published
                    $this->form->validate();
                    $data = $this->form->getState();
                    $data['is_published'] = true;
                    $data['author_id'] = $data['author_id'] ?? auth()->id();
                    $this->record = static::getModel()::create($data);
                    
                    Notification::make()
                        ->success()
                        ->title('Artikel dipublish.')
                        ->send();
                    
                    $this->redirect($this->getRedirectUrl());
                }),

            Actions\Action::make('cancel')
                ->label('Batalkan (Auto-Save Draft)')
                ->color('gray')
                ->action(function () {
                    // Autosave current state as draft before leaving
                    $data = $this->form->getState();
                    if (!empty(Arr::only($data, ['title','content','excerpt','category_id']))) {
                        $data['is_published'] = false;
                        $data['author_id'] = $data['author_id'] ?? auth()->id();
                        static::getModel()::create($data);
                    }
                    $this->redirect($this->getRedirectUrl());
                }),
        ];
    }

        public function autosaveDraft(): void
        {
                $data = $this->form->getState();
                if (!empty(Arr::only($data, ['title','content','excerpt','category_id'])) && !($data['is_published'] ?? false)) {
                        $data['is_published'] = false;
                        $data['author_id'] = $data['author_id'] ?? auth()->id();
                        static::getModel()::create($data);
                        $this->dispatchBrowserEvent('autosave-success');
                }
        }

        protected function getFooterScripts(): array
        {
                return [
                        <<<JS
                        (() => {
                            const key = 'ourotech.createpost.draft.' + (window.location.pathname || 'default');
                            function serializeForm() {
                                const title = document.querySelector('[name="data.title"]')?.value || '';
                                const excerpt = document.querySelector('[name="data.excerpt"]')?.value || '';
                                const content = document.querySelector('[name="data.content"]')?.value || '';
                                const category = document.querySelector('[name="data.category_id"]')?.value || '';
                                return { title, excerpt, content, category };
                            }

                            // Restore from localStorage on load
                            const saved = localStorage.getItem(key);
                            if (saved) {
                                try {
                                    const data = JSON.parse(saved);
                                    const setVal = (sel, val) => { const el = document.querySelector(sel); if (el && !el.value) el.value = val || ''; };
                                    setVal('[name="data.title"]', data.title);
                                    setVal('[name="data.excerpt"]', data.excerpt);
                                    setVal('[name="data.content"]', data.content);
                                    setVal('[name="data.category_id"]', data.category);
                                } catch {}
                            }

                            // Save to localStorage on input
                            document.addEventListener('input', () => {
                                localStorage.setItem(key, JSON.stringify(serializeForm()));
                            }, { capture: true });

                            // Periodic Livewire autosave
                            const interval = setInterval(() => {
                                if (window.Livewire) {
                                    window.Livewire.dispatch('autosaveDraft');
                                }
                            }, 10000);

                            // Before unload, trigger autosave
                            window.addEventListener('beforeunload', () => {
                                if (window.Livewire) {
                                    window.Livewire.dispatch('autosaveDraft');
                                }
                            });

                            // On successful publish/save, clear localStorage
                            window.addEventListener('autosave-success', () => {
                                // keep local cache, only clear on explicit save/publish
                            });
                        })();
                        JS,
                ];
        }
}
