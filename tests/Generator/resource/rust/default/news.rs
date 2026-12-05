use serde::{Serialize, Deserialize};
use crate::meta::Meta;
use crate::author::Author;

// An general news entry
#[derive(Serialize, Deserialize)]
pub struct News {
    #[serde(rename = "config")]
    pub config: Option<Meta>,

    #[serde(rename = "inlineConfig")]
    pub inline_config: Option<std::collections::HashMap<String, String>>,

    #[serde(rename = "mapTags")]
    pub map_tags: Option<std::collections::HashMap<String, String>>,

    #[serde(rename = "mapReceiver")]
    pub map_receiver: Option<std::collections::HashMap<String, Author>>,

    #[serde(rename = "tags")]
    pub tags: Option<Vec<String>>,

    #[serde(rename = "receiver")]
    pub receiver: Option<Vec<Author>>,

    #[serde(rename = "data")]
    pub data: Option<Vec<Vec<f64>>>,

    #[serde(rename = "read")]
    pub read: Option<bool>,

    #[serde(rename = "author")]
    pub author: Author,

    #[serde(rename = "meta")]
    pub meta: Option<Meta>,

    #[serde(rename = "sendDate")]
    pub send_date: Option<chrono::NaiveDate>,

    #[serde(rename = "readDate")]
    pub read_date: Option<chrono::NaiveDateTime>,

    #[deprecated()]
    #[serde(rename = "price")]
    pub price: Option<f64>,

    #[serde(rename = "rating")]
    pub rating: Option<i64>,

    #[serde(rename = "content")]
    pub content: String,

    #[serde(rename = "question")]
    pub question: Option<String>,

    #[serde(rename = "version")]
    pub version: Option<String>,

    #[serde(rename = "coffeeTime")]
    pub coffee_time: Option<chrono::NaiveTime>,

    #[serde(rename = "g-recaptcha-response")]
    pub captcha: Option<String>,

    #[serde(rename = "media.fields")]
    pub media_fields: Option<String>,

    #[serde(rename = "payload")]
    pub payload: Option<serde_json::Value>,

}

