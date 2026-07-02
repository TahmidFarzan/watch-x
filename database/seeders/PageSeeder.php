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
                'brief'        => 'Discover the latest movies, TV series, dramas, anime, and web series. Browse trending titles, new releases, and popular entertainment with fast streaming and download options.',
                'seo_keywords' => 'movies, tv series, dramas, anime, web series, latest movies, trending movies, movie downloads, online streaming',
                'body'         => null,
            ],

            [
                'title'        => 'Latest',
                'brief'        => 'Explore the newest movie releases, recently added TV series, dramas, anime, and web series. Stay updated with the latest entertainment content available for streaming and download.',
                'seo_keywords' => 'latest movies, new releases, latest tv series, latest dramas, latest anime, recently added, movie updates, entertainment',
                'body'         => null,
            ],

            [
                'title'        => 'Search',
                'brief'        => 'Search movies, TV series, dramas, anime, web series, actors, genres, and collections to quickly find your favorite entertainment.',
                'seo_keywords' => 'search movies, search tv series, search dramas, movie finder, tv show search, anime search, entertainment search',
                'body'         => null,
            ],

            [
                'title'        => 'Contact',
                'brief'        => 'Get in touch with us for inquiries, feedback, support, news tips, or business communication.',
                'seo_keywords' => 'contact us, support, feedback, news tips, communication',
                'body'         => $this->contactPageBody(),
            ],

            [
                'title'        => 'About',
                'brief'        => 'Learn more about our news platform, mission, values, editorial focus, and commitment to reliable journalism.',
                'seo_keywords' => 'about us, news platform, our mission, journalism, media organization',
                'body'         => $this->aboutPageBody(),
            ],

            [
                'title'        => 'Privacy Policy',
                'brief'        => 'Read our privacy policy information, community standards, content guidelines, and platform responsibilities.',
                'seo_keywords' => 'privacy policy, content policy, community guidelines, platform policy, user safety',
                'body'         => $this->privacyPolicyPageBody(),
            ],

            [
                'title'        => 'Terms and Conditions',
                'brief'        => 'Review the terms, conditions, rules, and responsibilities for using our website and services.',
                'seo_keywords' => 'terms and conditions, website terms, user agreement, service terms, legal policy',
                'body'         => $this->termsAndConditionsPageBody(),
            ],
        ];
    }

    private function contactPageBody(): string
    {
        return <<<HTML
<div>

    <div class="text-center mb-5">

        <h2 class="fw-bold">
            Contact Us
        </h2>

        <p class="text-muted mx-auto">
            Looking for a movie, TV series, anime, or other content?
            Send us your request and we will review it for future availability.
        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body p-4">

                    <h3 class="h4 mb-4">
                        Contact Information
                    </h3>

                    <div class="mb-4">

                        <div class="small text-secondary text-uppercase fw-semibold">
                            Email
                        </div>

                        <div>
                            info@example.com
                        </div>

                    </div>

                    <div class="mb-4">

                        <div class="small text-secondary text-uppercase fw-semibold">
                            Website Support
                        </div>

                        <div>
                            Support, feedback, report issues,
                            and content requests
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body p-4">

                    <h3 class="h4 mb-4">
                        Request Content
                    </h3>

                    <p class="text-muted">
                        If content is unavailable,
                        send a request by email.
                    </p>

                    <a
                        href="mailto:contact@example.com"
                        class="text-decoration-none fw-semibold"
                    >
                        contact@example.com
                    </a>

                    <div class="alert alert-warning mt-4 mb-0">

                        <h4 class="h6 fw-bold">
                            Subject Line Examples
                        </h4>

                        <ul>
                            <li>Movie Request - Interstellar (2014)</li>
                            <li>TV Series Request - Breaking Bad (2008)</li>
                            <li>Anime Request - Demon Slayer (2019)</li>
                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
HTML;
    }

    private function aboutPageBody(): string
    {
        return <<<HTML
<div>

    <div class="text-center mb-5">

        <h2 class="fw-bold">
            About Us
        </h2>

        <p
            class="text-muted mx-auto">
            Discover movies, TV series, anime, and entertainment content in one place.
            We aim to provide a simple, organized, and user-friendly experience.
        </p>

    </div>

    <div class="row align-items-center g-4 mb-5">

        <div class="col-lg-6">

            <h3 class="h3 fw-semibold mb-4">
                Who We Are
            </h3>

            <p class="text-muted">
                Our platform helps users discover and explore entertainment
                content across different categories including movies,
                TV series, anime, and related media information.
            </p>

            <p class="text-muted">
                We focus on creating a clean browsing experience with
                regularly updated content and easy navigation.
            </p>

        </div>

        <div class="col-lg-6">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h3 class="h3 fw-semibold mb-4">
                        Our Mission
                    </h3>

                    <p class="text-muted">
                        Our mission is to help users find and explore
                        entertainment content while maintaining a fast,
                        accessible, and enjoyable experience.
                    </p>

                    <p class="text-muted mb-0">
                        Advertising may appear on this website to support
                        hosting, maintenance, and future improvements.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <div class="row g-4">

        <div class="col-sm-6 col-lg-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h4 class="h5 mb-3">
                        Entertainment Discovery
                    </h4>

                    <p class="text-muted mb-0">
                        Explore movies, TV series, anime,
                        and related content.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-sm-6 col-lg-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h4 class="h5 mb-3">
                        User Experience
                    </h4>

                    <p class="text-muted mb-0">
                        Designed to be responsive,
                        simple, and easy to use.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-sm-6 col-lg-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h4 class="h5 mb-3">
                        Content Requests
                    </h4>

                    <p class="text-muted mb-0">
                        Users can request content
                        for future review.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-sm-6 col-lg-3">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h4 class="h5 mb-3">
                        Advertising Support
                    </h4>

                    <p class="text-muted mb-0">
                        Ads help support website
                        operations and improvements.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <div class="alert alert-primary mt-5">

        <h3 class="h5 mb-2">
            Advertising Notice
        </h3>

        <p class="mb-0">
            This website may display advertisements
            from third-party advertising partners.
            Ads help maintain and improve the platform.
        </p>

    </div>

</div>
HTML;
    }

    private function privacyPolicyPageBody(): string
    {
        return <<<HTML
<div>

    <div class="text-center mb-5">

        <h2 class="fw-bold">
            Privacy Policy
        </h2>

        <p
            class="text-muted mx-auto">
            Your privacy matters to us. This Privacy Policy explains how we collect,
            use, protect, and manage information while using our website.
        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Information Collection
                    </h3>

                    <p class="text-muted mb-0">
                        We may collect limited information such as browser data,
                        device information, and usage statistics to improve
                        website performance.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Cookies
                    </h3>

                    <p class="text-muted mb-0">
                        Cookies may be used to improve user experience,
                        remember preferences, and support analytics.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Advertising
                    </h3>

                    <p class="text-muted mb-0">
                        This website may display advertisements from
                        third-party advertising partners including
                        Google AdSense.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Analytics
                    </h3>

                    <p class="text-muted mb-0">
                        Analytics services may be used to understand
                        website traffic and improve user experience.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Third-Party Services
                    </h3>

                    <p class="text-muted mb-0">
                        External services integrated into the website
                        may operate under their own policies.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Policy Updates
                    </h3>

                    <p class="text-muted mb-0">
                        This Privacy Policy may change periodically
                        to reflect operational or legal updates.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <div class="alert alert-primary mt-5">

        <h3 class="h5 mb-3">
            Google AdSense Notice
        </h3>

        <p class="mb-0">
            Google and advertising partners may use cookies to serve ads
            based on previous visits to this website or other websites.
            Users may manage advertising preferences through browser settings.
        </p>

    </div>

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body">

            <h3 class="h5 mb-3">
                Contact
            </h3>

            <p class="mb-0 text-muted">
                If you have questions regarding this Privacy Policy,
                please contact us using the information available
                on our Contact page.
            </p>

        </div>

    </div>

</div>
HTML;
    }

    private function termsAndConditionsPageBody(): string
    {
        return <<<HTML
<div>

    <div class="text-center mb-5">

        <h2 class="fw-bold">
            Terms and Conditions
        </h2>

        <p
            class="text-muted mx-auto">
            Please read these terms carefully before using our website
            and services. By accessing or using this website,
            you agree to these terms.
        </p>

    </div>

    <div class="row g-4">

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Website Usage
                    </h3>

                    <p class="text-muted mb-0">
                        You agree to use this website only for lawful
                        purposes and in accordance with these terms.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Content Availability
                    </h3>

                    <p class="text-muted mb-0">
                        Content availability may change over time and
                        we do not guarantee any title will remain available.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        User Responsibility
                    </h3>

                    <p class="text-muted mb-0">
                        Users must not misuse the website, attempt
                        unauthorized access, or violate applicable laws.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Intellectual Property
                    </h3>

                    <p class="text-muted mb-0">
                        Trademarks, logos, and related materials belong
                        to their respective owners where applicable.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Advertising
                    </h3>

                    <p class="text-muted mb-0">
                        This website may display advertisements including
                        Google AdSense advertisements to support operations.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h3 class="h5 mb-3">
                        Third-Party Services
                    </h3>

                    <p class="text-muted mb-0">
                        External websites and services may operate under
                        separate terms and privacy policies.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <div class="alert alert-warning mt-5">

        <h3 class="h5 mb-3">
            Disclaimer
        </h3>

        <p class="mb-0">
            Website content and features are provided on an
            "as available" basis without guarantees of
            uninterrupted availability or completeness.
        </p>

    </div>

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body">

            <h3 class="h5 mb-3">
                Updates to Terms
            </h3>

            <p class="mb-0 text-muted">
                We may update these terms periodically.
                Continued use of the website indicates
                acceptance of the revised terms.
            </p>

        </div>

    </div>

</div>
HTML;
    }
}
