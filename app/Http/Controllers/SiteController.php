<?php
namespace App\Http\Controllers;

use App\Services\SiteService;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    protected SiteService $siteService;

    public function __construct(SiteService $siteService)
    {
        $this->siteService = $siteService;
    }

    public function theme()
    {
        $theme = $this->siteService->getActiveTheme();
        return response()->json($theme);
    }

    public function navMenus(Request $request)
    {
        $menus = $this->siteService->getNavMenuItems($request);
        return response()->json($menus);
    }

    public function navMenuTree(Request $request)
    {
        $tree = $this->siteService->getNavMenuTree($request);
        return response()->json($tree);
    }
}
