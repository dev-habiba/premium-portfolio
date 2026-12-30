package page

import "encoding/json"

type PageSection struct {
	ID         int64           `json:"id"`
	SectionKey string          `json:"section_key"`
	Title      *string         `json:"title"`
	Content    json.RawMessage `json:"content"`
	Settings   json.RawMessage `json:"settings"`
	SortOrder  uint            `json:"sort_order"`
}
