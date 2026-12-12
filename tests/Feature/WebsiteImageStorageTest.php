<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WebsiteBanner;
use App\Models\WebsiteService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteImageStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_images_are_stored_replaced_and_deleted_from_public_images(): void
    {
        Storage::fake('images');
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.website.services.store'), [
                'name' => 'Layanan Uji',
                'image' => UploadedFile::fake()->image('layanan-awal.jpg'),
            ])
            ->assertRedirect(route('admin.website.services.index'));

        $service = WebsiteService::firstOrFail();
        $firstImage = $service->image;

        $this->assertStringStartsWith('img/', $firstImage);
        Storage::disk('images')->assertExists($firstImage);

        $this->actingAs($admin)
            ->put(route('admin.website.services.update', $service), [
                'name' => 'Layanan Uji',
                'image' => UploadedFile::fake()->image('layanan-baru.jpg'),
            ])
            ->assertRedirect(route('admin.website.services.index'));

        $service->refresh();
        $secondImage = $service->image;

        $this->assertNotSame($firstImage, $secondImage);
        Storage::disk('images')->assertMissing($firstImage);
        Storage::disk('images')->assertExists($secondImage);

        $this->actingAs($admin)
            ->delete(route('admin.website.services.destroy', $service))
            ->assertRedirect(route('admin.website.services.index'));

        Storage::disk('images')->assertMissing($secondImage);
    }

    public function test_replacing_a_banner_removes_its_old_local_image(): void
    {
        Storage::fake('images');
        $admin = $this->createAdmin();
        $oldImage = 'img/old-banner.jpg';
        Storage::disk('images')->put($oldImage, 'old image');

        $banner = WebsiteBanner::create([
            'image' => $oldImage,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.website.banners.update', $banner), [
                'image' => UploadedFile::fake()->image('banner-baru.jpg'),
                'position_x' => 25,
                'position_y' => 75,
                'sort_order' => 0,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.website.banners.index'));

        $banner->refresh();
        $this->assertStringStartsWith('img/', $banner->image);
        $this->assertSame(25, $banner->position_x);
        $this->assertSame(75, $banner->position_y);
        Storage::disk('images')->assertMissing($oldImage);
        Storage::disk('images')->assertExists($banner->image);
    }

    public function test_uploading_a_banner_replaces_the_only_existing_banner(): void
    {
        Storage::fake('images');
        $admin = $this->createAdmin();
        $oldImage = 'img/old-banner.jpg';
        Storage::disk('images')->put($oldImage, 'old image');

        WebsiteBanner::create([
            'image' => $oldImage,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.website.banners.store'), [
                'image' => UploadedFile::fake()->image('banner-pengganti.jpg'),
                'position_x' => 20,
                'position_y' => 80,
                'sort_order' => 0,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.website.banners.index'));

        $this->assertSame(1, WebsiteBanner::count());
        $banner = WebsiteBanner::firstOrFail();
        $this->assertNotSame($oldImage, $banner->image);
        Storage::disk('images')->assertMissing($oldImage);
        Storage::disk('images')->assertExists($banner->image);
    }

    public function test_banner_position_is_saved_and_rendered_on_the_homepage(): void
    {
        Storage::fake('images');
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.website.banners.store'), [
                'image' => UploadedFile::fake()->image('banner-posisi.jpg'),
                'position_x' => 18,
                'position_y' => 72,
                'sort_order' => 0,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.website.banners.index'));

        $banner = WebsiteBanner::firstOrFail();
        $this->assertSame(18, $banner->position_x);
        $this->assertSame(72, $banner->position_y);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('object-position: 18% 72%;', false);
    }

    public function test_content_page_banner_upload_saves_selected_position(): void
    {
        Storage::fake('images');
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->put(route('admin.website.contents.update'), [
                'contents' => ['nonexistent' => ''],
                'banner_image' => UploadedFile::fake()->image('banner-konten.jpg'),
                'position_x' => 30,
                'position_y' => 65,
            ])
            ->assertRedirect(route('admin.website.contents.index'));

        $banner = WebsiteBanner::firstOrFail();
        $this->assertSame(30, $banner->position_x);
        $this->assertSame(65, $banner->position_y);
    }

    private function createAdmin(): User
    {
        return User::create([
            'username' => 'image-admin',
            'name' => 'Image Admin',
            'email' => 'image-admin@example.test',
            'password' => 'password',
            'role' => User::ROLE_SUPER_ADMIN,
        ]);
    }
}
