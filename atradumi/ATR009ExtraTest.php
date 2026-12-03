<?php

namespace Tests\Tickets\Extra;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ATR-009, additional checks: the fix must not break what worked before.
 * This file is not part of the students' repository. GitHub downloads it during the checks.
 */
class ATR009ExtraTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_filter_still_works_with_oldest_first(): void
    {
        Item::factory()->create(['title' => 'Vecā atslēga', 'category' => 'keys', 'found_on' => '2026-01-10']);
        Item::factory()->create(['title' => 'Zila šalle', 'category' => 'clothing', 'found_on' => '2026-01-05']);

        $this->get('/items?category=keys&sort=oldest')
            ->assertOk()
            ->assertSee('Vecā atslēga')
            ->assertDontSee('Zila šalle');
    }

    public function test_search_still_works_with_oldest_first(): void
    {
        Item::factory()->create(['title' => 'Melni cimdi', 'found_on' => '2026-01-10']);
        Item::factory()->create(['title' => 'Zila cepure', 'found_on' => '2026-01-05']);

        $this->get('/items?q=cimdi&sort=oldest')
            ->assertOk()
            ->assertSee('Melni cimdi')
            ->assertDontSee('Zila cepure');
    }

    public function test_newest_first_is_still_the_default(): void
    {
        Item::factory()->create(['title' => 'Vecā atslēga', 'category' => 'keys', 'found_on' => '2026-01-10']);
        Item::factory()->create(['title' => 'Jaunā atslēga', 'category' => 'keys', 'found_on' => '2026-02-10']);

        $this->get('/items?category=keys')
            ->assertOk()
            ->assertSeeInOrder(['Jaunā atslēga', 'Vecā atslēga']);
    }
}
