
import (
	"encoding/json"
)

// Represents an any value which allows any kind of value
type AnyPropertyType struct {
    Deprecated *bool `json:"deprecated,omitempty"`
    Description *string `json:"description,omitempty"`
    Nullable *bool `json:"nullable,omitempty"`
}

func (v AnyPropertyType) MarshalJSON() ([]byte, error) {
	type alias AnyPropertyType
	return json.Marshal(struct {
		Discriminator string `json:"type"`
		alias
	}{"any", alias(v)})
}

