package routes

import (
	menuHandler "app/modules/menu/handlers"

	"go.laravel.com/config"
	"go.laravel.com/routing"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/menus", menuHandler.Index)
}
