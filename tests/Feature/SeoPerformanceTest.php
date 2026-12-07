<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\InterventionDomain;
use App\Models\Post;
use App\Support\ImageInfo;
use App\Support\ImageOptimizer;
use App\Support\InternalLinks;
use App\Support\Seo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Favicons, images (dimensions, optimisation, srcset), titres, maillage interne. */
class SeoPerformanceTest extends TestCase
{
    use RefreshDatabase;

    private string $tmp;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tmp = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cndd-img-' . uniqid();
        mkdir($this->tmp);
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->tmp . DIRECTORY_SEPARATOR . '*') ?: []);
        @rmdir($this->tmp);
        parent::tearDown();
    }

    public function test_favicon_files_and_manifest_exist(): void
    {
        foreach (['favicon.ico', 'favicon-16x16.png', 'favicon-32x32.png', 'apple-touch-icon.png', 'icon-192.png', 'icon-512.png', 'site.webmanifest'] as $file) {
            $this->assertFileExists(public_path($file));
            $this->assertGreaterThan(100, filesize(public_path($file)), $file . ' ne doit pas être vide');
        }
        $this->assertSame([180, 180], array_slice(getimagesize(public_path('apple-touch-icon.png')), 0, 2));
        $this->assertSame([512, 512], array_slice(getimagesize(public_path('icon-512.png')), 0, 2));

        $manifest = json_decode((string) file_get_contents(public_path('site.webmanifest')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('#1a5d1a', $manifest['theme_color']);
        $this->assertCount(2, $manifest['icons']);
    }

    public function test_pages_declare_the_full_icon_set(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('rel="icon" href="' . asset('favicon.ico') . '"', $html);
        $this->assertStringContainsString('rel="apple-touch-icon"', $html);
        $this->assertStringContainsString('rel="manifest"', $html);
        $this->assertStringContainsString('name="theme-color" content="#1a5d1a"', $html);
        $this->assertStringContainsString('sizes="32x32"', $html);
    }

    public function test_every_image_in_front_pages_has_alt_and_title(): void
    {
        foreach (['/', '/notre-ong', '/nos-projets', '/actualites', '/nos-domaines', '/nous-soutenir'] as $uri) {
            $html = $this->get($uri)->assertOk()->getContent();
            preg_match_all('/<img\b[^>]*>/i', $html, $tags);
            foreach ($tags[0] as $tag) {
                $this->assertMatchesRegularExpression('/\salt="[^"]+"/', $tag, "alt vide ou absent sur $uri : $tag");
                $this->assertMatchesRegularExpression('/\stitle="[^"]+"/', $tag, "title vide ou absent sur $uri : $tag");
            }
        }
    }

    public function test_background_images_are_real_img_tags_not_removed_by_javascript(): void
    {
        $this->assertStringNotContainsString('cnddApplyBgImages', (string) file_get_contents(public_path('assets/js/main.js')));
        $this->assertStringContainsString('.bg-img > img', (string) file_get_contents(public_path('assets/css/a11y.css')));
    }

    public function test_title_tag_never_exceeds_sixty_characters(): void
    {
        $longTitle = 'Projet de renforcement de la résilience des communautés locales et de conservation du pangolin dans la forêt marécageuse';
        app(Seo::class)->set(['title' => $longTitle]);
        $resolved = app(Seo::class)->resolve();

        $this->assertLessThanOrEqual(60, mb_strlen($resolved['title']));
        $this->assertStringContainsString('…', $resolved['title'], 'Le titre trop long doit être raccourci avec une ellipse');
        $this->assertStringContainsString(' | ', $resolved['title'], 'Le suffixe de marque doit rester présent');
    }

    public function test_image_optimizer_resizes_and_never_enlarges(): void
    {
        $big = $this->tmp . DIRECTORY_SEPARATOR . 'big.png';
        $image = imagecreatetruecolor(2000, 1000);
        for ($i = 0; $i < 400; $i++) {
            imagefilledrectangle($image, random_int(0, 1900), random_int(0, 900), random_int(0, 2000), random_int(0, 1000), random_int(0, 0xFFFFFF));
        }
        imagepng($image, $big, 0);
        $before = filesize($big);

        $gain = (new ImageOptimizer())->optimize($big, 800);

        $this->assertGreaterThan(0, $gain);
        $this->assertLessThan($before, filesize($big));
        $this->assertSame([800, 400], array_slice(getimagesize($big), 0, 2));

        $small = $this->tmp . DIRECTORY_SEPARATOR . 'small.jpg';
        imagejpeg(imagecreatetruecolor(200, 100), $small, 95);
        (new ImageOptimizer())->optimize($small, 800);
        $this->assertSame([200, 100], array_slice(getimagesize($small), 0, 2), 'Une petite image ne doit jamais être agrandie');
    }

    public function test_image_optimizer_creates_webp_variants_only_when_original_is_wider(): void
    {
        $file = $this->tmp . DIRECTORY_SEPARATOR . 'photo.jpg';
        imagejpeg(imagecreatetruecolor(1000, 500), $file, 90);

        $made = (new ImageOptimizer())->variants($file);

        $this->assertSame([420, 640, 860], array_values(array_filter($made, fn ($w) => $w <= 860)));
        $this->assertLessThan(1000, max($made), "Aucune variante ne doit atteindre la largeur de l'original");
        $this->assertFileExists($this->tmp . DIRECTORY_SEPARATOR . 'photo-420w.webp');
        $this->assertSame([420, 210], array_slice(getimagesize($this->tmp . DIRECTORY_SEPARATOR . 'photo-420w.webp'), 0, 2));

        $tiny = $this->tmp . DIRECTORY_SEPARATOR . 'tiny.jpg';
        imagejpeg(imagecreatetruecolor(300, 300), $tiny);
        $this->assertSame([], (new ImageOptimizer())->variants($tiny));
        $this->assertSame([], (new ImageOptimizer())->variants($this->tmp . DIRECTORY_SEPARATOR . 'photo-420w.webp'), 'Pas de variante d\'une variante');
    }

    public function test_image_variants_are_never_heavier_than_the_original(): void
    {
        // Image déjà très compressée (qualité 10) : ses variantes ne l'allègent pas, elles ne doivent pas exister.
        $file = $this->tmp . DIRECTORY_SEPARATOR . 'compressed.jpg';
        $canvas = imagecreatetruecolor(1000, 700);
        for ($i = 0; $i < 4000; $i++) {
            imagesetpixel($canvas, random_int(0, 999), random_int(0, 699), random_int(0, 0xFFFFFF));
        }
        imagejpeg($canvas, $file, 10);

        $made = (new ImageOptimizer())->variants($file);

        foreach ($made as $width) {
            $variant = ImageOptimizer::variantPath($file, $width);
            $this->assertLessThan(filesize($file) * 0.9, filesize($variant), "variante {$width}w plus lourde que l'original");
        }
        foreach (ImageOptimizer::VARIANT_WIDTHS as $width) {
            if (! in_array($width, $made, true)) {
                $this->assertFileDoesNotExist(ImageOptimizer::variantPath($file, $width));
            }
        }
    }

    public function test_image_info_returns_real_dimensions_and_empty_for_unknown_files(): void
    {
        $this->assertSame('width="168" height="168"', ImageInfo::attrs('assets/images/logo/logo.png'));
        $this->assertSame('', ImageInfo::attrs('storage/inexistant/fichier.png'));
        $this->assertSame('', ImageInfo::attrs(null));
        $this->assertSame('', ImageInfo::srcset('assets/images/logo/logo.png'));
    }

    public function test_internal_links_connect_posts_to_their_category_and_mentioned_domains(): void
    {
        $category = Category::create(['name' => 'Éducation', 'slug' => 'education', 'type' => 'blog']);
        InterventionDomain::create(['title' => 'Agriculture durable', 'slug' => 'agriculture-durable', 'description' => 'x', 'image' => 'domains/x.png', 'order' => 1]);
        $post = Post::create(['category_id' => $category->id, 'title' => 'Atelier', 'slug' => 'atelier', 'image' => 'blog/x.jpg', 'content' => '<p>Nous parlons d\'agriculture durable avec les jeunes.</p>', 'is_published' => true, 'published_at' => now()]);
        Post::create(['category_id' => $category->id, 'title' => 'Autre article', 'slug' => 'autre-article', 'image' => 'blog/y.jpg', 'content' => 'x', 'is_published' => true, 'published_at' => now()]);

        $urls = InternalLinks::forPost($post)->pluck('url')->all();

        $this->assertContains(route('front.blog.index', ['category' => 'education']), $urls);
        $this->assertContains(route('front.blog.show', 'autre-article'), $urls);
        $this->assertContains(route('front.domains.show', 'agriculture-durable'), $urls);

        $html = $this->get(route('front.blog.show', 'atelier'))->assertOk()->getContent();
        $this->assertStringContainsString('Pour aller plus loin', $html);
        $this->assertStringContainsString(route('front.domains.show', 'agriculture-durable'), $html);
    }

    public function test_internal_links_never_fail_on_an_empty_site(): void
    {
        $project = new \App\Models\Project(['title' => 'Projet test', 'description' => 'Description']);
        $project->id = 999;
        $domain = new InterventionDomain(['title' => 'Social', 'slug' => 'social']);
        $domain->id = 999;

        $this->assertTrue(InternalLinks::forProject($project)->isEmpty());
        $this->assertTrue(InternalLinks::forDomain($domain)->isEmpty());
    }

    public function test_blog_category_filter_has_its_own_title(): void
    {
        Category::create(['name' => 'Éducation', 'slug' => 'education', 'type' => 'blog']);

        $html = $this->get('/actualites?category=education')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<title>Actualités Éducation \| [^<]+</title>#u', $html);
        $this->assertStringContainsString('<link rel="canonical" href="' . url('/actualites') . '"', $html);
    }
}
