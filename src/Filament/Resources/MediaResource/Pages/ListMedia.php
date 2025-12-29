<?php

namespace Sandeep\SmartMediaLibrary\Filament\Resources\MediaResource\Pages;

use Sandeep\SmartMediaLibrary\Filament\Resources\MediaResource;
use Sandeep\SmartMediaLibrary\Models\Media;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;

class ListMedia extends ListRecords
{
    protected static string $resource = MediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('upload')
                ->label('Upload Media')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    FileUpload::make('files')
                        ->label('Files')
                        ->multiple()
                        ->directory('media-library') // Save directly to destination
                        ->preserveFilenames()
                        ->storeFileNamesIn('original_filenames')
                        ->required(),
                ])
                ->action(function (array $data) {
                    // $data['files'] contains array of paths relative to disk (e.g. 'media-library/image.jpg')
                    // For each file, we create a Media record directly.
                    // Note: This bypasses Spatie's addMedia() logic which handles optimization/conversions.
                    // Ideally we should use Spatie's logic.
                    // Hack: Attach to the current user (author).
                    
                    // Better approach:
                    // 1. We have the temp file (if using standard FileUpload without directory, it's in livewire-tmp).
                    // 2. Here we used direct storage.
                    
                    foreach ($data['files'] as $path) {
                        $fullPath = Storage::disk('public')->path($path);
                        $filename = basename($path);
                        $mimeType = Storage::disk('public')->mimeType($path);
                        $size = Storage::disk('public')->size($path);
                        
                        // Create Basic Media Record
                        // We are manually inserting into the media table because we don't have a model to "attach" to easily without a "Library" model.
                        // However, Spatie Media Library is polymorphic. We can leave model_type/model_id null? 
                        // Usually nullable morphs are allowed if schema permits. 
                        // Check schema: model_type and model_id might be index but usually not nullable by default in Spatie migration.
                        // But wait, the user wants a centralized library.
                        // If we can't be null, we must attach to something.
                        // Let's attach to the Author (User) just to satisfy the constraint, separate collection 'library'.
                        
                       // Actually, let's try to use the `Spatie\MediaLibrary\MediaCollections\FileAdder` directly?
                       // It requires a subject.
                       
                       // Alternative: A dummy record.
                       
                       // Let's assume for now we attach to auth()->user().
                       $user = auth()->user();
                       if ($user) {
                           // We need to move the file from 'media-library/...' to where Spatie wants it?
                           // Spatie organizes by ID. '1/image.jpg'.
                           // The FileUpload put it in 'media-library/image.jpg'.
                           
                           // Easiest is to let Spatie allow "Unattached" media? No, it's designed for models.
                           // Unless we create a special 'GlobalMedia' model that has one record.
                           
                           // Let's try attaching to the Admin User for now.
                            try {
                                // $path is strictly relative to public disk.
                                // We want to import this file.
                                $user->addMediaFromDisk($path, 'public')
                                     ->toMediaCollection('library'); 
                            } catch (\Exception $e) {
                                Notification::make()->title('Error uploading ' . $filename)->danger()->send();
                            }
                       }
                    }
                    
                    Notification::make()->title('Media Uploaded')->success()->send();
                }),
        ];
    }
}
