<?php
namespace Database\Seeders;

use App\Helpers\PageHelper;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        if (config('database.default') === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            Page::query()->delete();
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (config('database.default') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Page::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config('database.default'), ['pgsql', 'sqlsrv'])) {
            Page::truncate();
        }

        foreach ($this->getPages() as $page) {
            $isDefault    = false;
            $defaultUseAs = null;

            if ($page['title'] === 'Home') {
                $isDefault    = true;
                $defaultUseAs = PageHelper::DAFAULT_USE_AS_HOME;
            }

            if ($page['title'] === 'Latest') {
                $isDefault    = true;
                $defaultUseAs = PageHelper::DAFAULT_USE_AS_LATEST;
            }

            if ($page['title'] === 'Search') {
                $isDefault    = true;
                $defaultUseAs = PageHelper::DAFAULT_USE_AS_SEARCH;
            }

            Page::factory()->state([
                'title'          => $page['title'],
                'brief'          => $page['brief'] ?? null,
                'body'           => $page['body'] ?? null,
                'seo_title'      => $page['title'],
                'seo_brief'      => $page['brief'] ?? null,
                'seo_keywords'   => $page['seo_keywords'] ?? null,
                'is_default'     => $isDefault,
                'default_use_as' => $defaultUseAs,
                'parent_id'      => null,
                'title_tree'     => $page['title'],
                'slug_tree'      => Str::slug($page['title']),
                'is_published'   => true,
            ])->create();
        }
    }

    private function getPages(): array
    {
        return [

            [
                'title'        => 'Home',
                'brief'        => 'Welcome to our news portal with the latest updates, featured stories, and important headlines.',
                'seo_keywords' => 'home, news portal, latest news, breaking news, top headlines',
                'body'         => null,
            ],

            [
                'title'        => 'Latest',
                'brief'        => 'Read the most recent news updates, breaking stories, and current events from trusted sources.',
                'seo_keywords' => 'latest news, recent updates, breaking news, current news, live news',
                'body'         => null,
            ],

            [
                'title'        => 'Search',
                'brief'        => 'Search and find news, articles, topics, categories, locations, and events quickly.',
                'seo_keywords' => 'search news, find news, news search, article search, topic search',
                'body'         => null,
            ],

            [
                'title'        => 'Contact',
                'brief'        => 'Get in touch with us for inquiries, feedback, support, news tips, or business communication.',
                'seo_keywords' => 'contact us, support, feedback, news tips, communication',
                'body'         => '
<section class="bg-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-900">Contact Us</h2>
            <p class="mt-3 text-gray-600">
                We would love to hear from you. Reach out to us for support, feedback, news submissions, or business inquiries.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-2xl font-semibold text-gray-900 mb-6">
                    Contact Information
                </h3>

                <div class="space-y-5">
                    <div>
                        <h4 class="font-medium text-gray-500">Email</h4>
                        <p class="text-gray-800">info@example.com</p>
                    </div>

                    <div>
                        <h4 class="font-medium text-gray-500">Phone</h4>
                        <p class="text-gray-800">+880 1234 567890</p>
                    </div>

                    <div>
                        <h4 class="font-medium text-gray-500">Address</h4>
                        <p class="text-gray-800">
                            123 Business Street, Dhaka, Bangladesh
                        </p>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl shadow-sm border border-gray-200">
                <iframe
                    src="https://www.google.com/maps?q=Dhaka,Bangladesh&output=embed"
                    width="100%"
                    height="350"
                    style="border:0;"
                    loading="lazy"
                    allowfullscreen="">
                </iframe>
            </div>
        </div>
    </div>
</section>',
            ],

            [
                'title'        => 'About',
                'brief'        => 'Learn more about our news platform, mission, values, editorial focus, and commitment to reliable journalism.',
                'seo_keywords' => 'about us, news platform, our mission, journalism, media organization',
                'body'         => '
<section class="bg-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">About Us</h2>
            <p class="mt-4 text-gray-600 max-w-3xl mx-auto">
                We are committed to delivering reliable, timely, and meaningful news to our readers with honesty, accuracy, and responsibility.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center mb-12">
            <div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">Who We Are</h3>
                <p class="text-gray-700 leading-relaxed">
                    Our news platform is built to inform, educate, and connect people with the stories that matter. We cover local, national, and global news with a strong focus on truth, public interest, and responsible journalism.
                </p>
            </div>

            <div class="bg-gray-50 rounded-2xl p-6 sm:p-8 shadow-sm">
                <h3 class="text-2xl font-semibold text-gray-900 mb-4">Our Mission</h3>
                <p class="text-gray-700 leading-relaxed">
                    Our mission is to provide accurate news, thoughtful analysis, and useful information that helps readers understand events and make informed decisions.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h4 class="text-xl font-semibold text-gray-900 mb-3">Reliable News</h4>
                <p class="text-gray-600 leading-relaxed">
                    We focus on verified information, credible sources, and clear reporting.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h4 class="text-xl font-semibold text-gray-900 mb-3">Editorial Integrity</h4>
                <p class="text-gray-600 leading-relaxed">
                    Our editorial approach is guided by fairness, balance, and public responsibility.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h4 class="text-xl font-semibold text-gray-900 mb-3">Community Focus</h4>
                <p class="text-gray-600 leading-relaxed">
                    We value stories that reflect people, communities, culture, and social issues.
                </p>
            </div>
        </div>
    </div>
</section>',
            ],

            [
                'title'        => 'Public Policy',
                'brief'        => 'Read our public policy information, community standards, content guidelines, and platform responsibilities.',
                'seo_keywords' => 'public policy, content policy, community guidelines, platform policy, user safety',
                'body'         => '
<section class="bg-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Public Policy</h2>
            <p class="mt-4 text-gray-600 max-w-3xl mx-auto">
                Our public policy explains our community standards, content guidelines, user safety principles, and platform responsibilities.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Content Standards</h3>
                <p class="text-gray-600 leading-relaxed">
                    We aim to publish accurate, responsible, and respectful content that serves the public interest.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Community Guidelines</h3>
                <p class="text-gray-600 leading-relaxed">
                    Users are expected to engage respectfully and avoid harmful, abusive, misleading, or unlawful activities.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">User Safety</h3>
                <p class="text-gray-600 leading-relaxed">
                    We prioritize user safety by maintaining responsible moderation, reporting options, and secure platform practices.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Editorial Responsibility</h3>
                <p class="text-gray-600 leading-relaxed">
                    Our editorial process follows fairness, verification, transparency, and accountability.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Platform Responsibility</h3>
                <p class="text-gray-600 leading-relaxed">
                    We work to keep our platform reliable, accessible, secure, and useful for readers and contributors.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Policy Updates</h3>
                <p class="text-gray-600 leading-relaxed">
                    We may update our policies when needed to improve safety, compliance, transparency, and user experience.
                </p>
            </div>
        </div>
    </div>
</section>',
            ],

            [
                'title'        => 'Terms and Conditions',
                'brief'        => 'Review the terms, conditions, rules, and responsibilities for using our website and services.',
                'seo_keywords' => 'terms and conditions, website terms, user agreement, service terms, legal policy',
                'body'         => '
<section class="bg-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Terms and Conditions</h2>
            <p class="mt-4 text-gray-600 max-w-3xl mx-auto">
                Please read these terms carefully before using our website, content, and services.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Use of Website</h3>
                <p class="text-gray-600 leading-relaxed">
                    By using our website, you agree to follow our rules, policies, and applicable laws.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">User Responsibility</h3>
                <p class="text-gray-600 leading-relaxed">
                    Users must not misuse the website, publish harmful content, or attempt unauthorized access.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Content Ownership</h3>
                <p class="text-gray-600 leading-relaxed">
                    All published content, design, text, images, and materials belong to their respective owners.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Accuracy of Information</h3>
                <p class="text-gray-600 leading-relaxed">
                    We try to provide accurate information, but we do not guarantee that all content is always complete or error-free.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Third-Party Links</h3>
                <p class="text-gray-600 leading-relaxed">
                    Our website may contain external links. We are not responsible for third-party websites or their content.
                </p>
            </div>

            <div class="bg-gray-50 rounded-xl p-6 shadow-sm">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Changes to Terms</h3>
                <p class="text-gray-600 leading-relaxed">
                    We may update these terms when needed. Continued use of the website means you accept the updated terms.
                </p>
            </div>
        </div>
    </div>
</section>',
            ],
        ];
    }
}
