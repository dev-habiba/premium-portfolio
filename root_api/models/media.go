
package models

import "time"

type Media struct {
	ID           int64     `db:"id" json:"id"`
	UserID       string    `db:"userId" json:"-"`
	CategoryID   *int64    `db:"category_id" json:"category_id"`
	OriginalName string    `db:"original_name" json:"original_name"`
	FileName     string    `db:"file_name" json:"file_name"`
	Disk         string    `db:"disk" json:"disk"`
	FilePath     string    `db:"file_path" json:"file_path"`
	MimeType     *string   `db:"mime_type" json:"mime_type"`
	Extension    *string   `db:"extension" json:"extension"`
	FileSize     int64     `db:"file_size" json:"file_size"`
	AltText      *string   `db:"alt_text" json:"alt_text"`
	Caption      *string   `db:"caption" json:"caption"`
	IsPublic     bool      `db:"is_public" json:"is_public"`
	CreatedAt    time.Time `db:"created_at" json:"created_at"`
	UpdatedAt    time.Time `db:"updated_at" json:"updated_at"`
}
