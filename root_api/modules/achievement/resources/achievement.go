package achievement

import "time"

type Achievement struct {
	ID              int64      `json:"id"`
	Title           string     `json:"title"`
	Issuer          *string    `json:"issuer"`
	Description     *string    `json:"description"`
	AchievementDate *time.Time `json:"achievement_date"`
	CredentialURL   *string    `json:"credential_url"`
	MediaID         *int64     `json:"media_id"`
	SortOrder       uint       `json:"sort_order"`
}
