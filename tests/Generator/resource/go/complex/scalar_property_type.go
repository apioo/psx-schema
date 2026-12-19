
import (
	"encoding/json"
	"fmt"
)

// Base scalar property type
// ScalarPropertyTypeVariant is implemented by BooleanPropertyType, IntegerPropertyType, NumberPropertyType, StringPropertyType
type ScalarPropertyTypeVariant interface {
	isScalarPropertyType()
}

func (BooleanPropertyType) isScalarPropertyType() {}
func (IntegerPropertyType) isScalarPropertyType() {}
func (NumberPropertyType) isScalarPropertyType() {}
func (StringPropertyType) isScalarPropertyType() {}

// ScalarPropertyType is a discriminated union, use a type switch on the value to access the variant
type ScalarPropertyType struct {
	Value ScalarPropertyTypeVariant
}

func (u ScalarPropertyType) MarshalJSON() ([]byte, error) {
	return json.Marshal(u.Value)
}

func (u *ScalarPropertyType) UnmarshalJSON(data []byte) error {
	var head struct {
		Discriminator string `json:"type"`
	}
	if err := json.Unmarshal(data, &head); err != nil {
		return err
	}

	switch head.Discriminator {
	case "boolean":
		var value BooleanPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "integer":
		var value IntegerPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "number":
		var value NumberPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "string":
		var value StringPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	}

	return fmt.Errorf("unknown type of ScalarPropertyType: %q", head.Discriminator)
}

