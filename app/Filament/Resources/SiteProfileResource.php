<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteProfileResource\Pages;
use App\Filament\Resources\SiteProfileResource\RelationManagers;
use App\Models\SiteProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SiteProfileResource extends Resource
{
    protected static ?string $model = SiteProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    
    protected static ?string $navigationLabel = 'Profil Site';
    
    protected static ?string $modelLabel = 'Site Profile';
    
    protected static ?string $navigationGroup = 'Pengaturan';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pribadi')
                    ->schema([
                        Forms\Components\TextInput::make('owner_name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\FileUpload::make('photo_path')
                            ->label('Foto Profil')
                            ->image()
                            ->directory('profile-photos')
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1:1',
                            ])
                            ->maxSize(2048)
                            ->helperText('Upload foto profil (max 2MB)'),
                        
                        Forms\Components\RichEditor::make('bio')
                            ->label('Bio / Tentang')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'link',
                                'bulletList',
                                'orderedList',
                                'undo',
                                'redo',
                            ])
                            ->helperText('Ceritakan tentang diri Anda'),
                    ])->columns(2),
                
                Forms\Components\Section::make('Social Media & Kontak')
                    ->schema([
                        Forms\Components\Repeater::make('social_links')
                            ->label('Social Media Links')
                            ->schema([
                                Forms\Components\Select::make('platform')
                                    ->label('Platform')
                                    ->options([
                                        'email' => 'Email',
                                        'website' => 'Website',
                                        'github' => 'GitHub',
                                        'linkedin' => 'LinkedIn',
                                        'twitter' => 'Twitter/X',
                                        'instagram' => 'Instagram',
                                        'facebook' => 'Facebook',
                                        'youtube' => 'YouTube',
                                    ])
                                    ->required(),
                                
                                Forms\Components\TextInput::make('url')
                                    ->label('URL/Link')
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Social Media')
                            ->collapsible(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo_path')
                    ->label('Foto')
                    ->circular(),
                
                Tables\Columns\TextColumn::make('owner_name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('bio')
                    ->label('Bio')
                    ->limit(50)
                    ->html(),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => auth()->user()->can('delete_site_profiles')),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()->can('delete_site_profiles')),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSiteProfiles::route('/'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_site_profiles');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create_site_profiles');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->can('edit_site_profiles');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->can('delete_site_profiles');
    }
}
