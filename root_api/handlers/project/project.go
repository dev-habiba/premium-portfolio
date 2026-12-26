package project

import (
	"app/services"

	"go.laravel.com/web"
)

func Index(r *web.Request) *web.Response {
	app := services.From(r)

	projects, err := app.Project.GetPublishedProjects(
		r,
		app.PortfolioUserID,
	)

	if err != nil {
		return &web.Response{
			Status: 500,
			Body: web.JSON(map[string]string{
				"message": "Unable to load projects.",
			}).Body,
		}
	}

	return web.JSON(map[string]any{
		"data": projects,
	})
}