package services

import (
	"context"

	"app/modules/service/models"
	serviceResource "app/modules/service/resources"

	"go.laravel.com/db"
)

type ServiceService struct{}

func (s *ServiceService) GetActiveServices(ctx context.Context, userID string) ([]serviceResource.Service, error) {
	services, err := db.Table("services").
		Where("userId", "=", userID).
		Where("is_active", "=", true).
		OrderBy("sort_order").
		Get[models.Service](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]serviceResource.Service, 0, len(services))

	for _, item := range services {
		response = append(response, serviceResource.Service{
			ID:               item.ID,
			Title:            item.Title,
			Slug:             item.Slug,
			Icon:             item.Icon,
			ImageID:          item.ImageID,
			ShortDescription: item.ShortDescription,
			Description:      item.Description,
			Price:            item.Price,
			Duration:         item.Duration,
			IsFeatured:       item.IsFeatured,
			SortOrder:        item.SortOrder,
		})
	}

	return response, nil
}

func (s *ServiceService) GetServiceBySlug(ctx context.Context, userID string, slug string) (*serviceResource.Service, error) {
	services, err := db.Table("services").
		Where("userId", "=", userID).
		Where("slug", "=", slug).
		Where("is_active", "=", true).
		Limit(1).
		Get[models.Service](ctx)

	if err != nil {
		return nil, err
	}

	if len(services) == 0 {
		return nil, nil
	}

	item := services[0]

	response := &serviceResource.Service{
		ID:               item.ID,
		Title:            item.Title,
		Slug:             item.Slug,
		Icon:             item.Icon,
		ImageID:          item.ImageID,
		ShortDescription: item.ShortDescription,
		Description:      item.Description,
		Price:            item.Price,
		Duration:         item.Duration,
		IsFeatured:       item.IsFeatured,
		SortOrder:        item.SortOrder,
	}

	return response, nil
}
