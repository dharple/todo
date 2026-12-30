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
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Forms should keep what was entered when a save fails, and start fresh when
 * it succeeds.
 */
class FormInputTest extends TestCase
{
    use RefreshDatabase;

    /**
     * An item that belongs to the user.
     */
    private Item $item;

    /**
     * The section that forms don't select by default.
     */
    private Section $section;

    /**
     * The authenticated user for requests.
     */
    private User $user;

    /**
     * Creates and logs in a user with two sections and an item.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'fullname' => 'Test User',
            'password' => 'hashed',
            'timezone' => 'America/New_York',
            'username' => 'testuser',
        ]);

        $default       = Section::create(['name' => 'First', 'status' => 'Active', 'user_id' => $this->user->id]);
        $this->section = Section::create(['name' => 'Second', 'status' => 'Active', 'user_id' => $this->user->id]);

        $this->item = Item::create([
            'priority'   => 5,
            'section_id' => $default->id,
            'status'     => 'Open',
            'task'       => 'Original task',
            'user_id'    => $this->user->id,
        ]);

        $this->actingAs($this->user);
    }

    /**
     * Returns the markup for a selected option.
     *
     * @param int|string $value The value of the option.
     */
    private function selected(int|string $value): string
    {
        return '<option value="' . $value . '" selected>';
    }

    /**
     * The account form keeps its input.
     *
     * @throws Exception
     */
    public function testAccountKeepsInput(): void
    {
        User::saving(fn () => throw new Exception('Save failed'));

        $this->followingRedirects()
            ->post('/account', ['fullname' => 'New Name', 'timezone' => 'America/Chicago'])
            ->assertOk()
            ->assertSee('Save failed')
            ->assertSee('value="New Name"', false)
            ->assertSee($this->selected('America/Chicago'), false)
            ->assertDontSee($this->selected('America/New_York'), false);
    }

    /**
     * The bulk add form keeps its input, and adds none of the tasks if one of
     * them fails.
     */
    public function testBulkAddKeepsInput(): void
    {
        Item::creating(function (Item $item) {
            if ($item->task === 'Bad task') {
                throw new Exception('Save failed');
            }
        });

        $this->followingRedirects()
            ->post('/items/bulk-add', [
                'priority'     => '3',
                'section'      => (string) $this->section->id,
                'submitButton' => 'Do It',
                'tasks'        => "Good <task>\nBad task",
            ])
            ->assertOk()
            ->assertSee('Save failed')
            ->assertSee(">Good &lt;task&gt;\nBad task</textarea>", false)
            ->assertSee($this->selected($this->section->id), false)
            ->assertSee($this->selected(3), false);

        $this->assertSame(1, Item::count());
    }

    /**
     * The bulk add form starts fresh after a successful save.
     */
    public function testBulkAddStartsFreshAfterSuccess(): void
    {
        $this->followingRedirects()
            ->post('/items/bulk-add', [
                'priority'     => '3',
                'section'      => (string) $this->section->id,
                'submitButton' => 'Do It, Then Add Another',
                'tasks'        => "One\nTwo",
            ])
            ->assertOk()
            ->assertSee('></textarea>', false)
            ->assertSee($this->selected(5), false);

        $this->assertSame(3, Item::count());
    }

    /**
     * The item form keeps its input when adding an item.
     *
     * @throws Exception
     */
    public function testItemAddKeepsInput(): void
    {
        Item::creating(fn () => throw new Exception('Save failed'));

        $this->followingRedirects()
            ->post('/items/edit', [
                'priority'     => ['new' => '3'],
                'section'      => ['new' => (string) $this->section->id],
                'status'       => ['new' => 'Open'],
                'submitButton' => 'Do It',
                'task'         => ['new' => 'New task'],
            ])
            ->assertOk()
            ->assertSee('Save failed')
            ->assertSee('>New task</textarea>', false)
            ->assertSee($this->selected($this->section->id), false)
            ->assertSee($this->selected(3), false);
    }

    /**
     * The item form keeps its input when editing an item.
     */
    public function testItemEditKeepsInput(): void
    {
        $id = $this->item->id;

        $this->followingRedirects()
            ->post('/items/edit', [
                'completed_at' => [$id => 'not a date'],
                'priority'     => [$id => '3'],
                'section'      => [$id => (string) $this->section->id],
                'status'       => [$id => 'Closed'],
                'submitButton' => 'Do It',
                'task'         => [$id => 'Changed task'],
            ])
            ->assertOk()
            ->assertSee('Failed to edit items')
            ->assertSee('>Changed task</textarea>', false)
            ->assertSee('value="not a date"', false)
            ->assertSee($this->selected('Closed'), false)
            ->assertSee($this->selected($this->section->id), false)
            ->assertSee($this->selected(3), false);

        $this->assertSame('Original task', $this->item->fresh()?->task);
    }

    /**
     * The priority editor keeps its input.
     *
     * @throws Exception
     */
    public function testPrioritizeKeepsInput(): void
    {
        Item::saving(fn () => throw new Exception('Save failed'));

        $this->followingRedirects()
            ->post('/items/prioritize', [
                'itemPriority' => [$this->item->id => '3'],
                'submitButton' => 'Update',
            ])
            ->assertOk()
            ->assertSee('Save failed')
            ->assertSee('name="itemPriority[' . $this->item->id . ']" value="3"', false);
    }

    /**
     * The section form keeps its input.
     */
    public function testSectionEditKeepsInput(): void
    {
        $html = (string) $this->followingRedirects()
            ->post('/sections', [
                'add_name'          => '',
                'edit_name'         => 'New Name',
                'edit_section_id'   => (string) $this->section->id,
                'resetStartTimes'   => 'yes',
                'submitButton'      => 'Add',
                'toggle_section_id' => 'all',
            ])
            ->assertOk()
            ->assertSee('Please specify the name of the section to add.')
            ->assertSee('name="edit_name" value="New Name"', false)
            ->assertSee('name="resetStartTimes" value="yes" checked', false)
            ->assertSee($this->selected('all'), false)
            ->getContent();

        $this->assertSame(1, substr_count($html, $this->selected($this->section->id)));
    }

    /**
     * The section form starts fresh after a successful save.
     */
    public function testSectionEditStartsFreshAfterSuccess(): void
    {
        $this->followingRedirects()
            ->post('/sections', ['add_name' => 'Third', 'submitButton' => 'Add'])
            ->assertOk()
            ->assertSee('name="add_name" value=""', false)
            ->assertSee('>Third</option>', false);
    }
}
