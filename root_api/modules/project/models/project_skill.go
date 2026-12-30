package models

import "time"

type ProjectSkill struct {
	ID        int64     `db:"id"`
	UserID    string    `db:"userId"`
	ProjectID int64     `db:"project_id"`
	SkillID   int64     `db:"skill_id"`
	CreatedAt time.Time `db:"created_at"`
	UpdatedAt time.Time `db:"updated_at"`
}
