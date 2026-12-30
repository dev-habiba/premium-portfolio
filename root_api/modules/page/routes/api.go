package routes

import (
	pageHandlers "app/modules/page/handlers"

	"go.laravel.com/config"
	"go.laravel.com/routing"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/pages", pageHandlers.Index)
}
