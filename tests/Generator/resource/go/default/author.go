
// An simple author element with some description
type Author struct {
    Title string `json:"title"`
    Email *string `json:"email,omitempty"`
    Categories []string `json:"categories,omitempty"`
    Locations []Location `json:"locations,omitempty"`
    Origin *Location `json:"origin,omitempty"`
}

