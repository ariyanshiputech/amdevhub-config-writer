<?php

namespace Amdevhub\ConfigWriter\Tests;

use Amdevhub\ConfigWriter\ConfigWriter;

class ConfigWriterTest extends TestCase
{
    public function test_can_be_instantiated()
    {
        $instance = new ConfigWriter;
        $this->assertInstanceOf(ConfigWriter::class, $instance);
    }

    public function test_can_set_get_and_persist_values()
    {
        $storage = $this->app->storagePath().'/app/config-writer-test.json';

        // ensure clean state
        if (file_exists($storage)) {
            @unlink($storage);
        }

        $writer = new ConfigWriter($storage);

        $writer->set('foo.bar', 'baz');
        $this->assertSame('baz', $writer->get('foo.bar'));

        $saved = $writer->save();
        $this->assertTrue($saved, 'save() should return true');
        $this->assertFileExists($storage);

        $contents = json_decode(file_get_contents($storage), true);
        $this->assertSame('baz', $contents['foo']['bar']);

        // cleanup
        @unlink($storage);
    }

    public function test_can_export_as_php_config()
    {
        $storage = $this->app->storagePath().'/app/config-writer-test.json';
        if (file_exists($storage)) {
            @unlink($storage);
        }

        $writer = new ConfigWriter($storage);
        $writer->set('alpha', ['one' => 1, 'two' => 2]);
        $writer->save();

        $target = $this->app->configPath().'/config-writer.generated.php';
        if (file_exists($target)) {
            @unlink($target);
        }

        $exported = $writer->exportAsPhpConfig($target);
        $this->assertTrue($exported, 'exportAsPhpConfig should succeed');
        $this->assertFileExists($target);

        $loaded = include $target;
        $this->assertIsArray($loaded);
        $this->assertArrayHasKey('alpha', $loaded);

        // cleanup
        @unlink($storage);
        @unlink($target);
    }
}
