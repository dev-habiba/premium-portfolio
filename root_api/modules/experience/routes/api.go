package routes

import (
	experienceHandler "app/modules/experience/handlers"

	"go.laravel.com/config"
	"go.laravel.com/routing"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/experiences", experienceHandler.Index)
}
