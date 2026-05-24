<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('General Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        TextInput::make('sku')
                            ->label('SKU')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->nullable(),

                        TextInput::make('reference')
                            ->maxLength(255)
                            ->nullable(),
                    ])->columns(2),

                Section::make('Pricing & Stock')
                    ->schema([
                        TextInput::make('price')
                            ->numeric()
                            ->prefix('MAD')
                            ->nullable(),

                        TextInput::make('promo_price')
                            ->label('Promo Price')
                            ->numeric()
                            ->prefix('MAD')
                            ->nullable(),

                        Select::make('stock_status')
                            ->options([
                                'in_stock' => 'In Stock',
                                'on_demand' => 'On Demand',
                                'out_of_stock' => 'Out of Stock',
                            ])
                            ->default('in_stock')
                            ->required(),
                    ])->columns(3),

                Section::make('Classification')
                    ->schema([
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Select::make('brand_id')
                            ->label('Brand')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ])->columns(2),

                Section::make('Content')
                    ->schema([
                        Textarea::make('description')
                            ->rows(3)
                            ->nullable()
                            ->columnSpanFull(),

                        RichEditor::make('content')
                            ->nullable()
                            ->columnSpanFull(),
                    ]),

                Section::make('Specifications')
                    ->schema([
                        KeyValue::make('specs')
                            ->label('Specifications')
                            ->keyLabel('Property')
                            ->valueLabel('Value')
                            ->nullable()
                            ->columnSpanFull(),
                    ]),

                Section::make('Media')
                    ->description('Primary image + gallery')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Primary Image')
                            ->image()
                            ->directory('images/products')
                            ->nullable()
                            ->columnSpanFull(),
                        Repeater::make('images')
                            ->relationship('images')
                            ->label('Gallery Images')
                            ->schema([
                                FileUpload::make('path')
                                    ->label('Image')
                                    ->image()
                                    ->directory('images/products')
                                    ->required(),
                                TextInput::make('alt')
                                    ->label('Alt text')
                                    ->nullable()
                                    ->maxLength(255),
                                Toggle::make('is_primary')
                                    ->label('Primary'),
                                TextInput::make('sort_order')
                                    ->label('Order')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->columns(4)
                            ->columnSpanFull()
                            ->reorderable('sort_order')
                            ->defaultItems(0),
                    ]),

                Section::make('Options')
                    ->schema([
                        Toggle::make('is_featured')
                            ->label('Featured'),

                        Toggle::make('is_promo')
                            ->label('Promo'),

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),

                        TextInput::make('views')
                            ->numeric()
                            ->default(0)
                            ->disabled()
                            ->dehydrated(),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => $record->image_url)
                    ->size(60),

                TextColumn::make('images_count')
                    ->label('Images')
                    ->counts('images')
                    ->badge()
                    ->color('info')
                    ->toggleable(),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('brand.name')
                    ->label('Brand')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('price')
                    ->money('MAD')
                    ->sortable(),

                TextColumn::make('promo_price')
                    ->label('Promo')
                    ->money('MAD')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('stock_status')
                    ->label('Stock')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'in_stock' => 'success',
                        'on_demand' => 'warning',
                        'out_of_stock' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'in_stock' => 'In Stock',
                        'on_demand' => 'On Demand',
                        'out_of_stock' => 'Out of Stock',
                        default => $state,
                    }),

                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->toggleable(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('views')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('sort_order')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Active'),

                TernaryFilter::make('is_featured')
                    ->label('Featured'),

                TernaryFilter::make('is_promo')
                    ->label('Promo'),

                SelectFilter::make('stock_status')
                    ->options([
                        'in_stock' => 'In Stock',
                        'on_demand' => 'On Demand',
                        'out_of_stock' => 'Out of Stock',
                    ]),

                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('brand_id')
                    ->label('Brand')
                    ->relationship('brand', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
