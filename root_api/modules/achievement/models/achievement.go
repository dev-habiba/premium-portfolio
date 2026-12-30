package models

import "time"

type Achievement struct {
	ID              int64      `db:"id"`
	UserID          string     `db:"userId"`
	Title           string     `db:"title"`
	Issuer          *string    `db:"issuer"`
	Description     *string    `db:"description"`
	AchievementDate *time.Time `db:"achievement_date"`
	CredentialURL   *string    `db:"credential_url"`
	MediaID         *int64     `db:"media_id"`
	SortOrder       uint       `db:"sort_order"`
	IsActive        bool       `db:"is_active"`
}
