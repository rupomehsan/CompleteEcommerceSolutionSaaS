/**
 * Form Fields Configuration
 * Auto-generated — edit data_list / class / is_visible as needed.
 */

export default [
	{
		name: "customer_id",
		label: "Select Customer",
		type: "select",
		multiple: false,
		api_end_point: "customers",
		data_list: [],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "employee_id",
		label: "Select Employee",
		type: "select",
		multiple: false,
		api_end_point: "users",
		data_list: [],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "next_date",
		label: "Enter Next Date",
		type: "date",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "contact_status",
		label: "Select Contact Status",
		type: "select",
		label: "Select Contact Status",
		multiple: false,
		data_list: [
			{ label: "Pending", value: "pending" },
			{ label: "Missed", value: "missed" },
			{ label: "Done", value: "done" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
];
