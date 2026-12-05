
// Represents a generic value which can be replaced with a concrete type
type GenericPropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
    Type *string `json:"type,omitempty"`
    Name *string `json:"name,omitempty"`
}

