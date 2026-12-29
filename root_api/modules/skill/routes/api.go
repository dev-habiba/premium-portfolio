package routes

import (
	skillHandler "app/modules/skill/handlers"

	"go.laravel.com/config"
	"go.laravel.com/routing"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/skills", skillHandler.Index)
}
