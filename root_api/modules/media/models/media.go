package models

type Media struct {
	ID           int64   `db:"id"`
	UserID       string  `db:"userId"`
	CategoryID   *int64  `db:"category_id"`
	OriginalName string  `db:"original_name"`
	FileName     string  `db:"file_name"`
	Disk         string  `db:"disk"`
	FilePath     string  `db:"file_path"`
	MimeType     string  `db:"mime_type"`
	Extension    string  `db:"extension"`
	FileSize     uint64  `db:"file_size"`
	AltText      *string `db:"alt_text"`
	Caption      *string `db:"caption"`
	IsPublic     bool    `db:"is_public"`
}
