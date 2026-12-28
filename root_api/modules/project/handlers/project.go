package project

import (
	appServices "app/services"

	"go.laravel.com/web"
)

func Index(r *web.Request) *web.Response {
	app := appServices.From(r)

	query := r.URL.Query()

	// 1. Project Categories
	if query.Get("resource") == "categories" {
		categories, err := app.Project.GetProjectCategories(
			r,
			app.PortfolioUserID,
		)

		if err != nil {
			return &web.Response{
				Status: 500,
				Body: web.JSON(map[string]string{
					"message": "Unable to load project categories.",
				}).Body,
			}
		}

		return web.JSON(map[string]any{
			"data": categories,
		})
	}

	// 2. Project Details
	if slug := query.Get("slug"); slug != "" {
		project, err := app.Project.GetProjectBySlug(
			r,
			app.PortfolioUserID,
			slug,
		)

		if err != nil {
			return &web.Response{
				Status: 500,
				Body: web.JSON(map[string]string{
					"message": "Unable to load project.",
				}).Body,
			}
		}

		if project == nil {
			return &web.Response{
				Status: 404,
				Body: web.JSON(map[string]string{
					"message": "Project not found.",
				}).Body,
			}
		}

		return web.JSON(map[string]any{
			"data": project,
		})
	}

	// 3. Featured Projects
	if query.Get("filter") == "featured" {
		projects, err := app.Project.GetFeaturedProjects(
			r,
			app.PortfolioUserID,
		)

		if err != nil {
			return &web.Response{
				Status: 500,
				Body: web.JSON(map[string]string{
					"message": "Unable to load featured projects.",
				}).Body,
			}
		}

		return web.JSON(map[string]any{
			"data": projects,
		})
	}

	// 4. All Published Projects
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
