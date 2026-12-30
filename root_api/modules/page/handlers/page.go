package handlers

import (
	"app/services"

	"go.laravel.com/web"
)

// Index handles published pages and page details.
func Index(r *web.Request) *web.Response {
	ctx := r.Context()
	service := services.From(ctx)
	slug := r.URL.Query().Get("slug")

	if slug != "" {
		page, err := service.Page.GetPageBySlug(
			ctx,
			service.PortfolioUserID,
			slug,
		)

		if err != nil {
			response := web.JSON(map[string]string{
				"message": "Failed to retrieve page.",
			})
			response.Status = 500
			return response
		}

		if page == nil {
			response := web.JSON(map[string]string{
				"message": "Page not found.",
			})
			response.Status = 404
			return response
		}

		return web.JSON(map[string]any{
			"data": page,
		})
	}

	pages, err := service.Page.GetPublishedPages(
		ctx,
		service.PortfolioUserID,
	)

	if err != nil {
		response := web.JSON(map[string]string{
			"message": "Failed to retrieve pages.",
		})
		response.Status = 500
		return response
	}

	return web.JSON(map[string]any{
		"data": pages,
	})
}
