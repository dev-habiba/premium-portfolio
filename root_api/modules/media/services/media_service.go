package services

import (
	"context"

	"app/modules/media/models"
	mediaResource "app/modules/media/resources"

	"go.laravel.com/db"
)

type MediaService struct{}

func (s *MediaService) GetPublicMedia(ctx context.Context, userID string) ([]mediaResource.Media, error) {
	mediaItems, err := db.Table("media").
		Where("userId", "=", userID).
		Where("is_public", "=", true).
		OrderBy("id").
		Get[models.Media](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]mediaResource.Media, 0, len(mediaItems))

	for _, item := range mediaItems {
		response = append(response, mediaResource.Media{
			ID:           item.ID,
			CategoryID:   item.CategoryID,
			OriginalName: item.OriginalName,
			FileName:     item.FileName,
			Disk:         item.Disk,
			FilePath:     item.FilePath,
			MimeType:     item.MimeType,
			Extension:    item.Extension,
			FileSize:     item.FileSize,
			AltText:      item.AltText,
			Caption:      item.Caption,
		})
	}

	return response, nil
}

func (s *MediaService) GetPublicMediaByID(ctx context.Context, userID string, id int64) (*mediaResource.Media, error) {
	mediaItems, err := db.Table("media").
		Where("userId", "=", userID).
		Where("id", "=", id).
		Where("is_public", "=", true).
		Limit(1).
		Get[models.Media](ctx)

	if err != nil {
		return nil, err
	}

	if len(mediaItems) == 0 {
		return nil, nil
	}

	item := mediaItems[0]

	response := &mediaResource.Media{
		ID:           item.ID,
		CategoryID:   item.CategoryID,
		OriginalName: item.OriginalName,
		FileName:     item.FileName,
		Disk:         item.Disk,
		FilePath:     item.FilePath,
		MimeType:     item.MimeType,
		Extension:    item.Extension,
		FileSize:     item.FileSize,
		AltText:      item.AltText,
		Caption:      item.Caption,
	}

	return response, nil
}
