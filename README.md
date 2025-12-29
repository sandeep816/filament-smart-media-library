# Smart Media Library

A robust, WordPress-style centralized media library for Filament Admin Panel.

This plugin provides a dedicated "Smart Media" section in your admin panel where you can upload, manage, and arrange your media files with a beautiful grid layout.

## Features Status

### Core Features

-   [x] **Centralized Library**: Single unified place for all media.
-   [x] **Drag & Drop Upload**: Seamless drag-and-drop interface.
-   [x] **Grid View**: Beautiful masonry-style grid for browsing.
-   [ ] **List View**: Toggle-able list view for detailed file info.
-   [x] **Bulk Upload**: Upload multiple files at once.
-   [x] **Search**: Instantly find files by filename.
-   [ ] **Filter by Type**: Filtering for Images, Videos, Documents.
-   [x] **Metadata**: Edit Alt Text, Title, and Description.
-   [x] **Copy URL**: One-click ID/URL copying.
-   [x] **Thumbnails**: Automatic preview creation.

### Advanced Features (Planned)

-   [ ] **Media Picker Modal**: Select images directly in forms (Coming Soon).
-   [ ] **Folders / Collections**: Organize media into virtual folders.
-   [ ] **Image Editor**: Crop, rotate, and resize within the admin.
-   [ ] **Duplicate Detection**: Prevent uploading same file twice.
-   [ ] **Usage Tracking**: See where an image is used.

## Table of Contents

-   [Installation](#installation)
-   [Usage](#usage)
-   [Configuration](#configuration)
-   [Contributing](#contributing)
-   [License](#license)

## Installation

### 1. Require the Package

Add the package to your `composer.json` (Local or via Packagist):

```bash
composer require sandeep/smart-media-library
```

### 2. Register the Plugin

Add the plugin to your `AdminPanelProvider.php`:

```php
use Sandeep\SmartMediaLibrary\SmartMediaLibraryPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugin(new SmartMediaLibraryPlugin());
}
```

### 3. Run Migrations

Ensure you have the Spatie Media Library migrations running:

```bash
php artisan migrate
```

## Usage

1.  **Access**: Go to **Smart Media** in your Admin Panel sidebar.
2.  **Upload**: Click the **Upload Media** button in the top right.
3.  **Manage**:
    -   Hover over an image card to see actions.
    -   Click the **Copy** icon to get the URL.
    -   Click the **Edit** icon to change details.

## Configuration

Currently, the plugin uses zero-configuration logic.

-   **Model**: Uses `Sandeep\SmartMediaLibrary\Models\Media` (extends Spatie Media).
-   **Disk**: Uses your default configured filesystem disk (e.g., `public` or `s3`).

To customize the disk or other settings, ensure your standard `config/media-library.php` is set up correctly.

## Contributing

We welcome contributions! Please submit Pull Requests for any enhancements.

## License

The MIT License (MIT).
