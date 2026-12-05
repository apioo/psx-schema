
// Represents a reference to a definition type
type ReferencePropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
    Type *string `json:"type,omitempty"`
    Target *string `json:"target,omitempty"`
    Template map[string]string `json:"template,omitempty"`
}

