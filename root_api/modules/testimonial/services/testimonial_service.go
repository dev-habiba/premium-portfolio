package services

import (
	"context"

	"app/modules/testimonial/models"
	testimonialResource "app/modules/testimonial/resources"

	"go.laravel.com/db"
)

type TestimonialService struct{}

func (s *TestimonialService) GetActiveTestimonials(ctx context.Context, userID string) ([]testimonialResource.Testimonial, error) {
	testimonials, err := db.Table("testimonials").
		Where("userId", "=", userID).
		Where("is_active", "=", true).
		OrderBy("sort_order").
		Get[models.Testimonial](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]testimonialResource.Testimonial, 0, len(testimonials))

	for _, item := range testimonials {
		response = append(response, testimonialResource.Testimonial{
			ID:             item.ID,
			ClientName:     item.ClientName,
			ClientPosition: item.ClientPosition,
			CompanyName:    item.CompanyName,
			ClientImageID:  item.ClientImageID,
			Content:        item.Content,
			Rating:         item.Rating,
			IsFeatured:     item.IsFeatured,
			SortOrder:      item.SortOrder,
		})
	}

	return response, nil
}

func (s *TestimonialService) GetFeaturedTestimonials(ctx context.Context, userID string) ([]testimonialResource.Testimonial, error) {
	testimonials, err := db.Table("testimonials").
		Where("userId", "=", userID).
		Where("is_active", "=", true).
		Where("is_featured", "=", true).
		OrderBy("sort_order").
		Get[models.Testimonial](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]testimonialResource.Testimonial, 0, len(testimonials))

	for _, item := range testimonials {
		response = append(response, testimonialResource.Testimonial{
			ID:             item.ID,
			ClientName:     item.ClientName,
			ClientPosition: item.ClientPosition,
			CompanyName:    item.CompanyName,
			ClientImageID:  item.ClientImageID,
			Content:        item.Content,
			Rating:         item.Rating,
			IsFeatured:     item.IsFeatured,
			SortOrder:      item.SortOrder,
		})
	}

	return response, nil
}
