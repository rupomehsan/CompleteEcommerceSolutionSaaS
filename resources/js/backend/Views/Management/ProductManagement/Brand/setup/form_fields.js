/**
 * Form Fields Configuration
 * Auto-generated — edit data_list / class / is_visible as needed.
 */

export default [
	{
		name: "name",
		label: "Enter Name",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "logo",
		label: "Upload Logo",
		type: "file",
		multiple: false,
		accept: "image/*",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "banner",
		label: "Upload Banner",
		type: "file",
		multiple: false,
		accept: "image/*",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "featured",
		label: "Select Featured",
		type: "select",
		multiple: false,
		data_list: [
			{ label: "Yes", value: "1" },
			{ label: "No", value: "0" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "serial",
		label: "Enter Serial",
		type: "number",
		step: "1",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "categories",
		label: "Enter Categories",
		type: "multichip",
		value: "",
		is_visible: true,
		class: "col-md-12",
	},
	{
		name: "subcategories",
		label: "Enter Subcategories",
		type: "multichip",
		value: "",
		is_visible: true,
		class: "col-md-12",
	},
	{
		name: "childcategories",
		label: "Enter Childcategories",
		type: "multichip",
		value: "",
		is_visible: true,
		class: "col-md-12",
	},
];
