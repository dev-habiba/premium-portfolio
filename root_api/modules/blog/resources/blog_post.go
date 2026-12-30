package blog

type BlogPost struct {
	ID              int64         `json:"id"`
	Title           string        `json:"title"`
	Slug            string        `json:"slug"`
	Excerpt         *string       `json:"excerpt"`
	Content         string        `json:"content"`
	MetaTitle       *string       `json:"meta_title"`
	MetaDescription *string       `json:"meta_description"`
	IsFeatured      bool          `json:"is_featured"`
	PublishedAt     *string       `json:"published_at"`
	SortOrder       uint          `json:"sort_order"`
	Category        *BlogCategory `json:"category"`
	Tags            []Tag         `json:"tags"`
}
