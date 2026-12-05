
import com.fasterxml.jackson.annotation.*

/**
 * An general news entry
 */
open class News (
    @JsonProperty("author")
    var author: Author,

    @JsonProperty("content")
    var content: String,

    @JsonProperty("config")
    var config: Meta? = null,

    @JsonProperty("inlineConfig")
    var inlineConfig: HashMap<String, String>? = null,

    @JsonProperty("mapTags")
    var mapTags: HashMap<String, String>? = null,

    @JsonProperty("mapReceiver")
    var mapReceiver: HashMap<String, Author>? = null,

    @JsonProperty("tags")
    var tags: ArrayList<String>? = null,

    @JsonProperty("receiver")
    var receiver: ArrayList<Author>? = null,

    @JsonProperty("data")
    var data: ArrayList<ArrayList<Double>>? = null,

    @JsonProperty("read")
    var read: Boolean? = null,

    @JsonProperty("meta")
    var meta: Meta? = null,

    @JsonProperty("sendDate")
    var sendDate: java.time.LocalDate? = null,

    @JsonProperty("readDate")
    var readDate: java.time.OffsetDateTime? = null,

    @JsonProperty("price")
    @Deprecated(message = "Deprecated", level = DeprecationLevel.WARNING)
    var price: Double? = null,

    @JsonProperty("rating")
    var rating: Int? = null,

    @JsonProperty("question")
    var question: String? = null,

    @JsonProperty("version")
    var version: String? = "1.0",

    @JsonProperty("coffeeTime")
    var coffeeTime: java.time.LocalTime? = null,

    @JsonProperty("g-recaptcha-response")
    var captcha: String? = null,

    @JsonProperty("media.fields")
    var mediaFields: String? = null,

    @JsonProperty("payload")
    var payload: Any? = null,

)

