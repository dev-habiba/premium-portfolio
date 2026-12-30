package testimonial

type Testimonial struct {
	ID             int64   `json:"id"`
	ClientName     string  `json:"client_name"`
	ClientPosition *string `json:"client_position"`
	CompanyName    *string `json:"company_name"`
	ClientImageID  *int64  `json:"client_image_id"`
	Content        string  `json:"content"`
	Rating         *uint8  `json:"rating"`
	IsFeatured     bool    `json:"is_featured"`
	SortOrder      uint    `json:"sort_order"`
}
