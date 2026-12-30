package models

type Service struct {
	ID               int64   `db:"id"`
	UserID           string  `db:"userId"`
	Title            string  `db:"title"`
	Slug             string  `db:"slug"`
	Icon             *string `db:"icon"`
	ImageID          *int64  `db:"image_id"`
	ShortDescription *string `db:"short_description"`
	Description      *string `db:"description"`
	Price            *string `db:"price"`
	Duration         *string `db:"duration"`
	IsFeatured       bool    `db:"is_featured"`
	IsActive         bool    `db:"is_active"`
	SortOrder        uint    `db:"sort_order"`
}
