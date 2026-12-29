package models

type Setting struct {
	ID           int64   `db:"id"`
	UserID       string  `db:"userId"`
	GroupName    string  `db:"group_name"`
	SettingKey   string  `db:"setting_key"`
	SettingValue *string `db:"setting_value"`
	Type         string  `db:"type"`
	Label        *string `db:"label"`
	Description  *string `db:"description"`
	IsPublic     bool    `db:"is_public"`
}
