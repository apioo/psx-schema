use serde::{Serialize, Deserialize};

#[derive(Serialize, Deserialize)]
pub struct Map<P, T> {
    #[serde(rename = "totalResults")]
    pub total_results: Option<i64>,

    #[serde(rename = "parent")]
    pub parent: Option<P>,

    #[serde(rename = "entries")]
    pub entries: Option<Vec<T>>,

}

