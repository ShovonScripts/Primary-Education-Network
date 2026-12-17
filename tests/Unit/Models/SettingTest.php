<?php

namespace Tests\Unit\Models;

use App\Models\Setting;
use Tests\TestCase;

class SettingTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $setting = Setting::factory()->create();
        $this->assertInstanceOf(Setting::class, $setting);
    }

    public function test_value_cast_returns_string(): void
    {
        $setting = Setting::factory()->create(['value' => 'some value']);
        $this->assertIsString($setting->value);
        $this->assertEquals('some value', $setting->value);
    }

    public function test_get_value_returns_stored_string_value(): void
    {
        Setting::factory()->create(['key' => 'site.name', 'value' => 'ProDo', 'type' => 'string']);
        $this->assertEquals('ProDo', Setting::getValue('site.name'));
    }

    public function test_get_value_returns_default_when_key_not_found(): void
    {
        $result = Setting::getValue('nonexistent.key', 'default_value');
        $this->assertEquals('default_value', $result);
    }

    public function test_get_value_converts_boolean_type(): void
    {
        Setting::factory()->create(['key' => 'feature.enabled', 'value' => 'true', 'type' => 'boolean']);
        $this->assertTrue(Setting::getValue('feature.enabled'));
    }

    public function test_get_value_converts_integer_type(): void
    {
        Setting::factory()->create(['key' => 'items.per_page', 'value' => '25', 'type' => 'integer']);
        $this->assertSame(25, Setting::getValue('items.per_page'));
    }

    public function test_get_value_decodes_json_type(): void
    {
        Setting::factory()->create(['key' => 'config.json', 'value' => '{"key":"val"}', 'type' => 'json']);
        $result = Setting::getValue('config.json');
        $this->assertIsArray($result);
        $this->assertEquals('val', $result['key']);
    }

    public function test_set_value_creates_new_setting(): void
    {
        $setting = Setting::setValue('new.key', 'new_value', 'test_group', 'string');
        $this->assertInstanceOf(Setting::class, $setting);
        $this->assertEquals('new_value', $setting->value);
        $this->assertEquals('new.key', $setting->key);
    }

    public function test_set_value_updates_existing_setting(): void
    {
        Setting::factory()->create(['key' => 'update.key', 'value' => 'old_value', 'type' => 'string']);
        $setting = Setting::setValue('update.key', 'updated_value', 'test_group', 'string');

        $this->assertEquals('updated_value', $setting->value);
        $this->assertEquals(1, Setting::where('key', 'update.key')->count());
    }

    public function test_set_value_encodes_array_as_json(): void
    {
        $setting = Setting::setValue('array.key', ['foo' => 'bar'], 'test_group', 'json');
        $this->assertEquals('{"foo":"bar"}', $setting->value);
    }
}
