<?php

use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase;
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

    public function test_quantity_and_estimate(): void
    {
        $html = Blade::render('<x-lab::quantity label="Seats" name="count" max="20" />');
        $this->assertStringContainsString('name="count"', $html);
        $this->assertStringContainsString('max="20"', $html);
        Livewire::test('lab-estimate')->assertSee('Seats at €12 each')
            ->set('quantity', '4')->call('calculate')->assertSee('Last estimate · €48')
            ->set('quantity', '21')->call('calculate')->assertHasErrors('quantity')
            ->assertDontSee('Last estimate')
            ->set('quantity', '1.2')->call('calculate')->assertHasErrors('quantity')
            ->set('quantity', '20')->call('calculate')->assertHasNoErrors()->assertSee('Last estimate · €240');
    }
}
