package service

import (
	appServices "app/services"

	"go.laravel.com/web"
)

func Index(r *web.Request) *web.Response {
	app := appServices.From(r)

	slug := r.URL.Query().Get("slug")

	if slug != "" {
		service, err := app.Service.GetServiceBySlug(r, app.PortfolioUserID, slug)

		if err != nil {
			return &web.Response{
				Status: 500,
				Body: web.JSON(map[string]string{
					"message": "Unable to load service.",
				}).Body,
			}
		}

		if service == nil {
			return &web.Response{
				Status: 404,
				Body: web.JSON(map[string]string{
					"message": "Service not found.",
				}).Body,
			}
		}

		return web.JSON(map[string]any{
			"data": service,
		})
	}

	services, err := app.Service.GetActiveServices(r, app.PortfolioUserID)

	if err != nil {
		return &web.Response{
			Status: 500,
			Body: web.JSON(map[string]string{
				"message": "Unable to load services.",
			}).Body,
		}
	}

	return web.JSON(map[string]any{
		"data": services,
	})
}
