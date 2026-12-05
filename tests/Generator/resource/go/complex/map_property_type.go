
// Represents a map which contains a dynamic set of key value entries of the same type
type MapPropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
    Type *string `json:"type,omitempty"`
    Schema *PropertyType `json:"schema,omitempty"`
}

