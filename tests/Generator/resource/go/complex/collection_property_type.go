
// Base collection property type
type CollectionPropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
    Type *string `json:"type,omitempty"`
    Schema *PropertyType `json:"schema,omitempty"`
}

