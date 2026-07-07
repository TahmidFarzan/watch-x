<?php

namespace Database\Seeders;

use App\Helpers\MenuHelper;
use App\Models\Menu;
use App\Models\MenuType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuUpdateSeeder extends Seeder
{
    public function run(): void
    {
        $menus = Menu::orderBy("id","desc")->get();
        foreach($menus as $menu){
            $menuType = null;
            if(Str::contains($menu->name, 'Header', true)){
                $menuType= MenuType::where("name",MenuHelper::MENU_TYPE_HEADER)->firstOrFail();
            }

            if(Str::contains($menu->name, 'Topbar', true)){
                $menuType= MenuType::where("name",MenuHelper::MENU_TYPE_TOPBAR)->firstOrFail();

            }

            if(Str::contains($menu->name, 'Footer', true)){
                $menuType= MenuType::where("name",MenuHelper::MENU_TYPE_FOOTER)->firstOrFail();
            }

            if($menuType){
                $menu->menu_type_id = $menuType?->id;
                $menu->save();
            }

        }
    }
}
