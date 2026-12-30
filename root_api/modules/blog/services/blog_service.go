package services

import (
	"context"
	"time"

	"app/modules/blog/models"
	blogResource "app/modules/blog/resources"

	"go.laravel.com/db"
)

type BlogService struct{}

// GetPublishedPosts returns all published blog posts.
func (s *BlogService) GetPublishedPosts(
	ctx context.Context,
	userID string,
) ([]blogResource.BlogPost, error) {
	posts, err := db.Table("blog_posts").
		Where("userId", "=", userID).
		Where("status", "=", "published").
		OrderBy("sort_order").
		Get[models.BlogPost](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]blogResource.BlogPost, 0, len(posts))

	for _, post := range posts {
		item, err := s.toResource(ctx, post, userID)
		if err != nil {
			return nil, err
		}

		response = append(response, item)
	}

	return response, nil
}

// GetPostBySlug returns a single published blog post.
func (s *BlogService) GetPostBySlug(
	ctx context.Context,
	userID string,
	slug string,
) (*blogResource.BlogPost, error) {
	posts, err := db.Table("blog_posts").
		Where("userId", "=", userID).
		Where("status", "=", "published").
		Where("slug", "=", slug).
		Limit(1).
		Get[models.BlogPost](ctx)

	if err != nil {
		return nil, err
	}

	if len(posts) == 0 {
		return nil, nil
	}

	response, err := s.toResource(ctx, posts[0], userID)
	if err != nil {
		return nil, err
	}

	return &response, nil
}

// Convert a blog post into its API resource.
func (s *BlogService) toResource(
	ctx context.Context,
	post models.BlogPost,
	userID string,
) (blogResource.BlogPost, error) {
	var publishedAt *string

	if post.PublishedAt != nil {
		formattedDate := post.PublishedAt.Format(time.RFC3339)
		publishedAt = &formattedDate
	}

	response := blogResource.BlogPost{
		ID:              post.ID,
		Title:           post.Title,
		Slug:            post.Slug,
		Excerpt:         post.Excerpt,
		Content:         post.Content,
		MetaTitle:       post.MetaTitle,
		MetaDescription: post.MetaDescription,
		IsFeatured:      post.IsFeatured,
		PublishedAt:     publishedAt,
		SortOrder:       post.SortOrder,
		Tags:            make([]blogResource.Tag, 0),
	}

	// Load category.
	if post.CategoryID != nil {
		categories, err := db.Table("blog_categories").
			Where("id", "=", *post.CategoryID).
			Where("userId", "=", userID).
			Where("is_active", "=", true).
			Limit(1).
			Get[models.BlogCategory](ctx)

		if err != nil {
			return response, err
		}

		if len(categories) > 0 {
			category := categories[0]

			response.Category = &blogResource.BlogCategory{
				ID:          category.ID,
				Name:        category.Name,
				Slug:        category.Slug,
				Description: category.Description,
				SortOrder:   category.SortOrder,
			}
		}
	}

	// Load tags.
	tags, err := db.Table("post_tags").
		Join("tags", "post_tags.tag_id", "=", "tags.id").
		Select(
			"tags.id",
			"tags.name",
			"tags.slug",
		).
		Where("post_tags.userId", "=", userID).
		Where("post_tags.post_id", "=", post.ID).
		Where("tags.userId", "=", userID).
		Get[models.Tag](ctx)

	if err != nil {
		return response, err
	}

	for _, tag := range tags {
		response.Tags = append(response.Tags, blogResource.Tag{
			ID:   tag.ID,
			Name: tag.Name,
			Slug: tag.Slug,
		})
	}

	return response, nil
}
