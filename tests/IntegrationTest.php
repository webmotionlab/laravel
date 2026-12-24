<?php

use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use WebMotionLab\Provider;

final class IntegrationTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
    }

    protected function getPackageProviders($app): array
    {
        return [LivewireServiceProvider::class, Provider::class];
    }

    public function test_disclosure(): void
    {
        $html = Blade::render('<x-lab::disclosure label="Plan" open>Weekly</x-lab::disclosure>');
        $this->assertStringContainsString('<summary>Plan</summary>', $html);
        $this->assertStringContainsString('Weekly', $html);
    }

    public function test_preference(): void
    {
        Livewire::test('lab-preferences')->assertSet('digest', 'weekly')
            ->set('digest', 'other')->call('save')->assertHasErrors('digest')
            ->set('digest', 'daily')->call('save')->assertHasNoErrors()
            ->assertDispatched('digest-updated', digest: 'daily')->assertSee('Saved for this session');
        Livewire::test('lab-preferences')->assertSet('digest', 'daily');
    }

    #[DataProvider('unsupportedPreferences')]
    public function test_unsupported_session_value_falls_back(mixed $stored): void
    {
        session(['lab.digest' => $stored]);
        Livewire::test('lab-preferences')->assertSet('digest', 'weekly')
            ->assertDontSee('Saved for this session')
            ->call('save')->assertHasNoErrors()
            ->assertSee('Saved for this session');
        $this->assertSame('weekly', session('lab.digest'));
    }

    public static function unsupportedPreferences(): array
    {
        return ['null' => [null], 'array' => [['daily']], 'retired option' => ['hourly'], 'loose match' => [true]];
    }
}
