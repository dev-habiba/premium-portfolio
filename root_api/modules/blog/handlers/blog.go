package handlers

import (
	"app/services"

	"go.laravel.com/web"
)

// Index handles published blog posts and post details.
func Index(r *web.Request) *web.Response {
	ctx := r.Context()
	service := services.From(ctx)
	slug := r.URL.Query().Get("slug")

	if slug != "" {
		post, err := service.Blog.GetPostBySlug(
			ctx,
			service.PortfolioUserID,
			slug,
		)

		if err != nil {
			response := web.JSON(map[string]string{
				"message": "Failed to retrieve blog post.",
			})
			response.Status = 500
			return response
		}

		if post == nil {
			response := web.JSON(map[string]string{
				"message": "Blog post not found.",
			})
			response.Status = 404
			return response
		}

		return web.JSON(map[string]any{
			"data": post,
		})
	}

	posts, err := service.Blog.GetPublishedPosts(
		ctx,
		service.PortfolioUserID,
	)

	if err != nil {
		response := web.JSON(map[string]string{
			"message": "Failed to retrieve blog posts.",
		})
		response.Status = 500
		return response
	}

	return web.JSON(map[string]any{
		"data": posts,
	})
}
