package routes

import (
	serviceHandler "app/modules/service/handlers"

	"go.laravel.com/config"
	"go.laravel.com/routing"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/services", serviceHandler.Index)
}
