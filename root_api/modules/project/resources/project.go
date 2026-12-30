package project

type Project struct {
	ID               int64            `json:"id"`
	Title            string           `json:"title"`
	Slug             string           `json:"slug"`
	ShortDescription *string          `json:"short_description"`
	Description      *string          `json:"description"`
	ProjectURL       *string          `json:"project_url"`
	GithubURL        *string          `json:"github_url"`
	ClientName       *string          `json:"client_name"`
	ProjectDate      *string          `json:"project_date"`
	IsFeatured       bool             `json:"is_featured"`
	SortOrder        int              `json:"sort_order"`
	Category         *ProjectCategory `json:"category"`
	Thumbnail        *Media           `json:"thumbnail"`
	Skills           []ProjectSkill   `json:"skills"`
	Images           []ProjectImage   `json:"images"`
}

type Media struct {
	ID           int64   `json:"id"`
	OriginalName string  `json:"original_name"`
	FileName     string  `json:"file_name"`
	Disk         string  `json:"disk"`
	FilePath     string  `json:"file_path"`
	MimeType     *string `json:"mime_type"`
	Extension    *string `json:"extension"`
	FileSize     int64   `json:"file_size"`
	AltText      *string `json:"alt_text"`
	Caption      *string `json:"caption"`
}

type ProjectImage struct {
	ID        int64   `json:"id"`
	MediaID   int64   `json:"media_id"`
	Caption   *string `json:"caption"`
	SortOrder int     `json:"sort_order"`
	Media     *Media  `json:"media"`
}
