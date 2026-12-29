package services

import (
	"context"

	"app/modules/setting/models"
	settingResource "app/modules/setting/resources"

	"go.laravel.com/db"
)

type SettingService struct{}

func (s *SettingService) GetPublicSettings(
	ctx context.Context,
	userID string,
) ([]settingResource.Setting, error) {

	settings, err := db.Table("settings").
		Where("userId", "=", userID).
		Where("is_public", "=", true).
		OrderBy("group_name").
		Get[models.Setting](ctx)

	if err != nil {
		return nil, err
	}

	response := make([]settingResource.Setting, 0, len(settings))

	for _, item := range settings {
		response = append(response, settingResource.Setting{
			GroupName:   item.GroupName,
			Key:         item.SettingKey,
			Value:       item.SettingValue,
			Type:        item.Type,
			Label:       item.Label,
			Description: item.Description,
		})
	}

	return response, nil
}
