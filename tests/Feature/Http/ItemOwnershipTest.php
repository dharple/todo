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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Users should only be able to change their own items, and only be able to put
 * them in their own sections.
 */
class ItemOwnershipTest extends TestCase
{
    use RefreshDatabase;

    /**
     * An item that belongs to someone else.
     */
    private Item $otherItem;

    /**
     * An item that belongs to the authenticated user.
     */
    private Item $ownItem;

    /**
     * The authenticated user for requests.
     */
    private User $user;

    /**
     * Creates two users, each with a section and an item.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->ownItem   = $this->createItem('testuser');
        $this->otherItem = $this->createItem('otheruser');
        $this->user      = User::where('username', 'testuser')->sole();

        $this->actingAs($this->user);
    }

    /**
     * Asserts that the other user's item is unchanged, and wasn't copied.
     */
    private function assertOtherItemUntouched(): void
    {
        $this->assertSame($this->otherItem->fresh()->getAttributes(), $this->otherItem->getAttributes());
        $this->assertSame(1, Item::where('user_id', $this->otherItem->user_id)->count());
        $this->assertSame(1, Item::where('section_id', $this->otherItem->section_id)->count());
    }

    /**
     * Asserts that the response reported exactly one error.
     *
     * @param TestResponse $response The response to check.
     * @param string       $message  Text that the error should contain.
     */
    private function assertReportsError(TestResponse $response, string $message): void
    {
        $response->assertRedirect()->assertSessionHasErrors();

        $errors = session('errors')->all();
        $this->assertCount(1, $errors);
        $this->assertStringContainsString($message, $errors[0]);
    }

    /**
     * Creates a user with a section and an open item.
     *
     * @param string $username The username for the new user.
     */
    private function createItem(string $username): Item
    {
        $user = User::create([
            'fullname' => $username,
            'password' => 'hashed',
            'timezone' => 'UTC',
            'username' => $username,
        ]);

        $section = Section::create(['name' => $username, 'status' => 'Active', 'user_id' => $user->id]);

        return Item::create([
            'priority'   => 5,
            'section_id' => $section->id,
            'status'     => 'Open',
            'task'       => 'Task for ' . $username,
            'user_id'    => $user->id,
        ])->fresh();
    }

    /**
     * Returns the actions on the main list that change items.
     *
     * @return array<string, array{array<string, string>}>
     */
    public static function listActionProvider(): array
    {
        return [
            'delete'              => [['markDoneButton' => 'Delete']],
            'duplicate'           => [['duplicateButton' => 'Duplicate']],
            'mark done'           => [['markDoneButton' => 'Mark Done']],
            'mark done yesterday' => [['markDoneButton' => 'Mark Done Yesterday']],
        ];
    }

    /**
     * Rejects new items in someone else's section.
     */
    public function testBulkAddRejectsOtherSection(): void
    {
        $response = $this->post('/items/bulk-add', [
            'priority' => 5,
            'section'  => $this->otherItem->section_id,
            'tasks'    => "One\nTwo",
        ]);

        $this->assertReportsError($response, 'Unable to load section #' . $this->otherItem->section_id);
        $this->assertOtherItemUntouched();
        $this->assertSame(1, $this->user->items()->count());
    }

    /**
     * Adds several items to the user's own section.
     */
    public function testBulkAddToOwnSection(): void
    {
        $this->post('/items/bulk-add', [
            'priority'     => 5,
            'section'      => $this->ownItem->section_id,
            'submitButton' => 'Do It',
            'tasks'        => "One\nTwo",
        ])->assertRedirect(route('index'));

        $this->assertSame(3, $this->user->items()->where('section_id', $this->ownItem->section_id)->count());
    }

    /**
     * Rejects creating an item in, or moving one to, someone else's section.
     */
    public function testEditRejectsOtherSection(): void
    {
        foreach (['new', $this->ownItem->id] as $id) {
            $response = $this->post('/items/edit', [
                'priority' => [$id => 5],
                'section'  => [$id => $this->otherItem->section_id],
                'task'     => [$id => 'Changed'],
            ]);

            $this->assertReportsError($response, 'Unable to load section #' . $this->otherItem->section_id);
        }

        $this->assertOtherItemUntouched();
        $this->assertSame(['Task for testuser'], $this->user->items()->pluck('task')->all());
        $this->assertSame($this->ownItem->section_id, $this->ownItem->fresh()->section_id);
    }

    /**
     * Edits an item in the user's own section.
     */
    public function testEditsOwnItem(): void
    {
        $id = $this->ownItem->id;

        $this->post('/items/edit', [
            'priority'     => [$id => 3],
            'section'      => [$id => $this->ownItem->section_id],
            'status'       => [$id => 'Open'],
            'submitButton' => 'Do It',
            'task'         => [$id => 'Changed'],
        ])->assertRedirect(route('index'));

        $this->assertSame('Changed', $this->ownItem->fresh()->getTask());
        $this->assertSame(3, $this->ownItem->fresh()->getPriority());
    }

    /**
     * Applies actions on the main list to the user's own items only.
     *
     * @param array<string, string> $button The button that was pressed.
     */
    #[DataProvider('listActionProvider')]
    public function testListActionsSkipOtherItems(array $button): void
    {
        $response = $this->post('/', [
            ...$button,
            'itemIds' => [$this->otherItem->id, $this->ownItem->id],
        ]);

        $this->assertReportsError($response, 'Unable to load item #' . $this->otherItem->id);
        $this->assertOtherItemUntouched();

        if (isset($button['duplicateButton'])) {
            $this->assertSame(2, $this->user->items()->count());
        } else {
            $this->assertNotSame('Open', $this->ownItem->fresh()->getStatus());
        }
    }

    /**
     * Changes the priority of the user's own items only.
     */
    public function testPrioritizeSkipsOtherItems(): void
    {
        $response = $this->post('/items/prioritize', [
            'itemPriority' => [$this->otherItem->id => 3, $this->ownItem->id => 3],
            'submitButton' => 'Update',
        ]);

        $this->assertReportsError($response, 'Unable to load item #' . $this->otherItem->id);
        $this->assertOtherItemUntouched();
        $this->assertSame(3, $this->ownItem->fresh()->getPriority());
    }
}
