<?php

namespace Sandeep\SmartMediaLibrary\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Sandeep\SmartMediaLibrary\Models\Media;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;

class MediaPickerModal extends Component implements HasForms
{
    use InteractsWithForms;
    use WithPagination;

    public $search = '';
    public $selectedMedia = []; // Array of IDs
    public $isMultiple = false;
    public $statePath = null; // To communicate back to the form

    public function mount(bool $isMultiple = false, string $statePath = null, array $selected = [])
    {
        $this->isMultiple = $isMultiple;
        $this->statePath = $statePath;
        $this->selectedMedia = $selected;
    }

    public function render()
    {
        $query = Media::query()
            ->latest();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('file_name', 'like', '%' . $this->search . '%');
        }

        return view('smart-media-library::livewire.media-picker-modal', [
            'media' => $query->paginate(12),
        ]);
    }

    public function toggleSelection($id)
    {
        if ($this->isMultiple) {
            if (in_array($id, $this->selectedMedia)) {
                $this->selectedMedia = array_diff($this->selectedMedia, [$id]);
            } else {
                $this->selectedMedia[] = $id;
            }
        } else {
            // Single select: toggle off if same, or switch to new
            if (in_array($id, $this->selectedMedia)) {
                $this->selectedMedia = [];
            } else {
                $this->selectedMedia = [$id];
            }
        }
    }

    public function insertMedia()
    {
        $this->dispatch('media-picked', statePath: $this->statePath, media: $this->selectedMedia);
    }
}
