
import (
	"encoding/json"
)

// Represents a generic value which can be replaced with a concrete type
type GenericPropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
    Name *string `json:"name,omitempty"`
}

func (v GenericPropertyType) MarshalJSON() ([]byte, error) {
	type alias GenericPropertyType
	return json.Marshal(struct {
		Discriminator string `json:"type"`
		alias
	}{"generic", alias(v)})
}

