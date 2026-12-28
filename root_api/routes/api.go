package routes

import (
	laravel "go.laravel.com"
	"go.laravel.com/config"
	"go.laravel.com/routing"
	"go.laravel.com/web"

	projectModuleRoutes "app/modules/project/routes"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/version", version)

	projectModuleRoutes.API(route, cfg)
}

func version(*web.Request) *web.Response {
	return web.JSON(map[string]string{
		"laravel": laravel.Version,
	})
}
