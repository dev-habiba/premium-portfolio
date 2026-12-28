package project

type Project struct {
	ID               int64   `json:"id"`
	Title            string  `json:"title"`
	Slug             string  `json:"slug"`
	ShortDescription *string `json:"short_description"`
	Description      *string `json:"description"`
	ProjectURL       *string `json:"project_url"`
	GithubURL        *string `json:"github_url"`
	ClientName       *string `json:"client_name"`
	ProjectDate      *string `json:"project_date"`
	IsFeatured       bool    `json:"is_featured"`
	SortOrder        int     `json:"sort_order"`
}
