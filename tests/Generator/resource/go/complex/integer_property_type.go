
import (
	"encoding/json"
)

// Represents an integer value
type IntegerPropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
}

func (v IntegerPropertyType) MarshalJSON() ([]byte, error) {
	type alias IntegerPropertyType
	return json.Marshal(struct {
		Discriminator string `json:"type"`
		alias
	}{"integer", alias(v)})
}

