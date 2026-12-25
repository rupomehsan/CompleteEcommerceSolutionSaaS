/**
 * Form Fields Configuration
 * Auto-generated — edit data_list / class / is_visible as needed.
 */

export default [
	{
		name: "tax_name",
		label: "Enter Tax Name",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "tax",
		label: "Enter Tax",
		type: "number",
		step: "0.01",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "group_bit",
		label: "Select Group Bit",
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
		name: "subtax_ids",
		label: "Enter Subtax Ids",
		type: "multichip",
		value: "",
		is_visible: true,
		class: "col-md-12",
	},
];
