package models

type Testimonial struct {
	ID             int64   `db:"id"`
	UserID         string  `db:"userId"`
	ClientName     string  `db:"client_name"`
	ClientPosition *string `db:"client_position"`
	CompanyName    *string `db:"company_name"`
	ClientImageID  *int64  `db:"client_image_id"`
	Content        string  `db:"content"`
	Rating         *uint8  `db:"rating"`
	IsFeatured     bool    `db:"is_featured"`
	IsActive       bool    `db:"is_active"`
	SortOrder      uint    `db:"sort_order"`
}
