package app

import "github.com/apioo/my/import"

type MyMap struct {
    MatricleNumber *string `json:"matricleNumber,omitempty"`
    FirstName *string `json:"firstName,omitempty"`
    Parent *HumanType `json:"parent,omitempty"`
}

