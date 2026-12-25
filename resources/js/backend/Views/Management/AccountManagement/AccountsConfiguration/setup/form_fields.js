/**
 * Form Fields Configuration
 * Auto-generated — edit data_list / class / is_visible as needed.
 */

export default [
	{
		name: "account_name",
		label: "Enter Account Name",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "account_type",
		label: "Select Account Type",
		type: "select",
		label: "Select Account Type",
		multiple: false,
		data_list: [
			{ label: "Control_group", value: "control_group" },
			{ label: "Subsidiary_ledger", value: "subsidiary_ledger" },
			{ label: "General_ledger", value: "general_ledger" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "account_code",
		label: "Enter Account Code",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "sort_order",
		label: "Enter Sort Order",
		type: "number",
		step: "1",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "description",
		label: "Enter Description",
		type: "textarea",
		rows: 4,
		value: "",
		is_visible: true,
		class: "col-md-12",
	},
];
