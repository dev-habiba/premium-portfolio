package skill

type Skill struct {
	ID          int64   `json:"id"`
	Name        string  `json:"name"`
	Slug        string  `json:"slug"`
	Category    *string `json:"category"`
	Icon        *string `json:"icon"`
	Proficiency *uint8  `json:"proficiency"`
	SortOrder   uint    `json:"sort_order"`
	IsFeatured  bool    `json:"is_featured"`
}
