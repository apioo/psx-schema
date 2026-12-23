
import com.fasterxml.jackson.annotation.*

/**
 * Base property type
 */
@JsonTypeInfo(use = JsonTypeInfo.Id.NAME, property = "type")
@JsonSubTypes(
    JsonSubTypes.Type(value = AnyPropertyType::class, name = "any"),
    JsonSubTypes.Type(value = ArrayPropertyType::class, name = "array"),
    JsonSubTypes.Type(value = BooleanPropertyType::class, name = "boolean"),
    JsonSubTypes.Type(value = GenericPropertyType::class, name = "generic"),
    JsonSubTypes.Type(value = IntegerPropertyType::class, name = "integer"),
    JsonSubTypes.Type(value = MapPropertyType::class, name = "map"),
    JsonSubTypes.Type(value = NumberPropertyType::class, name = "number"),
    JsonSubTypes.Type(value = ReferencePropertyType::class, name = "reference"),
    JsonSubTypes.Type(value = StringPropertyType::class, name = "string")
)
open abstract class PropertyType (
    @JsonProperty("deprecated")
    var deprecated: Boolean? = null,

    @JsonProperty("description")
    var description: String? = null,

    @JsonProperty("nullable")
    var nullable: Boolean? = null,

)

