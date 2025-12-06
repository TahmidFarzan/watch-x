<?php

namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\MenuItemManagementService;
use App\Services\BackOffice\MenuManagementService;
use App\Http\Controllers\Controller;
use App\Http\Requests\MenuItemRequest;
use App\Http\Requests\MenuRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class MenuManagementController extends Controller
{
    protected MenuManagementService $menuService;
    protected MenuItemManagementService $menuItemService;

    public function __construct(
        MenuManagementService $menuService,
        MenuItemManagementService $menuItemService
    ) {
        $this->menuService = $menuService;
        $this->menuItemService = $menuItemService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function index(Request $request)
    {
        $menu = $this->menuService->new();

        Gate::authorize('viewAny', $menu);

        $menus = $this->menuService->search($request);

        return Inertia::render('back-office/menus/Index', [
            'menus' => $menus,
        ]);
    }

    public function details(string $slug)
    {
        $menu = $this->menuService->findBySlug($slug);
        $menu = $this->menuService->loadRelations($menu);

        Gate::authorize('view', $menu);

        return Inertia::render('back-office/menus/Details', [
            'menu' => $menu,
        ]);
    }

    public function create()
    {
        $menu = $this->menuService->new();

        Gate::authorize('create', $menu);

        return Inertia::render('back-office/menus/Create', [
            'menu' => $menu,
        ]);
    }

    public function edit(string $slug)
    {
        $menu = $this->menuService->findBySlug($slug);
        $menu = $this->menuService->loadRelations($menu);

        Gate::authorize('update', $menu);

        return Inertia::render('back-office/menus/Create', [
            'menu' => $menu,
        ]);
    }

    public function save(MenuRequest $request)
    {
        $menu = $this->menuService->new();

        Gate::authorize('create', $menu);

        $result = $this->menuService->save($request, $menu);

        return to_route('back-office.menus.index')->with('flash_message', $result);
    }

    public function update(MenuRequest $request, string $slug)
    {
        $menu = $this->menuService->findBySlug($slug);

        Gate::authorize('update', $menu);

        $result = $this->menuService->save($request, $menu);

        return to_route('back-office.menus.index')->with('flash_message', $result);
    }

    public function active(string $slug)
    {
        $menu = $this->menuService->findBySlug($slug);

        Gate::authorize('update', $menu);

        $result = $this->menuService->active($menu);

        return to_route('back-office.menus.index')->with('flash_message', $result);
    }

    public function inactive(string $slug)
    {
        $menu = $this->menuService->findBySlug($slug);

        Gate::authorize('update', $menu);

        $result = $this->menuService->inactive($menu);

        return to_route('back-office.menus.index')->with('flash_message', $result);
    }

    public function delete(string $slug)
    {
        $menu = $this->menuService->findBySlug($slug);

        Gate::authorize('delete', $menu);

        $result = $this->menuService->delete($menu);

        return to_route('back-office.menus.index')->with('flash_message', $result);
    }

    public function menuItemIndex(Request $request, string $menuSlug)
    {
        $menu = $this->menuService->findBySlug($menuSlug);

        $menuItem = $this->menuItemService->new();

        Gate::authorize('viewAny', $menuItem);

        $menuItems = $this->menuItemService->search($menu, $request);

        return Inertia::render('back-office/menus/menu-items/Index', [
            'menu' => $menu,
            'menuItems' => $menuItems,
        ]);
    }

    public function menuItemDetails(string $menuSlug, string $slug)
    {
        $menu = $this->menuService->findBySlug($menuSlug);

        $menuItem = $this->menuItemService->findBySlug($menu, $slug);
        $menuItem = $this->menuItemService->loadRelations($menuItem);

        Gate::authorize('view', $menuItem);

        return Inertia::render('back-office/menus/menu-items/Details', [
            'menu' => $menu,
            'menuItem' => $menuItem,
        ]);
    }

    public function menuItemCreate(string $menuSlug)
    {
        $menu = $this->menuService->findBySlug($menuSlug);

        $menuItem = $this->menuItemService->new();

        Gate::authorize('create', $menuItem);

        return Inertia::render('back-office/menus/menu-items/Create', [
            'menu' => $menu,
            'menuItem' => $menuItem,
        ]);
    }

    public function menuItemEdit(string $menuSlug, string $slug)
    {
        $menu = $this->menuService->findBySlug($menuSlug);

        $menuItem = $this->menuItemService->findBySlug($menu, $slug);
        $menuItem = $this->menuItemService->loadRelations($menuItem);

        Gate::authorize('update', $menuItem);

        return Inertia::render('back-office/menus/menu-items/Create', [
            'menu' => $menu,
            'menuItem' => $menuItem,
        ]);
    }

    public function menuItemSave(MenuItemRequest $request, string $menuSlug)
    {
        $menu = $this->menuService->findBySlug($menuSlug);

        $menuItem = $this->menuItemService->new();

        Gate::authorize('create', $menuItem);

        $result = $this->menuItemService->save($request, $menu, $menuItem);

        return to_route('back-office.menus.menu-items.index', ['menuSlug' => $menu->slug])->with('flash_message', $result);
    }

    public function menuItemUpdate(MenuItemRequest $request, string $menuSlug, string $slug)
    {
        $menu = $this->menuService->findBySlug($menuSlug);

        $menuItem = $this->menuItemService->findBySlug($menu, $slug);

        Gate::authorize('update', $menuItem);

        $result = $this->menuItemService->save($request, $menu, $menuItem);

        return to_route('back-office.menus.menu-items.index', ['menuSlug' => $menu->slug])->with('flash_message', $result);
    }

    public function menuItemDelete(string $menuSlug, string $slug)
    {
        $menu = $this->menuService->findBySlug($menuSlug);

        $menuItem = $this->menuItemService->findBySlug($menu, $slug);

        Gate::authorize('delete', $menuItem);

        $result = $this->menuItemService->delete($menu, $menuItem);

        return to_route('back-office.menus.menu-items.index', ['menuSlug' => $menu->slug])->with('flash_message', $result);
    }
}
