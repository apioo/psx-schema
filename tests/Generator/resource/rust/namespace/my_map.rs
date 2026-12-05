mod FooBar;

use serde::{Serialize, Deserialize};
use crate::student::Student;
use crate::human_type::HumanType;

#[derive(Serialize, Deserialize)]
pub struct MyMap {
    #[serde(rename = "matricleNumber")]
    pub matricle_number: Option<String>,

    #[serde(rename = "firstName")]
    pub first_name: Option<String>,

    #[serde(rename = "parent")]
    pub parent: Option<My::Import::HumanType>,

}

