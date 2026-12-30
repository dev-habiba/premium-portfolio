package routes

import (
	mediaHandler "app/modules/media/handlers"

	"go.laravel.com/config"
	"go.laravel.com/routing"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/media", mediaHandler.Index)
}
