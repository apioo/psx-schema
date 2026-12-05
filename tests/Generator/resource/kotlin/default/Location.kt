
import com.fasterxml.jackson.annotation.*

/**
 * Location of the person
 */
open class Location (
    @JsonProperty("lat")
    var lat: Double? = null,

    @JsonProperty("long")
    var long: Double? = null,

)

