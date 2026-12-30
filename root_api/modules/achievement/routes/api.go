package routes

import (
	"go.laravel.com/config"
	"go.laravel.com/routing"

	achievementHandler "app/modules/achievement/handlers"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/achievements", achievementHandler.Index)
}
