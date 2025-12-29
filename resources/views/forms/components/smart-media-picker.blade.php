<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div x-data="{
        state: $wire.$entangle('{{ $getStatePath() }}'),
        openModal() {
            $dispatch('open-modal', { id: 'smart-media-picker-modal-{{ $getStatePath() }}' });
        }
    }">
        <!-- Preview Area -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4" x-show="state && state.length > 0">
             @php
                $mediaItems = $getSelectedMedia();
            @endphp
            
            @if($mediaItems instanceof \Illuminate\Support\Collection)
                @foreach($mediaItems as $media)
                    <div class="relative group">
                         <img src="{{ $media->getUrl() }}" class="h-24 w-full object-cover rounded-lg border border-gray-200 dark:border-gray-700">
                    </div>
                @endforeach
            @elseif($mediaItems)
                 <div class="relative group">
                     <img src="{{ $mediaItems->getUrl() }}" class="h-24 w-full object-cover rounded-lg border border-gray-200 dark:border-gray-700">
                </div>
            @endif
        </div>

        <!-- Trigger Button -->
        <x-filament::button
            type="button"
            icon="heroicon-o-photo"
            x-on:click="openModal()"
        >
            {{ $isMultiple() ? 'Select Media' : 'Select Image' }}
        </x-filament::button>

        <!-- Modal (Using Filament Modal would be ideal, but for now implementing a custom one wrapped in x-filament::modal if possible, or simple Blade modal) -->
        <!-- We will use standard Filament Modal if available or a custom Alpine modal -->
    </div>
    
    {{-- We need to render the Livewire component somewhere. 
         Ideally, this should be outside the loop or we use $dispatch to open a global modal. 
         For simplicity, let's put the logic to open the modal in the main layout or assume we have a global modal listener.
         
         Actually, let's inject the modal here but ensure unique ID.
    --}}
    
    <x-filament::modal id="smart-media-picker-modal-{{ $getStatePath() }}" width="5xl">
        <x-slot name="heading">
            Media Library
        </x-slot>

        @livewire('sandeep.smart-media-library.livewire.media-picker-modal', [
            'isMultiple' => $isMultiple(),
            'statePath' => $getStatePath(),
            'selected' => \Illuminate\Support\Arr::wrap($getState())
        ], key('modal-' . $getStatePath()))

    </x-filament::modal>

</x-dynamic-component>
