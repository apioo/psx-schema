
// Represents a string value
type StringPropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
    Type *string `json:"type,omitempty"`
    Default *string `json:"default,omitempty"`
    Format *string `json:"format,omitempty"`
}

