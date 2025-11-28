<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    
    protected static ?string $navigationLabel = 'Posts';
    
    protected static ?string $modelLabel = 'Post';
    
    protected static ?string $navigationGroup = 'Content Management';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Post')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => 
                                $operation === 'create' ? $set('slug', Str::slug($state)) : null
                            ),
                        
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('URL-friendly version dari judul'),
                        
                        Forms\Components\Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nama Kategori')
                                    ->required(),
                                Forms\Components\ColorPicker::make('color')
                                    ->label('Warna')
                                    ->default('#6366f1'),
                            ])
                            ->helperText('Pilih kategori. Icon bisa diupload nanti di menu Kategori'),
                        
                        Forms\Components\Textarea::make('excerpt')
                            ->label('Ringkasan')
                            ->rows(3)
                            ->maxLength(500)
                            ->helperText('Ringkasan singkat yang muncul di listing')
                            ->columnSpanFull(),
                    ])->columns(2),
                
                Forms\Components\Section::make('Konten')
                    ->schema([
                        Forms\Components\FileUpload::make('docx_file')
                            ->label('📄 Upload File Word (Opsional)')
                            ->disk('local')
                            ->directory('docx-uploads')
                            ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->maxSize(51200) // 50MB
                            ->helperText('Upload file .docx untuk auto-convert ke konten HTML. Maksimal 50MB.')
                            ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                                if (!$state) {
                                    return;
                                }
                                
                                try {
                                    // Check if it's a TemporaryUploadedFile or string path
                                    if (is_object($state) && method_exists($state, 'getRealPath')) {
                                        $filePath = $state->getRealPath();
                                    } elseif (is_string($state)) {
                                        $filePath = storage_path('app/' . $state);
                                    } else {
                                        throw new \Exception('Format file tidak valid');
                                    }
                                    
                                    if (!file_exists($filePath)) {
                                        throw new \Exception('File tidak ditemukan: ' . $filePath);
                                    }
                                    
                                    // Convert DOCX to HTML
                                    $result = \App\Services\DocxToHtmlConverter::convert($filePath);
                                    
                                    // Set the content - use deferred to ensure it updates
                                    $set('content', $result['html']);
                                    
                                    // Show success notification
                                    \Filament\Notifications\Notification::make()
                                        ->title('✅ Konversi Berhasil!')
                                        ->success()
                                        ->body('File Word berhasil dikonversi. Scroll ke bawah untuk melihat konten yang sudah terisi.' . 
                                               (count($result['images']) > 0 ? ' Ditemukan ' . count($result['images']) . ' gambar.' : ''))
                                        ->duration(5000)
                                        ->send();
                                        
                                } catch (\Exception $e) {
                                    \Filament\Notifications\Notification::make()
                                        ->title('❌ Konversi Gagal')
                                        ->danger()
                                        ->body($e->getMessage())
                                        ->send();
                                        
                                    // Clear the upload
                                    $set('docx_file', null);
                                }
                            })
                            ->columnSpanFull(),
                        
                        Forms\Components\RichEditor::make('content')
                            ->label('Konten Utama')
                            ->required()
                            ->columnSpanFull()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('post-images')
                            ->fileAttachmentsVisibility('public')
                            ->toolbarButtons([
                                'attachFiles',
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h1',
                                'h2',
                                'h3',
                                'h4',
                                'h5',
                                'h6',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'table',
                                'underline',
                                'undo',
                            ])
                            ->helperText('💡 Code Block: Gunakan tombol Code Block untuk command/code. Otomatis terdeteksi: bash/shell (ada $, sudo), PHP (ada <?php), JavaScript (ada function/const/let). Untuk indent list: buat nested list dengan klik Ordered List di dalam list item.'),
                        
                        Forms\Components\Repeater::make('references')
                            ->label('Referensi')
                            ->schema([
                                Forms\Components\Select::make('type')
                                    ->label('Tipe Referensi')
                                    ->options([
                                        'web' => '🌐 Web/URL',
                                        'book' => '📚 Buku',
                                    ])
                                    ->required()
                                    ->live()
                                    ->default('web'),
                                
                                // Fields untuk Web/URL
                                Forms\Components\Grid::make(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('source')
                                            ->label('Sumber')
                                            ->placeholder('Contoh: WHO')
                                            ->required(),
                                        
                                        Forms\Components\TextInput::make('year')
                                            ->label('Tahun')
                                            ->placeholder('Contoh: 2022')
                                            ->numeric()
                                            ->maxLength(4),
                                        
                                        Forms\Components\TextInput::make('url')
                                            ->label('URL')
                                            ->placeholder('https://...')
                                            ->url(),
                                    ])
                                    ->visible(fn (Forms\Get $get) => $get('type') === 'web'),
                                
                                // Fields untuk Buku (Format akademik)
                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('author')
                                            ->label('Penulis')
                                            ->placeholder('Nama penulis')
                                            ->required(),
                                        
                                        Forms\Components\TextInput::make('year')
                                            ->label('Tahun Terbit')
                                            ->placeholder('2022')
                                            ->numeric()
                                            ->maxLength(4)
                                            ->required(),
                                        
                                        Forms\Components\TextInput::make('title')
                                            ->label('Judul Buku')
                                            ->placeholder('Judul lengkap buku')
                                            ->required()
                                            ->columnSpanFull(),
                                        
                                        Forms\Components\TextInput::make('publisher')
                                            ->label('Penerbit')
                                            ->placeholder('Nama penerbit'),
                                        
                                        Forms\Components\TextInput::make('city')
                                            ->label('Kota Terbit')
                                            ->placeholder('Jakarta'),
                                        
                                        Forms\Components\TextInput::make('edition')
                                            ->label('Edisi (Optional)')
                                            ->placeholder('Edisi ke-'),
                                        
                                        Forms\Components\TextInput::make('pages')
                                            ->label('Halaman (Optional)')
                                            ->placeholder('hal. 10-20'),
                                    ])
                                    ->visible(fn (Forms\Get $get) => $get('type') === 'book'),
                            ])
                            ->addActionLabel('➕ Add to referensi')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => 
                                $state['type'] === 'web' 
                                    ? ($state['source'] ?? 'Web Reference')
                                    : ($state['author'] ?? 'Book Reference')
                            )
                            ->helperText('Daftar referensi yang digunakan dalam post ini')
                            ->columnSpanFull()
                            ->defaultItems(0),
                    ])->columns(1),
                
                Forms\Components\Section::make('📸 Featured Image')
                    ->description('Upload gambar thumbnail untuk artikel')
                    ->schema([
                        Forms\Components\FileUpload::make('featured_image')
                            ->label('Gambar Artikel')
                            ->image()
                            ->disk('public')
                            ->directory('featured-images')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                            ])
                            ->helperText('Upload gambar featured untuk artikel (max 5MB, ratio 16:9 recommended)')
                            ->columnSpanFull(),
                    ]),
                
                Forms\Components\Section::make('Pengaturan')
                    ->schema([
                        Forms\Components\Toggle::make('is_published')
                            ->label('Publish')
                            ->default(false)
                            ->helperText('Aktifkan untuk mempublikasikan post'),
                        
                        Forms\Components\DateTimePicker::make('published_at')
                            ->label('Tanggal Publish')
                            ->default(now())
                            ->helperText('Tanggal post dipublikasikan'),
                        
                        Forms\Components\Select::make('author_id')
                            ->label('Author')
                            ->relationship('author', 'name')
                            ->default(fn () => auth()->id())
                            ->required(),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn ($record) => $record->category?->color ?? 'gray')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('author.name')
                    ->label('Author')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_published')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                
                Tables\Columns\TextColumn::make('views_count')
                    ->label('Views')
                    ->counts('views')
                    ->badge()
                    ->color('success')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Published')
                    ->dateTime('d M Y')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Status Publish')
                    ->placeholder('Semua')
                    ->trueLabel('Published')
                    ->falseLabel('Draft'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => auth()->user()->can('delete_posts')),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()->can('delete_posts')),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_posts');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->can('create_posts');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->can('edit_posts');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->can('delete_posts');
    }
}
