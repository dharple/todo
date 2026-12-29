<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Section;
use App\Models\User;
use App\Renderer\DisplayConfig;
use App\Renderer\DisplayHelper;
use App\Renderer\SectionDisplay;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UrgencyTest extends TestCase
{
    use RefreshDatabase;

    public function testUrgencyFiltersMatchDisplayedLabels(): void
    {
        $user = User::create([
            'fullname' => 'Test User',
            'password' => 'hashed',
            'timezone' => 'UTC',
            'username' => 'testuser',
        ]);
        $section = Section::create(['name' => 'Tasks', 'status' => 'Active', 'user_id' => $user->id]);
        foreach ([1, 3, 5, 7, 10] as $value) {
            Item::create([
                'priority'   => $value,
                'section_id' => $section->id,
                'status'     => 'Open',
                'task'       => 'Task ' . $value,
                'user_id'    => $user->id,
            ]);
        }

        foreach (['high' => [1, 3], 'normal' => [5], 'low' => [7, 10]] as $filter => $expected) {
            $config = new DisplayConfig(['filterPriority' => $filter]);
            $items = SectionDisplay::loadItems($config, [$section->id]);
            $this->assertSame($expected, $items[$section->id]->pluck('priority')->all());
        }
    }

    public function testNewItemsDefaultToSoon(): void
    {
        $view = $this->view('partials.form.priority', [
            'priorityLevels' => DisplayHelper::getPriorityLevels(),
        ]);

        $view->assertSeeInOrder(['ASAP', 'Soon', 'Later']);
        $view->assertSee('value="5" selected', false);
        $this->assertSame(3, substr_count((string) $view, '<option '));
    }

    public function testEditingPreservesExistingNumericPriorities(): void
    {
        foreach ([1 => 'ASAP', 3 => 'ASAP', 5 => 'Soon', 7 => 'Later', 10 => 'Later'] as $value => $label) {
            $view = $this->view('partials.form.priority', [
                'priorityLevels'   => DisplayHelper::getPriorityLevels(),
                'selectedPriority' => $value,
                'selectName'       => 'itemPriority[42]',
            ]);

            $view->assertSee('name="itemPriority[42]"', false);
            $view->assertSee('value="' . $value . '" selected>' . $label, false);
            $this->assertSame(1, substr_count((string) $view, ' selected'));
        }
    }
}
