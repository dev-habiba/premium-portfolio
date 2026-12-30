package services

import (
	"context"
	"encoding/json"
	"time"

	"app/modules/page/models"
	pageResource "app/modules/page/resources"

	"go.laravel.com/db"
)

type PageService struct{}

// GetPublishedPages returns all published pages.
func (s *PageService) GetPublishedPages(
	ctx context.Context,
	userID string,
) ([]pageResource.Page, error) {
	pages, err := db.Table("pages").
		Where("userId", "=", userID).
		Where("status", "=", "published").
		OrderBy("sort_order").
		Get[models.Page](ctx)

	if err != nil {
		return nil, err
	}

	return s.toResources(pages), nil
}

// GetPageBySlug returns a single published page with active sections.
func (s *PageService) GetPageBySlug(
	ctx context.Context,
	userID string,
	slug string,
) (*pageResource.Page, error) {
	pages, err := db.Table("pages").
		Where("userId", "=", userID).
		Where("status", "=", "published").
		Where("slug", "=", slug).
		Limit(1).
		Get[models.Page](ctx)

	if err != nil {
		return nil, err
	}

	if len(pages) == 0 {
		return nil, nil
	}

	response := s.toResources(pages)
	page := &response[0]

	sections, err := db.Table("page_sections").
		Where("userId", "=", userID).
		Where("page_id", "=", pages[0].ID).
		Where("is_active", "=", true).
		OrderBy("sort_order").
		Get[models.PageSection](ctx)

	if err != nil {
		return nil, err
	}

	page.Sections = make([]pageResource.PageSection, 0, len(sections))

	for _, item := range sections {
		var content json.RawMessage
		var settings json.RawMessage

		if item.Content != nil {
			content = json.RawMessage(*item.Content)
		}

		if item.Settings != nil {
			settings = json.RawMessage(*item.Settings)
		}

		page.Sections = append(page.Sections, pageResource.PageSection{
			ID:         item.ID,
			SectionKey: item.SectionKey,
			Title:      item.Title,
			Content:    content,
			Settings:   settings,
			SortOrder:  item.SortOrder,
		})
	}

	return page, nil
}

// Convert database models into API resources.
func (s *PageService) toResources(
	pages []models.Page,
) []pageResource.Page {
	response := make([]pageResource.Page, 0, len(pages))

	for _, item := range pages {
		var publishedAt *string

		if item.PublishedAt != nil {
			formattedDate := item.PublishedAt.Format(time.RFC3339)
			publishedAt = &formattedDate
		}

		response = append(response, pageResource.Page{
			ID:              item.ID,
			Title:           item.Title,
			Slug:            item.Slug,
			Template:        item.Template,
			Content:         item.Content,
			MetaTitle:       item.MetaTitle,
			MetaDescription: item.MetaDescription,
			PublishedAt:     publishedAt,
			SortOrder:       item.SortOrder,
		})
	}

	return response
}
