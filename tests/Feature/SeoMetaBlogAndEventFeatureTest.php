<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\SeoMeta;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class SeoMetaBlogAndEventFeatureTest extends TestCase
{
    use DatabaseTransactions;

    private string $originalPublicPath;

    private string $testPublicPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalPublicPath = app()->publicPath();
        $this->testPublicPath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'seo-meta-public-'.Str::uuid();
        app()->usePublicPath($this->testPublicPath);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->testPublicPath);
        app()->usePublicPath($this->originalPublicPath);

        parent::tearDown();
    }

    public function test_admin_seo_meta_page_has_separate_blog_and_event_options(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('seo-meta.index'));

        $response->assertOk();
        $response->assertViewHas('pageOptions', function (array $pageOptions): bool {
            $pages = $pageOptions[SeoMeta::PageTypePage];

            return $pages['blogs']['label'] === 'Blogs'
                && $pages['blogs']['route_name'] === 'public.blog.index'
                && $pages['blogs']['path'] === '/blogs'
                && $pages['events']['label'] === 'Events'
                && $pages['events']['route_name'] === 'public.event.index'
                && $pages['events']['path'] === '/events'
                && isset($pages['events-and-blogs']);
        });
    }

    public function test_blog_seo_meta_can_be_saved_and_is_rendered_on_the_blogs_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('seo-meta.store'), $this->seoPayload(
                pageKey: 'blogs',
                title: 'Blog listing SEO title',
                keywords: 'blog keyword one, blog keyword two',
                description: 'Blog listing SEO description',
                canonicalUrl: 'https://www.example.com/blogs',
            ))
            ->assertRedirect(route('seo-meta.index'));

        $this->assertDatabaseHas('seo_metas', [
            'type' => SeoMeta::TypeMainSite,
            'page_type' => SeoMeta::PageTypePage,
            'route_name' => 'public.blog.index',
            'path' => '/blogs',
            'slug' => 'blogs',
            'title' => 'Blog listing SEO title',
        ]);

        $this->get(route('public.blog.index'))
            ->assertOk()
            ->assertSee('<title>Blog listing SEO title</title>', false)
            ->assertSee('content="blog keyword one, blog keyword two"', false)
            ->assertSee('content="Blog listing SEO description"', false)
            ->assertSee('content="index, follow"', false)
            ->assertSee('<link rel="canonical" href="https://www.example.com/blogs"', false);
    }

    public function test_product_enquiry_seo_meta_can_be_created_edited_and_rendered_without_duplicates(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('seo-meta.index'))
            ->assertOk()
            ->assertViewHas('pageOptions', function (array $pageOptions): bool {
                $pages = $pageOptions[SeoMeta::PageTypePage];

                return isset($pages['product-enquiry'])
                    && $pages['product-enquiry']['label'] === 'Product Enquiry'
                    && $pages['product-enquiry']['route_name'] === 'product.enquiry'
                    && $pages['product-enquiry']['path'] === '/product-enquiry'
                    && count(array_filter($pages, fn (array $page): bool => $page['path'] === '/product-enquiry')) === 1;
            });

        $payload = $this->seoPayload(
            pageKey: 'product-enquiry',
            title: 'Product Enquiry SEO title',
            keywords: 'product enquiry, speaker enquiry',
            description: 'Contact Sweton about a product.',
            canonicalUrl: 'https://www.example.com/product-enquiry',
        );

        $this->post(route('seo-meta.store'), $payload)
            ->assertRedirect(route('seo-meta.index'));

        $seoMeta = SeoMeta::query()
            ->where('type', SeoMeta::TypeMainSite)
            ->where('path', '/product-enquiry')
            ->firstOrFail();

        $this->assertSame('product.enquiry', $seoMeta->route_name);
        $this->assertSame('product-enquiry', $seoMeta->slug);

        $this->get(route('product.enquiry'))
            ->assertOk()
            ->assertSee('<title>Product Enquiry SEO title</title>', false)
            ->assertSee('content="product enquiry, speaker enquiry"', false)
            ->assertSee('content="Contact Sweton about a product."', false)
            ->assertSee('content="index, follow"', false)
            ->assertSee('<link rel="canonical" href="https://www.example.com/product-enquiry"', false);

        $this->put(route('seo-meta.update', $seoMeta), array_merge($payload, [
            'title' => 'Updated Product Enquiry SEO title',
            'description' => 'Updated enquiry description.',
        ]))->assertRedirect(route('seo-meta.index'));

        $this->get(route('product.enquiry'))
            ->assertOk()
            ->assertSee('<title>Updated Product Enquiry SEO title</title>', false)
            ->assertSee('content="Updated enquiry description."', false);

        $this->post(route('seo-meta.store'), array_merge($payload, [
            'title' => 'Duplicate title must not replace existing metadata',
        ]))->assertSessionHasErrors('page_key');

        $this->assertSame(1, SeoMeta::query()->where('path', '/product-enquiry')->count());
        $this->assertDatabaseHas('seo_metas', [
            'id' => $seoMeta->id,
            'path' => '/product-enquiry',
            'title' => 'Updated Product Enquiry SEO title',
            'description' => 'Updated enquiry description.',
        ]);
    }

    public function test_admin_can_upload_an_og_image_and_it_is_rendered_on_the_selected_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('seo-meta.store'), array_merge($this->seoPayload(
                pageKey: 'product-enquiry',
                title: 'Enquiry with OG image',
                keywords: 'enquiry',
                description: 'Enquiry description',
                canonicalUrl: 'https://www.example.com/product-enquiry',
            ), [
                'og_image' => UploadedFile::fake()->image('share.png', 1200, 630),
            ]))
            ->assertRedirect(route('seo-meta.index'));

        $seoMeta = SeoMeta::query()->where('path', '/product-enquiry')->firstOrFail();
        $this->assertNotEmpty($seoMeta->og_image_path);
        $this->assertFileExists(public_path('uploads/seo-meta/'.$seoMeta->og_image_path));

        $this->get(route('product.enquiry'))
            ->assertOk()
            ->assertSee('<meta property="og:image" content="'.asset('uploads/seo-meta/'.$seoMeta->og_image_path).'"', false);
    }

    public function test_edit_preserves_og_image_without_replacement_and_replaces_or_removes_it_when_requested(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $payload = array_merge($this->seoPayload(
            pageKey: 'product-enquiry',
            title: 'Enquiry image lifecycle',
            keywords: 'enquiry',
            description: 'Enquiry description',
            canonicalUrl: 'https://www.example.com/product-enquiry',
        ), [
            'og_image' => UploadedFile::fake()->image('first.jpg'),
        ]);

        $this->post(route('seo-meta.store'), $payload)->assertRedirect(route('seo-meta.index'));
        $seoMeta = SeoMeta::query()->where('path', '/product-enquiry')->firstOrFail();
        $firstImage = $seoMeta->og_image_path;

        $this->put(route('seo-meta.update', $seoMeta), $this->seoPayload(
            pageKey: 'product-enquiry',
            title: 'Updated title',
            keywords: 'enquiry',
            description: 'Updated description',
            canonicalUrl: 'https://www.example.com/product-enquiry',
        ))->assertRedirect(route('seo-meta.index'));
        $this->assertSame($firstImage, $seoMeta->fresh()->og_image_path);
        $this->assertFileExists(public_path('uploads/seo-meta/'.$firstImage));

        $this->put(route('seo-meta.update', $seoMeta), array_merge($this->seoPayload(
            pageKey: 'product-enquiry',
            title: 'Updated title',
            keywords: 'enquiry',
            description: 'Updated description',
            canonicalUrl: 'https://www.example.com/product-enquiry',
        ), [
            'og_image' => UploadedFile::fake()->image('replacement.webp'),
        ]))->assertRedirect(route('seo-meta.index'));

        $replacement = $seoMeta->fresh()->og_image_path;
        $this->assertNotSame($firstImage, $replacement);
        $this->assertFileDoesNotExist(public_path('uploads/seo-meta/'.$firstImage));
        $this->assertFileExists(public_path('uploads/seo-meta/'.$replacement));

        $this->put(route('seo-meta.update', $seoMeta), array_merge($this->seoPayload(
            pageKey: 'product-enquiry',
            title: 'Updated title',
            keywords: 'enquiry',
            description: 'Updated description',
            canonicalUrl: 'https://www.example.com/product-enquiry',
        ), ['remove_og_image' => 1]))->assertRedirect(route('seo-meta.index'));

        $this->assertNull($seoMeta->fresh()->og_image_path);
        $this->assertFileDoesNotExist(public_path('uploads/seo-meta/'.$replacement));
    }

    public function test_og_image_upload_rejects_non_image_files(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('seo-meta.index'))
            ->post(route('seo-meta.store'), array_merge($this->seoPayload(
                pageKey: 'product-enquiry',
                title: 'Invalid image',
                keywords: 'enquiry',
                description: 'Enquiry description',
                canonicalUrl: 'https://www.example.com/product-enquiry',
            ), [
                'og_image' => UploadedFile::fake()->create('not-an-image.pdf', 20, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('og_image');
    }

    public function test_event_seo_meta_can_be_saved_and_is_rendered_on_the_events_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('seo-meta.store'), $this->seoPayload(
                pageKey: 'events',
                title: 'Event listing SEO title',
                keywords: 'event keyword one, event keyword two',
                description: 'Event listing SEO description',
                canonicalUrl: 'https://www.example.com/events',
            ))
            ->assertRedirect(route('seo-meta.index'));

        $this->assertDatabaseHas('seo_metas', [
            'type' => SeoMeta::TypeMainSite,
            'page_type' => SeoMeta::PageTypePage,
            'route_name' => 'public.event.index',
            'path' => '/events',
            'slug' => 'events',
            'title' => 'Event listing SEO title',
        ]);

        $this->get(route('public.event.index'))
            ->assertOk()
            ->assertSee('<title>Event listing SEO title</title>', false)
            ->assertSee('content="event keyword one, event keyword two"', false)
            ->assertSee('content="Event listing SEO description"', false)
            ->assertSee('content="index, follow"', false)
            ->assertSee('<link rel="canonical" href="https://www.example.com/events"', false);
    }

    public function test_admin_can_save_and_render_seo_meta_for_a_specific_blog_and_event(): void
    {
        $blog = $this->createContent('blog', 'Blog SEO detail target');
        $event = $this->createContent('event', 'Event SEO detail target');

        $response = $this->actingAs(User::factory()->create())
            ->get(route('seo-meta.index'));

        $response->assertViewHas('pageOptions', function (array $pageOptions) use ($blog, $event): bool {
            $blogOption = $pageOptions[SeoMeta::PageTypeBlog][(string) $blog->id];
            $eventOption = $pageOptions[SeoMeta::PageTypeEvent][(string) $event->id];

            return $blogOption['label'] === $blog->title
                && $blogOption['route_name'] === 'public.blog.show'
                && $blogOption['entity_type'] === Blog::class
                && $blogOption['entity_id'] === $blog->id
                && $eventOption['label'] === $event->title
                && $eventOption['route_name'] === 'public.event.show'
                && $eventOption['entity_type'] === Blog::class
                && $eventOption['entity_id'] === $event->id;
        });

        $this->post(route('seo-meta.store'), $this->seoPayload(
            pageKey: (string) $blog->id,
            title: 'Specific Blog SEO Title',
            keywords: 'specific blog keywords',
            description: 'Specific blog SEO description',
            canonicalUrl: 'https://www.example.com/blog/'.$blog->slug,
            pageType: SeoMeta::PageTypeBlog,
        ))->assertRedirect(route('seo-meta.index'));

        $this->post(route('seo-meta.store'), $this->seoPayload(
            pageKey: (string) $event->id,
            title: 'Specific Event SEO Title',
            keywords: 'specific event keywords',
            description: 'Specific event SEO description',
            canonicalUrl: 'https://www.example.com/event/'.$event->slug,
            pageType: SeoMeta::PageTypeEvent,
        ))->assertRedirect(route('seo-meta.index'));

        $this->assertDatabaseHas('seo_metas', [
            'page_type' => SeoMeta::PageTypeBlog,
            'entity_type' => Blog::class,
            'entity_id' => $blog->id,
            'route_name' => 'public.blog.show',
            'path' => '/blog/'.$blog->slug,
        ]);

        $this->assertDatabaseHas('seo_metas', [
            'page_type' => SeoMeta::PageTypeEvent,
            'entity_type' => Blog::class,
            'entity_id' => $event->id,
            'route_name' => 'public.event.show',
            'path' => '/event/'.$event->slug,
        ]);

        $this->get(route('public.blog.show', $blog->slug))
            ->assertOk()
            ->assertSee('<title>Specific Blog SEO Title</title>', false)
            ->assertSee('content="specific blog keywords"', false)
            ->assertSee('content="Specific blog SEO description"', false);

        $this->get(route('public.event.show', $event->slug))
            ->assertOk()
            ->assertSee('<title>Specific Event SEO Title</title>', false)
            ->assertSee('content="specific event keywords"', false)
            ->assertSee('content="Specific event SEO description"', false);
    }

    /**
     * @return array<string, string|int>
     */
    private function seoPayload(
        string $pageKey,
        string $title,
        string $keywords,
        string $description,
        string $canonicalUrl,
        string $pageType = SeoMeta::PageTypePage,
    ): array {
        return [
            'page_type' => $pageType,
            'page_key' => $pageKey,
            'title' => $title,
            'keywords' => $keywords,
            'description' => $description,
            'page_description' => '',
            'canonical_url' => $canonicalUrl,
            'robots' => 'index, follow',
            'is_active' => 1,
        ];
    }

    private function createContent(string $type, string $title): Blog
    {
        return Blog::query()->forceCreate([
            'type' => $type,
            'title' => $title,
            'slug' => str($title)->slug().'-'.str()->random(8),
            'publish_date' => now()->toDateString(),
            'status' => 0,
            'order_no' => -1000000,
        ]);
    }
}
