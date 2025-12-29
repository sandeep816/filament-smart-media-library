<div>
    <div class="flex items-center justify-between mb-4">
        <x-filament::input.wrapper>
            <x-filament::input
                type="search"
                wire:model.live.debounce.500ms="search"
                placeholder="Search media..."
            />
        </x-filament::input.wrapper>
        
        <x-filament::button wire:click="insertMedia" color="primary">
            Insert Selected {{ count($selectedMedia) > 0 ? '(' . count($selectedMedia) . ')' : '' }}
        </x-filament::button>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 h-96 overflow-y-auto p-2">
        @foreach($media as $item)
            <div 
                wire:click="toggleSelection({{ $item->id }})"
                class="relative cursor-pointer group rounded-lg overflow-hidden border-2 transition-all duration-200
                {{ in_array($item->id, $selectedMedia) ? 'border-primary-500 ring-2 ring-primary-200' : 'border-gray-200 dark:border-gray-700 hover:border-primary-400' }}"
            >
                <div class="aspect-square bg-gray-100 dark:bg-gray-800">
                    <img src="{{ $item->getUrl() }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                </div>
                
                @if(in_array($item->id, $selectedMedia))
                    <div class="absolute top-2 right-2 bg-primary-500 text-white rounded-full p-1 shadow-md">
                        <x-heroicon-s-check class="w-4 h-4" />
                    </div>
                @endif
                
                <div class="p-2 text-xs truncate bg-white dark:bg-gray-800">
                    {{ $item->name }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $media->links() }}
    </div>
</div>
