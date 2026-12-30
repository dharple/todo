<?php

/**
 * This file is part of the TodoList package.
 *
 * (c) Doug Harple <dharple@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Tests\Feature\Http;

use App\Models\Item;
use App\Models\Section;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The home page script draws both charts if it finds the first one, so the page
 * must have both or neither.
 */
class HomePageChartTest extends TestCase
{
    use RefreshDatabase;

    /**
     * The authenticated user for requests.
     */
    private User $user;

    /**
     * Creates and logs in a user.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'fullname' => 'Test User',
            'password' => 'hashed',
            'timezone' => 'UTC',
            'username' => 'testuser',
        ]);

        $this->actingAs($this->user);
    }

    /**
     * Both charts are shown once an item is completed.
     */
    public function testChartsAreShownWithCompletedItems(): void
    {
        $section = Section::create([
            'name'    => 'Section',
            'status'  => 'Active',
            'user_id' => $this->user->id,
        ]);

        Item::create([
            'completed_at' => Carbon::now(),
            'priority'     => 5,
            'section_id'   => $section->id,
            'status'       => 'Closed',
            'task'         => 'Task',
            'user_id'      => $this->user->id,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="tasksByWeek"', false)
            ->assertSee('id="tasksByWeek2"', false);
    }

    /**
     * Neither chart is shown without completed items.
     */
    public function testChartsAreHiddenWithoutCompletedItems(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="tasksByWeek"', false)
            ->assertDontSee('id="tasksByWeek2"', false);
    }
}
