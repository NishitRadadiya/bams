<?php

namespace Modules\Admin\Providers;

use Illuminate\Support\ServiceProvider;

class AdminMenuServiceProvider extends ServiceProvider
{
	/**
	 * Register the service provider.
	 *
	 * @return void
	 */
	public function register()
	{
		//
	}
	public function boot()
	{
		// get all data from menu.json file
		// $verticalMenuJson = file_get_contents(base_path('Modules/Admin/resources/data/menu-data/verticalMenu.json'));
		// $verticalMenuData = json_decode($verticalMenuJson);
		// $horizontalMenuJson = file_get_contents(base_path('Modules/Admin/resources/data/menu-data/horizontalMenu.json'));
		// $horizontalMenuData = json_decode($horizontalMenuJson);
		// $horizontalMenuPhp = file_get_contents(base_path('Modules/Admin/resources/data/menu-data/horizontalMenu.php'));
		// $horizontalMenuDataPhp = json_decode($horizontalMenuPhp);

		// Share all menuData to all the views
		//\View::share('AdminMenuData', [$horizontalMenuData,$horizontalMenuDataPhp]);
	}

	/**
	 * Get the services provided by the provider.
	 *
	 * @return array
	 */
	public function provides()
	{
		return [];
	}
}
