
import (
	"encoding/json"
)

// Represents a float value
type NumberPropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
}

func (v NumberPropertyType) MarshalJSON() ([]byte, error) {
	type alias NumberPropertyType
	return json.Marshal(struct {
		Discriminator string `json:"type"`
		alias
	}{"number", alias(v)})
}

