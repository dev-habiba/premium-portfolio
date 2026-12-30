package media

type Media struct {
	ID           int64   `json:"id"`
	CategoryID   *int64  `json:"category_id"`
	OriginalName string  `json:"original_name"`
	FileName     string  `json:"file_name"`
	Disk         string  `json:"disk"`
	FilePath     string  `json:"file_path"`
	MimeType     string  `json:"mime_type"`
	Extension    string  `json:"extension"`
	FileSize     uint64  `json:"file_size"`
	AltText      *string `json:"alt_text"`
	Caption      *string `json:"caption"`
}
