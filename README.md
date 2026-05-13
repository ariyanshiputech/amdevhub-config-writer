# Config Writer

Config Writer is a Laravel package for safely persisting runtime configuration to disk, then reading and exporting those values in a predictable way.

## Features

- Runtime key-value configuration management
- Dot-notation support for nested keys
- Safe atomic writes with file locking
- JSON storage and PHP config export
- Configurable storage path and auto-persist behavior
- Laravel package auto-discovery support

## Requirements

- PHP 8.2+
- Laravel 12+ (`illuminate/support` ^12)

## Installation

```bash
composer require amdevhub/config-writer
```

## Publish Configuration

```bash
php artisan vendor:publish --tag="config-writer-config"
```

Published file: `config/config-writer.php`

## Configuration

```php
return [
    'enabled' => env('CONFIG_WRITER_ENABLED', true),
    'storage_file' => env('CONFIG_WRITER_STORAGE_FILE', storage_path('app/config-writer.json')),
    'auto_persist' => env('CONFIG_WRITER_AUTO_PERSIST', false),
];
```

## Usage

```php
use Amdevhub\ConfigWriter\ConfigWriter;

$writer = new ConfigWriter();

// Set values
$writer->set('app.theme', 'dark');
$writer->set('features.registration.enabled', true);

// Read values
$theme = $writer->get('app.theme');
$all = $writer->all();

// Persist to JSON file
$writer->save();

// Export current values as PHP config array file
$writer->exportAsPhpConfig(config_path('runtime-settings.php'));
```

## API Reference

### Constructor

```php
public function __construct(?string $storageFile = null)
```

- `$storageFile`: Optional path to a JSON storage file.

### Methods

- `get(?string $key = null, mixed $default = null): mixed`
- `all(): array`
- `set(string $key, mixed $value): void`
- `delete(string $key): void`
- `import(array $data, bool $merge = true): void`
- `save(): bool`
- `exportAsPhpConfig(string $targetPath): bool`

## Testing

```bash
composer test
```

## Code Quality

```bash
composer analyse
composer format
composer format-test
```

## License

MIT. See `LICENSE`.
