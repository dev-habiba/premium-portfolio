package testimonial

import (
	appServices "app/services"

	"go.laravel.com/web"
)

func Index(r *web.Request) *web.Response {
	app := appServices.From(r)

	filter := r.URL.Query().Get("filter")

	var testimonials any
	var err error

	if filter == "featured" {
		testimonials, err = app.Testimonial.GetFeaturedTestimonials(r, app.PortfolioUserID)
	} else {
		testimonials, err = app.Testimonial.GetActiveTestimonials(r, app.PortfolioUserID)
	}

	if err != nil {
		return &web.Response{
			Status: 500,
			Body: web.JSON(map[string]string{
				"message": "Unable to load testimonials.",
			}).Body,
		}
	}

	return web.JSON(map[string]any{
		"data": testimonials,
	})
}
