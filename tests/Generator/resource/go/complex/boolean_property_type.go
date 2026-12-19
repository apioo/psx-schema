
import (
	"encoding/json"
)

// Represents a boolean value
type BooleanPropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
}

func (v BooleanPropertyType) MarshalJSON() ([]byte, error) {
	type alias BooleanPropertyType
	return json.Marshal(struct {
		Discriminator string `json:"type"`
		alias
	}{"boolean", alias(v)})
}

