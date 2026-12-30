package routes

import (
	laravel "go.laravel.com"
	"go.laravel.com/config"
	"go.laravel.com/routing"
	"go.laravel.com/web"

	achievementModuleRoutes "app/modules/achievement/routes"
	blogModuleRoutes "app/modules/blog/routes"
	educationModuleRoutes "app/modules/education/routes"
	experienceModuleRoutes "app/modules/experience/routes"
	mediaModuleRoutes "app/modules/media/routes"
	menuModuleRoutes "app/modules/menu/routes"
	pageModuleRoutes "app/modules/page/routes"
	projectModuleRoutes "app/modules/project/routes"
	serviceModuleRoutes "app/modules/service/routes"
	settingModuleRoutes "app/modules/setting/routes"
	skillModuleRoutes "app/modules/skill/routes"
	testimonialModuleRoutes "app/modules/testimonial/routes"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/version", version)

	menuModuleRoutes.API(route, cfg)
	mediaModuleRoutes.API(route, cfg)
	pageModuleRoutes.API(route, cfg)
	blogModuleRoutes.API(route, cfg)
	projectModuleRoutes.API(route, cfg)
	serviceModuleRoutes.API(route, cfg)
	settingModuleRoutes.API(route, cfg)
	skillModuleRoutes.API(route, cfg)
	experienceModuleRoutes.API(route, cfg)
	educationModuleRoutes.API(route, cfg)
	testimonialModuleRoutes.API(route, cfg)
	achievementModuleRoutes.API(route, cfg)
}

func version(*web.Request) *web.Response {
	return web.JSON(map[string]string{
		"laravel": laravel.Version,
	})
}
