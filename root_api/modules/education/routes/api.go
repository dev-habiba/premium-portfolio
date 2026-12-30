package routes

import (
	educationHandler "app/modules/education/handlers"

	"go.laravel.com/config"
	"go.laravel.com/routing"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/educations", educationHandler.Index)
}
