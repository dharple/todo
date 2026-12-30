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
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * The history page should not issue more queries as sections and items grow.
 */
class HistoryPageQueryCountTest extends TestCase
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
     * Adds sections, each with closed items.
     *
     * @param int $sections  How many sections to add.
     * @param int $itemsEach How many closed items to add per section.
     */
    private function addSections(int $sections, int $itemsEach): void
    {
        for ($i = 0; $i < $sections; $i++) {
            $section = Section::create([
                'name'    => 'Section ' . uniqid(),
                'status'  => 'Active',
                'user_id' => $this->user->id,
            ]);

            for ($j = 0; $j < $itemsEach; $j++) {
                Item::create([
                    'completed_at' => Carbon::now(),
                    'priority'     => 5,
                    'section_id'   => $section->id,
                    'status'       => 'Closed',
                    'task'         => 'Task ' . uniqid(),
                    'user_id'      => $this->user->id,
                ]);
            }
        }
    }

    /**
     * Counts the queries issued by a GET request.
     *
     * @param string $url The URL to request.
     */
    private function countQueries(string $url): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get($url)->assertOk();
        $queries = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $queries;
    }

    /**
     * Returns the available sort orders.
     *
     * @return array<string, array{string}>
     */
    public static function sortProvider(): array
    {
        return [
            'by section' => ['section'],
            'by task'    => ['task'],
        ];
    }

    /**
     * Every item is shown with its own section.
     *
     * @param string $sort The sort order to use.
     */
    #[DataProvider('sortProvider')]
    public function testItemsAppearWithTheirSections(string $sort): void
    {
        $this->addSections(3, 1);

        $response = $this->get('/history?sort=' . $sort)->assertOk();

        foreach (Item::with('section')->get() as $item) {
            $order = [$item->section->name, $item->task];
            $response->assertSeeInOrder($sort === 'section' ? $order : array_reverse($order));
        }
    }

    /**
     * The query count stays flat as sections and items grow.
     *
     * @param string $sort The sort order to use.
     */
    #[DataProvider('sortProvider')]
    public function testQueryCountIsConstant(string $sort): void
    {
        $this->addSections(2, 1);
        $baseline = $this->countQueries('/history?sort=' . $sort);

        $this->addSections(5, 3);
        $this->assertSame($baseline, $this->countQueries('/history?sort=' . $sort));
    }
}
