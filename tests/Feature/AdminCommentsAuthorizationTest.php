<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\GeneralSetting;
use App\Models\Post;
use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCommentsAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function seedUsersAndPosts(): array
    {
        RolePermission::updateOrCreate(['role' => 'admin'], [
            'role_name' => 'Admin',
            'admin_panel_access' => 1,
            'manage_comments' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => 'moderator'], [
            'role_name' => 'Moderator',
            'admin_panel_access' => 1,
            'manage_comments' => 1,
        ]);

        RolePermission::updateOrCreate(['role' => 'author'], [
            'role_name' => 'Author',
            'admin_panel_access' => 1,
            'manage_comments' => 0,
        ]);

        RolePermission::updateOrCreate(['role' => 'user'], [
            'role_name' => 'User',
            'admin_panel_access' => 0,
            'manage_comments' => 0,
        ]);

        $admin = User::create([
            'username' => 'cmt_admin',
            'name' => 'Comment Admin',
            'email' => 'cmtadmin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 1,
        ]);

        $moderator = User::create([
            'username' => 'cmt_mod',
            'name' => 'Comment Mod',
            'email' => 'cmtmod@example.com',
            'password' => bcrypt('password'),
            'role' => 'moderator',
            'status' => 1,
        ]);

        $author = User::create([
            'username' => 'cmt_author',
            'name' => 'Comment Author',
            'email' => 'cmtauthor@example.com',
            'password' => bcrypt('password'),
            'role' => 'author',
            'status' => 1,
        ]);

        $reader = User::create([
            'username' => 'cmt_reader',
            'name' => 'Comment Reader',
            'email' => 'cmtreader@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 1,
        ]);

        $category = Category::create([
            'lang_id' => 1,
            'name' => 'Drama',
            'name_slug' => 'drama',
            'parent_id' => 0,
        ]);

        $visiblePost = Post::create([
            'lang_id' => 1,
            'title' => 'Visible Novel',
            'title_slug' => 'visible-novel',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);

        $draftPost = Post::create([
            'lang_id' => 1,
            'title' => 'Draft Novel',
            'title_slug' => 'draft-novel',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 0,
            'visibility' => 0,
        ]);

        return [$admin, $moderator, $author, $reader, $visiblePost, $draftPost];
    }

    public function test_author_without_manage_comments_receives_403_on_all_six_admin_comment_endpoints(): void
    {
        [, , $author, $reader, $visiblePost] = $this->seedUsersAndPosts();

        $comment = Comment::create([
            'parent_id' => 0,
            'post_id' => $visiblePost->id,
            'user_id' => $reader->id,
            'name' => $reader->name,
            'email' => $reader->email,
            'comment' => 'Pending reader comment',
            'status' => 0,
        ]);

        $this->actingAs($author)->get(route('admin.comments.pending'))->assertForbidden();
        $this->actingAs($author)->get(route('admin.comments.index'))->assertForbidden();
        $this->actingAs($author)->post(route('admin.comments.bulk_approve'), ['comment_ids' => [$comment->id]])->assertForbidden();
        $this->actingAs($author)->post(route('admin.comments.bulk_delete'), ['comment_ids' => [$comment->id]])->assertForbidden();
        $this->actingAs($author)->post(route('admin.comments.approve', $comment->id))->assertForbidden();
        $this->actingAs($author)->delete(route('admin.comments.destroy', $comment->id))->assertForbidden();
    }

    public function test_admin_and_moderator_with_manage_comments_retain_full_moderation_access(): void
    {
        [$admin, $moderator, , $reader, $visiblePost] = $this->seedUsersAndPosts();

        $c1 = Comment::create([
            'parent_id' => 0,
            'post_id' => $visiblePost->id,
            'user_id' => $reader->id,
            'name' => $reader->name,
            'email' => $reader->email,
            'comment' => 'Comment One',
            'status' => 0,
        ]);
        $c2 = Comment::create([
            'parent_id' => 0,
            'post_id' => $visiblePost->id,
            'user_id' => $reader->id,
            'name' => $reader->name,
            'email' => $reader->email,
            'comment' => 'Comment Two',
            'status' => 0,
        ]);

        // Moderator can view pending & approved, and approve c1
        $this->actingAs($moderator)->get(route('admin.comments.pending'))->assertOk()->assertSee('Comment One');
        $this->actingAs($moderator)->get(route('admin.comments.index'))->assertOk();
        $this->actingAs($moderator)->post(route('admin.comments.approve', $c1->id))->assertSessionHas('success');
        $this->assertEquals(1, (int) $c1->fresh()->status);

        // Admin can bulk approve c2 and bulk delete c1
        $this->actingAs($admin)->post(route('admin.comments.bulk_approve'), ['comment_ids' => [$c2->id]])->assertSessionHas('success');
        $this->assertEquals(1, (int) $c2->fresh()->status);

        $this->actingAs($admin)->post(route('admin.comments.bulk_delete'), ['comment_ids' => [$c1->id]])->assertSessionHas('success');
        $this->assertNull(Comment::find($c1->id));
    }

    public function test_frontend_comment_blocks_invisible_posts_and_mismatched_parent_while_valid_replies_work(): void
    {
        [$admin, , $author, $reader, $visiblePost, $draftPost] = $this->seedUsersAndPosts();

        GeneralSetting::query()->updateOrCreate(['id' => 1], [
            'comment_system' => 1,
            'comment_approval_system' => 1,
        ]);

        $secondVisiblePost = Post::create([
            'lang_id' => 1,
            'title' => 'Second Visible Novel',
            'title_slug' => 'second-visible-novel',
            'category_id' => $visiblePost->category_id,
            'user_id' => $author->id,
            'post_type' => Post::FORMAT_ARTICLE,
            'status' => 1,
            'visibility' => 1,
            'is_scheduled' => 0,
            'date_published' => now(),
        ]);

        $otherPostComment = Comment::create([
            'parent_id' => 0,
            'post_id' => $secondVisiblePost->id,
            'user_id' => $reader->id,
            'name' => $reader->name,
            'email' => $reader->email,
            'comment' => 'Other post comment',
            'status' => 1,
        ]);

        // Cannot comment on draft/unpublished post
        $this->actingAs($reader)
            ->postJson(route('comments.store'), [
                'post_id' => $draftPost->id,
                'comment' => 'Sneaky draft comment',
            ])
            ->assertNotFound();

        // Cannot reply to a parent comment belonging to another post
        $this->actingAs($reader)
            ->postJson(route('comments.store'), [
                'post_id' => $visiblePost->id,
                'parent_id' => $otherPostComment->id,
                'comment' => 'Cross-post reply',
            ])
            ->assertStatus(422);

        // Valid top-level comment by reader is pending when approval is enabled
        $this->actingAs($reader)
            ->postJson(route('comments.store'), [
                'post_id' => $visiblePost->id,
                'comment' => 'Great story!',
            ])
            ->assertOk()
            ->assertJsonPath('status', 0);

        $validParent = Comment::where('post_id', $visiblePost->id)->where('comment', 'Great story!')->firstOrFail();

        // Valid reply by admin on same post succeeds and is auto-approved
        $this->actingAs($admin)
            ->postJson(route('comments.store'), [
                'post_id' => $visiblePost->id,
                'parent_id' => $validParent->id,
                'comment' => 'Thank you for reading!',
            ])
            ->assertOk()
            ->assertJsonPath('status', 1);
    }
}
