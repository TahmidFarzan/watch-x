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

    public function themes()
    {
        $theme = $this->siteService->themes();
        return response()->json($theme);
    }

    public function getTopbarMenuMenuItem(Request $request)
    {
        $menus = $this->siteService->getTopbarMenuMenuItem($request);
        return response()->json($menus);
    }

    public function getHeaderMenuMenuItem(Request $request)
    {
        $menus = $this->siteService->getHeaderMenuMenuItem($request);
        return response()->json($menus);
    }

    public function getFooterMenuMenuItem(Request $request)
    {
        $menus = $this->siteService->getFooterMenuMenuItem($request);
        return response()->json($menus);
    }


    public function menuItemSubMenuItems(Request $request, string $slug)
    {
        $menuItem = $this->siteService->menuItem($slug);

        return response()->json(
            $this->siteService->menuItemSubMenuItems($request, $menuItem)
        );
    }

    public function getGoogleAdsence(Request $request)
    {
        $googleAdsences = $this->siteService->getGoogleAdsence($request);
        return response()->json($googleAdsences);
    }

}
