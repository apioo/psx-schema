mod FooBar;

use serde::{Serialize, Deserialize};
use crate::student::Student;
use crate::human_type::HumanType;

#[derive(Debug, Clone, Default, Serialize, Deserialize)]
pub struct MyMap {
    #[serde(rename = "matricleNumber", skip_serializing_if = "Option::is_none")]
    pub matricle_number: Option<String>,

    #[serde(rename = "firstName", skip_serializing_if = "Option::is_none")]
    pub first_name: Option<String>,

    #[serde(rename = "parent", skip_serializing_if = "Option::is_none")]
    pub parent: Option<My::Import::HumanType>,

}

