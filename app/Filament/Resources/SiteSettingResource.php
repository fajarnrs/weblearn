<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Filament\Resources\SiteSettingResource\RelationManagers;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    
    protected static ?string $navigationLabel = 'Site Settings';
    
    protected static ?string $modelLabel = 'Site Settings';
    
    protected static ?string $navigationGroup = 'Pengaturan';
    
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('� Site Identity')
                    ->description('Nama dan tagline website')
                    ->schema([
                        Forms\Components\TextInput::make('site_name')
                            ->label('Nama Website')
                            ->placeholder('Ourotech')
                            ->helperText('Nama website yang muncul di navbar dan footer'),
                        
                        Forms\Components\TextInput::make('site_tagline')
                            ->label('Tagline')
                            ->placeholder('Knowledge Hub')
                            ->helperText('Tagline/subtitle yang muncul di bawah nama website'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('�🎨 Site Icon & Logo')
                    ->description('Upload icon/logo untuk navbar dan footer')
                    ->schema([
                        Forms\Components\FileUpload::make('site_icon')
                            ->label('Site Icon/Logo')
                            ->image()
                            ->directory('site-assets')
                            ->maxSize(3072)
                            ->helperText('Format: PNG/SVG (max 3MB). Icon akan muncul di navbar dan footer.')
                            ->columnSpanFull(),
                    ]),
                
                Forms\Components\Section::make('📝 Footer Content')
                    ->description('Konten yang muncul di bagian footer website')
                    ->schema([
                        Forms\Components\Textarea::make('footer_description')
                            ->label('Deskripsi Footer')
                            ->rows(3)
                            ->helperText('Teks deskripsi yang muncul di footer website')
                            ->placeholder('Portal dokumentasi dan artikel teknis untuk berbagi pengetahuan...')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('site_icon')
                    ->label('Site Icon')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-icon.png')),
                
                Tables\Columns\TextColumn::make('footer_description')
                    ->label('Footer Description')
                    ->limit(50)
                    ->wrap(),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSiteSettings::route('/'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_site_settings');
    }

    public static function canCreate(): bool
    {
        return false; // Only one settings record
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->can('edit_site_settings');
    }

    public static function canDelete($record): bool
    {
        return false; // Cannot delete settings
    }
}
