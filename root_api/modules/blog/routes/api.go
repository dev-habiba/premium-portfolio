package routes

import (
	blogHandlers "app/modules/blog/handlers"

	"go.laravel.com/config"
	"go.laravel.com/routing"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/blogs", blogHandlers.Index)
}
