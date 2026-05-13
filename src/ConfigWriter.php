<?php

namespace Amdevhub\ConfigWriter;

use Illuminate\Support\Arr;

class ConfigWriter
{
    protected string $storageFile;

    protected array $data = [];

    /**
     * Create a new ConfigWriter instance.
     */
    public function __construct(?string $storageFile = null)
    {
        $this->storageFile = $storageFile ?: $this->defaultStoragePath();

        $this->load();
    }

    protected function defaultStoragePath(): string
    {
        if (function_exists('config')) {
            $cfg = config('config-writer.storage_file');
            if (! empty($cfg)) {
                return $cfg;
            }
        }

        return storage_path('app/config-writer.json');
    }

    protected function load(): void
    {
        if (! is_file($this->storageFile)) {
            $this->data = [];

            return;
        }

        $contents = @file_get_contents($this->storageFile);
        $this->data = $contents ? json_decode($contents, true) ?? [] : [];
    }

    public function get(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->data;
        }

        return Arr::get($this->data, $key, $default);
    }

    public function all(): array
    {
        return $this->data;
    }

    public function set(string $key, mixed $value): void
    {
        Arr::set($this->data, $key, $value);

        if (function_exists('config') && config('config-writer.auto_persist', false)) {
            $this->save();
        }
    }

    public function delete(string $key): void
    {
        Arr::forget($this->data, $key);

        if (function_exists('config') && config('config-writer.auto_persist', false)) {
            $this->save();
        }
    }

    public function import(array $data, bool $merge = true): void
    {
        if ($merge) {
            $this->data = array_replace_recursive($this->data, $data);
        } else {
            $this->data = $data;
        }
    }

    /**
     * Save the current data to disk using an atomic write with locking.
     */
    public function save(): bool
    {
        $dir = dirname($this->storageFile);
        if (! is_dir($dir)) {
            if (! @mkdir($dir, 0755, true) && ! is_dir($dir)) {
                return false;
            }
        }

        $tmp = $this->storageFile.'.tmp';
        $payload = json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        $fp = @fopen($tmp, 'wb');
        if ($fp === false) {
            return false;
        }

        try {
            if (! flock($fp, LOCK_EX)) {
                fclose($fp);
                @unlink($tmp);

                return false;
            }

            fwrite($fp, $payload);
            fflush($fp);
            flock($fp, LOCK_UN);
            fclose($fp);

            if (! @rename($tmp, $this->storageFile)) {
                // Attempt to copy as fallback
                if (@copy($tmp, $this->storageFile)) {
                    @unlink($tmp);

                    return true;
                }

                @unlink($tmp);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            @fclose($fp);
            @unlink($tmp);

            return false;
        }
    }

    /**
     * Export the current settings as a PHP config file (returns bool).
     */
    public function exportAsPhpConfig(string $targetPath): bool
    {
        $dir = dirname($targetPath);
        if (! is_dir($dir)) {
            if (! @mkdir($dir, 0755, true) && ! is_dir($dir)) {
                return false;
            }
        }

        $export = "<?php\n\nreturn ".var_export($this->data, true).";\n";
        $tmp = $targetPath.'.tmp';

        if (@file_put_contents($tmp, $export) === false) {
            @unlink($tmp);

            return false;
        }

        if (! @rename($tmp, $targetPath)) {
            if (@copy($tmp, $targetPath)) {
                @unlink($tmp);

                return true;
            }
            @unlink($tmp);

            return false;
        }

        return true;
    }
}
