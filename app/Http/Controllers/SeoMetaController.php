<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeoMetaRequest;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\SeoMeta;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SeoMetaController extends Controller
{
    public function index(): View
    {
        $seoMetas = SeoMeta::forType(SeoMeta::TypeMainSite)
            ->latest()
            ->get();

        return view('seo_meta.index', [
            'seoMetas' => $seoMetas,
            'pageOptions' => $this->pageOptions(),
        ]);
    }

    public function store(SeoMetaRequest $request): RedirectResponse
    {
        $payload = $this->payload($request);

        if ($this->targetAlreadyHasSeoMeta($payload)) {
            return back()->withInput()->withErrors([
                'page_key' => 'SEO data already exists for the selected page. Edit the existing entry instead.',
            ]);
        }

        if ($request->hasFile('og_image')) {
            $payload['og_image_path'] = $this->saveOgImage($request->file('og_image'));
        }

        SeoMeta::create($payload);

        return redirect()->route('seo-meta.index')->with('success', 'SEO data added successfully');
    }

    public function update(SeoMetaRequest $request, SeoMeta $seoMeta): RedirectResponse
    {
        $payload = $this->payload($request);

        if ($this->targetAlreadyHasSeoMeta($payload, $seoMeta)) {
            return back()->withInput()->withErrors([
                'page_key' => 'SEO data already exists for the selected page. Edit the existing entry instead.',
            ]);
        }

        $previousImage = $seoMeta->og_image_path;

        if ($request->hasFile('og_image')) {
            $payload['og_image_path'] = $this->saveOgImage($request->file('og_image'));
        } elseif ($request->boolean('remove_og_image')) {
            $payload['og_image_path'] = null;
        }

        $seoMeta->update($payload);

        if ($previousImage && $seoMeta->og_image_path !== $previousImage) {
            $this->deleteOgImage($previousImage);
        }

        return redirect()->route('seo-meta.index')->with('success', 'SEO data updated successfully');
    }

    public function destroy(SeoMeta $seoMeta): RedirectResponse
    {
        $imagePath = $seoMeta->og_image_path;
        $seoMeta->delete();

        if ($imagePath) {
            $this->deleteOgImage($imagePath);
        }

        return redirect()->route('seo-meta.index')->with('success', 'SEO data deleted successfully');
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function pageOptions(): array
    {
        $options = [
            SeoMeta::PageTypePage => [
                'default' => [
                    'label' => 'Default SEO',
                    'page_type' => SeoMeta::PageTypeDefault,
                    'route_name' => null,
                    'path' => null,
                    'entity_type' => null,
                    'entity_id' => null,
                    'slug' => null,
                ],
                'home' => $this->pageOption('Home', 'home', '/'),
                'speaker/pro-loudspeaker' => $this->pageOption('Pro Loudspeaker', 'category.list', '/speaker/pro-loudspeaker'),
                'speaker/home-loudspeaker' => $this->pageOption('Home Loudspeaker', 'category.list', '/speaker/home-loudspeaker'),
                'about-us' => $this->pageOption('About Us', null, '/about-us'),
                'mission' => $this->pageOption('Mission', 'mission', '/mission'),
                'values' => $this->pageOption('Values', 'values', '/values'),
                'events-and-blogs' => $this->pageOption('Events & Blogs', 'public.blogs', '/events-and-blogs'),
                'blogs' => $this->pageOption('Blogs', 'public.blog.index', '/blogs'),
                'events' => $this->pageOption('Events', 'public.event.index', '/events'),
                'videos' => $this->pageOption('Videos', null, '/videos'),
                'contact-us' => $this->pageOption('Contact Us', 'contact.us', '/contact-us'),
                'product-enquiry' => $this->pageOption('Product Enquiry', 'product.enquiry', '/product-enquiry'),
                'application-for-dealership' => $this->pageOption('Application for Dealership', 'application.dealership', '/application-for-dealership'),
                'privacy-policy' => $this->pageOption('Privacy Policy', null, '/privacy-policy'),
                'refund-policy' => $this->pageOption('Refund Policy', null, '/refund-policy'),
                'shipping-policy' => $this->pageOption('Shipping Policy', null, '/shipping-policy'),
                'terms-and-conditions' => $this->pageOption('Terms and Conditions', null, '/terms-and-conditions'),
                'legal-disclaimer' => $this->pageOption('Legal Disclaimer', null, '/legal-disclaimer'),
                'disclaimer' => $this->pageOption('Disclaimer', null, '/disclaimer'),
                'test-standard' => $this->pageOption('Test Standard', null, '/test-standard'),
                'attention-manufacturers' => $this->pageOption('Attention Manufacturers', null, '/attention-manufacturers'),
            ],
            SeoMeta::PageTypeCategory => [],
            SeoMeta::PageTypeProduct => [],
            SeoMeta::PageTypeBlog => [],
            SeoMeta::PageTypeEvent => [],
        ];

        Category::orderBy('type_id')->orderBy('order_no')->get()->each(function (Category $category) use (&$options): void {
            $type = $category->type_id == 1 ? 'pro-loudspeaker' : 'home-loudspeaker';

            $options[SeoMeta::PageTypeCategory][(string) $category->id] = [
                'label' => $this->cleanOptionLabel($category->name),
                'page_type' => SeoMeta::PageTypeCategory,
                'route_name' => 'category.products',
                'path' => '/speaker/'.$type.'/'.$category->slug,
                'entity_type' => Category::class,
                'entity_id' => $category->id,
                'slug' => $category->slug,
            ];
        });

        Product::with('category')->orderBy('category_id')->orderBy('order_no')->get()->each(function (Product $product) use (&$options): void {
            if (! $product->category) {
                return;
            }

            $type = $product->category->type_id == 1 ? 'pro-loudspeaker' : 'home-loudspeaker';

            $options[SeoMeta::PageTypeProduct][(string) $product->id] = [
                'label' => $this->cleanOptionLabel($product->name),
                'page_type' => SeoMeta::PageTypeProduct,
                'route_name' => 'product.public.details',
                'path' => '/speaker/'.$type.'/'.$product->category->slug.'/'.$product->slug,
                'entity_type' => Product::class,
                'entity_id' => $product->id,
                'slug' => $product->slug,
            ];
        });

        Blog::query()
            ->where('type', SeoMeta::PageTypeBlog)
            ->whereNotNull('slug')
            ->orderBy('order_no')
            ->orderBy('title')
            ->get()
            ->each(function (Blog $blog) use (&$options): void {
                $options[SeoMeta::PageTypeBlog][(string) $blog->id] = $this->contentOption(
                    content: $blog,
                    pageType: SeoMeta::PageTypeBlog,
                    routeName: 'public.blog.show',
                    pathPrefix: 'blog',
                );
            });

        Blog::query()
            ->where('type', SeoMeta::PageTypeEvent)
            ->whereNotNull('slug')
            ->orderBy('order_no')
            ->orderBy('title')
            ->get()
            ->each(function (Blog $event) use (&$options): void {
                $options[SeoMeta::PageTypeEvent][(string) $event->id] = $this->contentOption(
                    content: $event,
                    pageType: SeoMeta::PageTypeEvent,
                    routeName: 'public.event.show',
                    pathPrefix: 'event',
                );
            });

        return $options;
    }

    /**
     * @return array<string, mixed>
     */
    private function contentOption(Blog $content, string $pageType, string $routeName, string $pathPrefix): array
    {
        return [
            'label' => $this->cleanOptionLabel($content->title),
            'page_type' => $pageType,
            'route_name' => $routeName,
            'path' => '/'.$pathPrefix.'/'.$content->slug,
            'entity_type' => Blog::class,
            'entity_id' => $content->id,
            'slug' => $content->slug,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function pageOption(string $label, ?string $routeName, string $path): array
    {
        return [
            'label' => $label,
            'page_type' => SeoMeta::PageTypePage,
            'route_name' => $routeName,
            'path' => $path,
            'entity_type' => null,
            'entity_id' => null,
            'slug' => trim($path, '/') ?: null,
        ];
    }

    private function cleanOptionLabel(string $label): string
    {
        return str_replace([
            'â€œ',
            'â€',
            'â€™',
            'â€˜',
            'â€“',
            'â€”',
            'â„¦',
        ], [
            '"',
            '"',
            "'",
            "'",
            '-',
            '-',
            'Ω',
        ], $label);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(SeoMetaRequest $request): array
    {
        $validated = $request->validated();
        $target = $this->resolveTarget($validated['page_type'], $validated['page_key']);

        return array_merge($target, Arr::only($validated, [
            'title',
            'keywords',
            'description',
            'page_description',
            'canonical_url',
            'robots',
            'is_active',
        ]), [
            'type' => SeoMeta::TypeMainSite,
        ]);
    }

    private function saveOgImage(UploadedFile $image): string
    {
        $destinationPath = public_path('uploads/seo-meta');
        File::ensureDirectoryExists($destinationPath);

        $fileName = Str::uuid().'.'.$image->extension();
        $image->move($destinationPath, $fileName);

        return $fileName;
    }

    private function deleteOgImage(string $fileName): void
    {
        if (basename($fileName) !== $fileName) {
            return;
        }

        $imagePath = public_path('uploads/seo-meta/'.$fileName);

        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveTarget(string $pageType, string $pageKey): array
    {
        $options = $this->pageOptions();

        abort_if(! isset($options[$pageType][$pageKey]), 422, 'Selected page is invalid.');

        return Arr::except($options[$pageType][$pageKey], ['label']);
    }

    /**
     * @param array<string, mixed> $target
     */
    private function targetAlreadyHasSeoMeta(array $target, ?SeoMeta $except = null): bool
    {
        $query = SeoMeta::forType(SeoMeta::TypeMainSite)
            ->forPageType($target['page_type']);

        if ($target['entity_type'] !== null && $target['entity_id'] !== null) {
            $query->forEntity($target['entity_type'], $target['entity_id']);
        } else {
            $query->where('path', $target['path']);
        }

        if ($except) {
            $query->whereKeyNot($except->getKey());
        }

        return $query->exists();
    }
}
