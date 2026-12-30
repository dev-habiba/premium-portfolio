package media

import (
	"strconv"

	appServices "app/services"

	"go.laravel.com/web"
)

func Index(r *web.Request) *web.Response {
	app := appServices.From(r)

	id := r.URL.Query().Get("id")

	// Single Media Details
	if id != "" {
		mediaID, err := strconv.ParseInt(id, 10, 64)

		if err != nil || mediaID <= 0 {
			response := web.JSON(map[string]any{
				"message": "Invalid media ID.",
			})
			response.Status = 400
			return response
		}

		item, err := app.Media.GetPublicMediaByID(
			r,
			app.PortfolioUserID,
			mediaID,
		)

		if err != nil {
			response := web.JSON(map[string]any{
				"message": "Unable to load media.",
			})
			response.Status = 500
			return response
		}

		if item == nil {
			response := web.JSON(map[string]any{
				"message": "Media not found.",
			})
			response.Status = 404
			return response
		}

		return web.JSON(map[string]any{
			"data": item,
		})
	}

	// All Public Media
	items, err := app.Media.GetPublicMedia(
		r,
		app.PortfolioUserID,
	)

	if err != nil {
		response := web.JSON(map[string]any{
			"message": "Unable to load media.",
		})
		response.Status = 500
		return response
	}

	return web.JSON(map[string]any{
		"data": items,
	})
}
