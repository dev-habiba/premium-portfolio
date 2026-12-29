package routes

import (
	settingHandler "app/modules/setting/handlers"

	"go.laravel.com/config"
	"go.laravel.com/routing"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/settings", settingHandler.Index)
}
