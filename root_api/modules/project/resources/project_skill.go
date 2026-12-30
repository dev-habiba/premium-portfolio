package project

type ProjectSkill struct {
	ID          int64   `json:"id"`
	Name        string  `json:"name"`
	Slug        string  `json:"slug"`
	Category    *string `json:"category"`
	Icon        *string `json:"icon"`
	Proficiency *uint8  `json:"proficiency"`
}
