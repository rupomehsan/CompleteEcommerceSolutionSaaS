/**
 * Form Fields Configuration – Delivery area
 * Division, district and station are picked from Configuration (names are stored). Leaving district or station
 * empty means "all of it": the most specific area wins at checkout, e.g. "Dhaka › Dhaka" beats a catch-all.
 */

export default [
	{
		name: "area_name",
		label: "Area name",
		type: "text",
		placeholder: "e.g. Inside Dhaka city",
		value: "",
		is_visible: true,
		class: "col-md-12",
	},
	{
		name: "division",
		label: "Division",
		type: "select",
		multiple: false,
		data_list: [],
		value: "",
		is_visible: true,
		class: "col-md-4",
	},
	{
		name: "district",
		label: "District",
		type: "select",
		multiple: false,
		data_list: [],
		value: "",
		is_visible: true,
		class: "col-md-4",
	},
	{
		name: "thana",
		label: "Station",
		type: "select",
		multiple: false,
		data_list: [],
		value: "",
		is_visible: true,
		class: "col-md-4",
	},
	{
		name: "delivery_days",
		label: "Delivery days",
		type: "number",
		step: "1",
		placeholder: "e.g. 2",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "delivery_charge",
		label: "Delivery charge (৳)",
		type: "number",
		step: "0.01",
		placeholder: "0.00",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
];
