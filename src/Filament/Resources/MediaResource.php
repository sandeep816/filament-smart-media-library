<?php

namespace Sandeep\SmartMediaLibrary\Filament\Resources;

use Sandeep\SmartMediaLibrary\Filament\Resources\MediaResource\Pages;
use Sandeep\SmartMediaLibrary\Models\Media;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Actions\Action;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\Split;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-photo';
    
    protected static string|\UnitEnum|null $navigationGroup = null;

    protected static ?string $navigationLabel = 'Smart Media';
    
    protected static ?string $modelLabel = 'Media';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('file_name')
                    ->disabled()
                    ->visible(false), // Hidden placeholder

                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('file_name')
                    ->disabled(),
                TextInput::make('mime_type')
                    ->disabled(),
                TextInput::make('size')
                     ->formatStateUsing(fn ($state) => number_format($state / 1024, 2) . ' KB')
                    ->disabled(),
                Textarea::make('custom_properties.alt')
                    ->label('Alt Text')
                    ->rows(2),
                Textarea::make('custom_properties.title')
                    ->label('Title')
                    ->rows(2),
                Textarea::make('custom_properties.description')
                    ->label('Description')
                    ->rows(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->contentGrid([
                'md' => 4,
                'xl' => 6,
            ])
            ->columns([
                Stack::make([
                    ImageColumn::make('url')
                        ->state(function (Media $record) {
                            return $record->getUrl();
                        })
                        ->height('160px') // Fixed height for uniformity
                        ->width('100%')   // Full width of the card
                        ->extraImgAttributes(['class' => 'object-cover w-full h-40 rounded-t-lg']), // Match h-40 (160px)
                    
                    Stack::make([
                        TextColumn::make('name')
                            ->weight(FontWeight::Bold)
                            ->searchable()
                            ->limit(20),
                        TextColumn::make('size')
                            ->formatStateUsing(fn ($state) => number_format($state / 1024, 1) . ' KB')
                            ->color('gray')
                            ->size('xs'),
                    ])->space(1)->extraAttributes(['class' => 'p-3']),
                ])->space(0)->extraAttributes(['class' => 'bg-white shadow rounded-lg overflow-hidden']),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
                Action::make('copy_url')
                    ->icon('heroicon-o-clipboard')
                    ->label('Copy URL')
                    ->action(function () {}) // We'll handle this with JS or a notification, or just show the URL in a modal
                    ->extraAttributes(function (Media $record) {
                         // Using Alpine.js to copy to clipboard
                        return [
                            'x-on:click' => 'window.navigator.clipboard.writeText("'. $record->getUrl() .'"); $tooltip("Copied!", { timeout: 1500 });',
                        ];
                    }),
                 Action::make('download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->label('Download')
                    ->url(fn (Media $record) => $record->getUrl())
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMedia::route('/'),
            // 'create' => Pages\CreateMedia::route('/create'), // We might implement a custom create action on list page instead
            'edit' => Pages\EditMedia::route('/{record}/edit'),
        ];
    }
}
