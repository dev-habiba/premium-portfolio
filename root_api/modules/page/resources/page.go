package page

type Page struct {
	ID              int64         `json:"id"`
	Title           string        `json:"title"`
	Slug            string        `json:"slug"`
	Template        *string       `json:"template"`
	Content         *string       `json:"content"`
	MetaTitle       *string       `json:"meta_title"`
	MetaDescription *string       `json:"meta_description"`
	PublishedAt     *string       `json:"published_at"`
	SortOrder       uint          `json:"sort_order"`
	Sections        []PageSection `json:"sections"`
}
