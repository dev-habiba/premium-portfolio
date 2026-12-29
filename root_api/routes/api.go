package routes

import (
	laravel "go.laravel.com"
	"go.laravel.com/config"
	"go.laravel.com/routing"
	"go.laravel.com/web"

	menuModuleRoutes "app/modules/menu/routes"
	projectModuleRoutes "app/modules/project/routes"
	settingModuleRoutes "app/modules/setting/routes"
	skillModuleRoutes "app/modules/skill/routes"
	experienceModuleRoutes "app/modules/experience/routes"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/version", version)

	menuModuleRoutes.API(route, cfg)
	projectModuleRoutes.API(route, cfg)
	settingModuleRoutes.API(route, cfg)
	skillModuleRoutes.API(route, cfg)
	experienceModuleRoutes.API(route, cfg)
}

func version(*web.Request) *web.Response {
	return web.JSON(map[string]string{
		"laravel": laravel.Version,
	})
}
