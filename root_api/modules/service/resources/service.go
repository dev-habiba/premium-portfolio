package service

type Service struct {
	ID               int64   `json:"id"`
	Title            string  `json:"title"`
	Slug             string  `json:"slug"`
	Icon             *string `json:"icon"`
	ImageID          *int64  `json:"image_id"`
	ShortDescription *string `json:"short_description"`
	Description      *string `json:"description"`
	Price            *string `json:"price"`
	Duration         *string `json:"duration"`
	IsFeatured       bool    `json:"is_featured"`
	SortOrder        uint    `json:"sort_order"`
}
