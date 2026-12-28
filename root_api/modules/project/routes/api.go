package routes

import (
	"go.laravel.com/config"
	"go.laravel.com/routing"

	projectHandler "app/modules/project/handlers"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/projects", projectHandler.Index)
}
