
import (
	"encoding/json"
	"fmt"
)

// Base property type
// PropertyTypeVariant is implemented by AnyPropertyType, ArrayPropertyType, BooleanPropertyType, GenericPropertyType, IntegerPropertyType, MapPropertyType, NumberPropertyType, ReferencePropertyType, StringPropertyType
type PropertyTypeVariant interface {
	isPropertyType()
}

func (AnyPropertyType) isPropertyType() {}
func (ArrayPropertyType) isPropertyType() {}
func (BooleanPropertyType) isPropertyType() {}
func (GenericPropertyType) isPropertyType() {}
func (IntegerPropertyType) isPropertyType() {}
func (MapPropertyType) isPropertyType() {}
func (NumberPropertyType) isPropertyType() {}
func (ReferencePropertyType) isPropertyType() {}
func (StringPropertyType) isPropertyType() {}

// PropertyType is a discriminated union, use a type switch on the value to access the variant
type PropertyType struct {
	Value PropertyTypeVariant
}

func (u PropertyType) MarshalJSON() ([]byte, error) {
	return json.Marshal(u.Value)
}

func (u *PropertyType) UnmarshalJSON(data []byte) error {
	var head struct {
		Discriminator string `json:"type"`
	}
	if err := json.Unmarshal(data, &head); err != nil {
		return err
	}

	switch head.Discriminator {
	case "any":
		var value AnyPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "array":
		var value ArrayPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "boolean":
		var value BooleanPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "generic":
		var value GenericPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "integer":
		var value IntegerPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "map":
		var value MapPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "number":
		var value NumberPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "reference":
		var value ReferencePropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	case "string":
		var value StringPropertyType
		err := json.Unmarshal(data, &value)
		u.Value = value
		return err
	}

	return fmt.Errorf("unknown type of PropertyType: %q", head.Discriminator)
}

