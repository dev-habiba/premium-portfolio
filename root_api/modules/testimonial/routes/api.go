package routes

import (
	"go.laravel.com/config"
	"go.laravel.com/routing"

	testimonialHandler "app/modules/testimonial/handlers"
)

func API(route *routing.Router, cfg *config.Config) {
	route.Get("/testimonials", testimonialHandler.Index)
}
