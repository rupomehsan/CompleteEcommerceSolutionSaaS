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
		name: "date",
		label: "Enter Date",
		type: "date",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "contact_history_status",
		label: "Select Contact History Status",
		type: "select",
		label: "Select Contact History Status",
		multiple: false,
		data_list: [
			{ label: "Planned", value: "planned" },
			{ label: "Held", value: "held" },
			{ label: "Not_held", value: "not_held" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "priority",
		label: "Select Priority",
		type: "select",
		label: "Select Priority",
		multiple: false,
		data_list: [
			{ label: "Low", value: "low" },
			{ label: "Normal", value: "normal" },
			{ label: "Medium", value: "medium" },
			{ label: "High", value: "high" },
			{ label: "Urgent", value: "urgent" },
			{ label: "Immediate", value: "immediate" },
		],
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "note",
		label: "Enter Note",
		type: "textarea",
		rows: 4,
		value: "",
		is_visible: true,
		class: "col-md-12",
	},
];
