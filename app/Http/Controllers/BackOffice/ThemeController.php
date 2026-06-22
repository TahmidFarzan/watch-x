<?php
namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\ThemeService;
use App\Http\Controllers\Controller;
use App\Http\Requests\ThemeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class ThemeController extends Controller
{
    protected ThemeService $themes;

    public function __construct(ThemeService $themes)
    {
        $this->themes = $themes;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index(Request $request)
    {
        $theme = $this->themes->new();

        Gate::authorize('viewAny', $theme);

        $themes = $this->themes->search($request);

        return Inertia::render('back-office/themes/Index', [
            'themes' => $themes,
        ]);
    }

    public function details(string $slug)
    {
        $theme = $this->themes->findBySlug($slug);
        $theme = $this->themes->loadRelations($theme);

        Gate::authorize('view', $theme);

        return Inertia::render('back-office/themes/Details', [
            'theme' => $theme,
        ]);
    }

    public function edit(string $slug)
    {
        $theme = $this->themes->findBySlug($slug);
        $theme = $this->themes->loadRelations($theme);

        Gate::authorize('update', $theme);

        return Inertia::render('back-office/themes/Create', [
            'theme' => $theme,
        ]);
    }

    public function update(ThemeRequest $request, string $slug)
    {
        $theme = $this->themes->findBySlug($slug);

        Gate::authorize('update', $theme);

        $result = $this->themes->save($request, $theme);

        return to_route('back-office.themes.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
