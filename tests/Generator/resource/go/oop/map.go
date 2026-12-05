type Map[P any, T any] struct {
    TotalResults *int `json:"totalResults,omitempty"`
    Parent P `json:"parent,omitempty"`
    Entries []T `json:"entries,omitempty"`
}

