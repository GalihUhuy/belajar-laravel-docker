<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_list_page_can_be_opened(): void
    {
        $this->get(route("tasks.index"))
            ->assertOk()
            ->assertSee("Daftar Tugas");
    }

    public function test_user_can_create_a_task(): void
    {
        $this->post(route("tasks.store"), [
            "title" => "Belajar Laravel",
            "description" => "Mempelajari Feature Test",
            "status" => "pending",
            "due_date" => "2026-12-15",
        ])->assertRedirect(route("tasks.index"));

        $this->assertDatabaseHas("tasks", [
            "title" => "Belajar Laravel",
            "status" => "pending",
        ]);
    }

    public function test_task_title_is_required(): void
    {
        $this->post(route("tasks.store"), [
            "title" => "",
            "status" => "pending",
        ])->assertSessionHasErrors("title");
    }

    public function test_user_can_update_a_task(): void
    {
        $task = Task::create([
            "title" => "Tugas Lama",
            "description" => "Deskripsi lama",
            "status" => "pending",
        ]);

        $this->put(route("tasks.update", $task), [
            "title" => "Tugas Baru",
            "description" => "Deskripsi baru",
            "status" => "completed",
        ])->assertRedirect(route("tasks.index"));

        $this->assertDatabaseHas("tasks", [
            "id" => $task->id,
            "title" => "Tugas Baru",
            "status" => "completed",
        ]);
    }

    public function test_user_can_delete_a_task(): void
    {
        $task = Task::create([
            "title" => "Tugas yang akan dihapus",
            "status" => "pending",
        ]);

        $this->delete(route("tasks.destroy", $task))
            ->assertRedirect(route("tasks.index"));

        $this->assertDatabaseMissing("tasks", [
            "id" => $task->id,
        ]);
    }

    public function test_user_can_search_tasks_by_title(): void
    {
        Task::create(["title" => "Belajar Laravel", "status" => "pending"]);
        Task::create(["title" => "Belajar Kotlin", "status" => "pending"]);

        $this->get(route("tasks.index", ["search" => "Laravel"]))
            ->assertOk()
            ->assertSee("Belajar Laravel")
            ->assertDontSee("Belajar Kotlin");
    }

    public function test_user_can_filter_tasks_by_status(): void
    {
        Task::create(["title" => "Tugas Pending", "status" => "pending"]);
        Task::create(["title" => "Tugas Selesai", "status" => "completed"]);

        $this->get(route("tasks.index", ["status" => "completed"]))
            ->assertOk()
            ->assertSee("Tugas Selesai")
            ->assertDontSee("Tugas Pending");
    }

    public function test_user_can_create_task_with_category(): void
    {
        $category = Category::create(["name" => "Programming"]);

        $this->post(route("tasks.store"), [
            "title" => "Belajar Laravel",
            "status" => "pending",
            "category_id" => $category->id,
        ])->assertRedirect(route("tasks.index"));

        $this->assertDatabaseHas("tasks", [
            "title" => "Belajar Laravel",
            "category_id" => $category->id,
        ]);
    }

    public function test_user_can_update_task_category(): void
    {
        $oldCategory = Category::create(["name" => "School"]);
        $newCategory = Category::create(["name" => "Programming"]);

        $task = Task::create([
            "title" => "Belajar Laravel",
            "status" => "pending",
            "category_id" => $oldCategory->id,
        ]);

        $this->put(route("tasks.update", $task), [
            "title" => "Belajar Laravel",
            "status" => "pending",
            "category_id" => $newCategory->id,
        ])->assertRedirect(route("tasks.index"));

        $this->assertDatabaseHas("tasks", [
            "id" => $task->id,
            "category_id" => $newCategory->id,
        ]);
    }

    public function test_user_can_filter_tasks_by_category(): void
    {
        $programming = Category::create(["name" => "Programming"]);
        $school = Category::create(["name" => "School"]);

        Task::create([
            "title" => "Belajar Laravel",
            "status" => "pending",
            "category_id" => $programming->id,
        ]);

        Task::create([
            "title" => "Mengerjakan PR",
            "status" => "pending",
            "category_id" => $school->id,
        ]);

        $this->get(route("tasks.index", [
            "category_id" => $programming->id,
        ]))
            ->assertOk()
            ->assertSee("Belajar Laravel")
            ->assertDontSee("Mengerjakan PR");
    }

    public function test_invalid_category_id_is_rejected(): void
    {
        $this->post(route("tasks.store"), [
            "title" => "Task tanpa kategori valid",
            "status" => "pending",
            "category_id" => 999,
        ])->assertSessionHasErrors("category_id");
    }

}
