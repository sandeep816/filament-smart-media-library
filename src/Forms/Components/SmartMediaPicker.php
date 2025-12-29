<?php

namespace Sandeep\SmartMediaLibrary\Forms\Components;

use Filament\Forms\Components\Field;
use Sandeep\SmartMediaLibrary\Models\Media;

class SmartMediaPicker extends Field
{
    protected string $view = 'smart-media-library::forms.components.smart-media-picker';

    protected bool $isMultiple = false;
    protected bool $allowsUpload = true;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function multiple(bool $condition = true): static
    {
        $this->isMultiple = $condition;

        return $this;
    }

    public function allowUpload(bool $condition = true): static
    {
        $this->allowsUpload = $condition;

        return $this;
    }

    public function isMultiple(): bool
    {
        return $this->isMultiple;
    }

    public function allowsUpload(): bool
    {
        return $this->allowsUpload;
    }

    public function getSelectedMedia()
    {
        $state = $this->getState();

        if (blank($state)) {
            return collect();
        }

        if ($this->isMultiple()) {
            if (! is_array($state)) {
                 $state = [$state];
            }
            return Media::whereIn('id', $state)->get();
        }

        return Media::find($state);
    }
}
