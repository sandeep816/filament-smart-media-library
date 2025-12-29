# Smart Media Library

A robust, WordPress-style centralized media library for Filament Admin Panel.

This plugin provides a dedicated "Smart Media" section in your admin panel where you can upload, manage, and arrange your media files with a beautiful grid layout.

## Features

-   **Grid View**: Visual card-based layout for easy media browsing.
-   **Bulk Upload**: Drag and drop multiple files to upload instantly.
-   **Quick Actions**:
    -   **Copy URL**: One-click copy to clipboard.
    -   **Download**: Download files directly.
    -   **Edit Metadata**: Manage Alt Text, Title, and Description.
-   **Search & Filter**: Find files quickly by name.
-   **Newest First**: Automatically sorts uploads to show the latest files at the top.
-   **Zero Config**: Works out of the box with standard Spatie Media Library tables.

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
